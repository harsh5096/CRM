<?php

function validate($input)
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

include('../config/dbcon.php');
// include('../config/function.php');

function insert($table, $data)
{
    global $pdo;

    if ($pdo === null) {
        return "Database connection is not established.";
    }

    if (empty($table) || empty($data)) {
        return false;
    }

    $columns = implode(", ", array_keys($data));
    $placeholders = ":" . implode(", :", array_keys($data));

    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";

    try {
        $stmt = $pdo->prepare($sql);
        foreach ($data as $key => &$val) {
            $stmt->bindParam(":$key", $val);
        }

        $result = $stmt->execute();
        return $result ? true : false;
    } catch (PDOException $e) {
        error_log("DB Insert Error: " . $e->getMessage());
        return "Error: " . $e->getMessage();
    }
}

// Set default values
$transactionID = $paidAmount = $paidCurrency = $price = $payment_status = $currency = '';

if (!empty($_POST['stripeToken'])) {

    $token = validate($_POST['stripeToken']);
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $price = validate($_POST['total_amount']);

    require_once('stripe-php/init.php');

    // Use new environment variables
    $stripeSecretKey = getenv('STRIPE_SECRET_KEY3') ?: getenv('STRIPE_SECRET_KEY');
    $stripePublishKey = getenv('STRIPE_PUBLISHABLE_KEY3') ?: getenv('STRIPE_PUBLISHABLE_KEY');

    \Stripe\Stripe::setApiKey($stripeSecretKey);

    try {
        $customer = \Stripe\Customer::create(array(
            'email' => $email,
            'source'  => $token,
            'name' => $name,
            'description' => "Payment for " . $price
        ));

        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));

        $itemPrice = ($price * 100);
        $currency = "cad";

        $charge = \Stripe\Charge::create(array(
            'customer' => $customer->id,
            'amount'   => $itemPrice,
            'currency' => $currency,
            'description' => "Payment for " . $price,
            'metadata' => array('order_id' => $orderID)
        ));

        $chargeJson = $charge->jsonSerialize();
        file_put_contents('charge_log.txt', print_r($chargeJson, true), FILE_APPEND);

        if ($chargeJson['amount_refunded'] == 0 && empty($chargeJson['failure_code']) && $chargeJson['paid'] == 1 && $chargeJson['captured'] == 1) {

            $transactionID = $chargeJson['balance_transaction'];
            $paidAmount = $chargeJson['amount'];
            $paidCurrency = $chargeJson['currency'];
            $payment_status = $chargeJson['status'];
            $dt_tm = date('Y-m-d H:i:s');

            $data = [
                'name' => $name,
                'email' => $email,
                'total_amount' => $price,
                'status' => $payment_status,
                'payment_id' => $transactionID,
                'added_date' => $dt_tm
            ];

            // $result = insert('stripe_payment', $data);

            if ($payment_status == 'succeeded') {
                $ordStatus = 'success';
                $statusMsg = 'Your Payment has been Successful!';
            } else {
                $statusMsg = "Your Payment has Failed!";
            }
        } else {
            $statusMsg = "Transaction has been failed!";
        }
    } catch (\Stripe\Exception\CardException $e) {
        $statusMsg = "Card error: " . $e->getMessage();
    } catch (\Stripe\Exception\RateLimitException $e) {
        $statusMsg = "Too many requests: " . $e->getMessage();
    } catch (\Stripe\Exception\InvalidRequestException $e) {
        $statusMsg = "Invalid parameters: " . $e->getMessage();
    } catch (\Stripe\Exception\AuthenticationException $e) {
        $statusMsg = "Authentication failed: " . $e->getMessage();
    } catch (\Stripe\Exception\ApiConnectionException $e) {
        $statusMsg = "Network error: " . $e->getMessage();
    } catch (\Stripe\Exception\ApiErrorException $e) {
        $statusMsg = "Stripe API error: " . $e->getMessage();
    } catch (Exception $e) {
        $statusMsg = "Error: " . $e->getMessage();
    }
} else {
    $statusMsg = "Error on form submission.";
}

file_put_contents('form_submission_log.txt', print_r($_POST, true), FILE_APPEND);

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="icon" type="image/png" href="../img/3.svg">
    <title>Stripe Payment Gateway Integration in PHP</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="./assets/css/stripe.css">
</head>

<body>
    <div class="container">
        <h2 style="text-align: center; color: blue;">Stripe Payment Gateway Integration in PHP</h2>
        <h4 style="text-align: center;">This is - Stripe Payment Success URL</h4>
        <br>
        <div class="row">
            <div class="col-lg-12">
                <div class="status">
                    <h1 class="<?php echo $ordStatus ?? ''; ?>"><?php echo $statusMsg ?? ''; ?></h1>

                    <h4 class="heading">Payment Information - </h4>
                    <br>
                    <p><b>Transaction ID:</b> <?php echo $transactionID ?: 'N/A'; ?></p>
                    <p><b>Paid Amount:</b> <?php echo $paidAmount ? $paidAmount . ' ' . $paidCurrency : 'N/A'; ?> ($<?php echo $price ?: 'N/A'; ?>.00)</p>
                    <p><b>Payment Status:</b> <?php echo $payment_status ?: 'N/A'; ?></p>

                    <h4 class="heading">Product Information - </h4>
                    <br>
                    <p><b>Price:</b> <?php echo $price ? $price . ' ' . $currency : 'N/A'; ?> ($<?php echo $price ?: 'N/A'; ?>.00)</p>
                </div>
                <a href="index.php" class="btn-continue">Back to Home</a>
            </div>
        </div>
    </div>
</body>

</html>
