<?php



function validate($input)
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
include('../config/dbcon.php');
// include('../config/function.php');

function insert($table, $data)
{
    global $pdo; // Ensure you're using the global $pdo object

    // Check if $pdo is null, which means the database connection failed
    if ($pdo === null) {
        return "Database connection is not established."; // You can return a custom error message here
    }

    // Ensure table and data are not empty
    if (empty($table) || empty($data)) {
        return false;
    }

    // Prepare the SQL query to insert data into the table
    $columns = implode(", ", array_keys($data));
    $placeholders = ":" . implode(", :", array_keys($data));

    // Prepare the INSERT SQL statement
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";

    try {
        // Prepare the SQL query
        $stmt = $pdo->prepare($sql);

        // Bind parameters to the query
        foreach ($data as $key => &$val) {
            $stmt->bindParam(":$key", $val);
        }

        // Execute the SQL statement and return the result
        $result = $stmt->execute();

        if ($result) {
            return true;  // Return true if the insert was successful
        } else {
            return false;  // Return false if the insert failed
        }
    } catch (PDOException $e) {
        // Log and return the error message
        error_log("DB Insert Error: " . $e->getMessage());
        return "Error: " . $e->getMessage(); // Return a detailed error message
    }
}



// Set default values to avoid undefined variable warnings
$transactionID = $paidAmount = $paidCurrency = $price = $payment_status = $currency = '';

// Check whether stripe token is not empty
if (!empty($_POST['stripeToken'])) {

    // Get Token, Card and User Info from Form
    $token = validate($_POST['stripeToken']);
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $price = validate($_POST['total_amount']);
    // $card_no = validate($_POST['card_number']);
    // $card_cvc = validate($_POST['card_cvc']);
    // $card_exp_month = validate($_POST['card_exp_month']);
    // $card_exp_year = validate($_POST['card_exp_year']);

    // Include STRIPE PHP Library
    require_once('stripe-php/init.php');

    // Use environment variables for API keys for security
    $stripe = array(
        "SecretKey" => 'YOUR_STRIPE_SECRET_KEY_HERE',
        "PublishableKey" => 'YOUR_STRIPE_PUBLISHABLE_KEY_HERE'
    );


    // Set your secret key: remember to change this to your live secret key in production
    \Stripe\Stripe::setApiKey($stripe['SecretKey']);

    try {
        // Add customer to stripe
        $customer = \Stripe\Customer::create(array(
            'email' => $email,
            'source'  => $token,
            'name' => $name,
            'description' => "Payment for " . $price
        ));

        // Generate Unique order ID
        $orderID = strtoupper(str_replace('.', '', uniqid('', true)));

        // Convert price to cents
        $itemPrice = ($price * 100);  // Convert to cents as Stripe expects the amount in cents
        $currency = "cad";

        // Charge a credit or a debit card
        $charge = \Stripe\Charge::create(array(
            'customer' => $customer->id,
            'amount'   => $itemPrice,
            'currency' => $currency,
            'description' => "Payment for " . $price,
            'metadata' => array(
                'order_id' => $orderID
            )
        ));

        // Retrieve charge details
        $chargeJson = $charge->jsonSerialize();

        // Debugging output to check charge details
        file_put_contents('charge_log.txt', print_r($chargeJson, true), FILE_APPEND);

        // Check whether the charge is successful
        if ($chargeJson['amount_refunded'] == 0 && empty($chargeJson['failure_code']) && $chargeJson['paid'] == 1 && $chargeJson['captured'] == 1) {

            // Order details
            $transactionID = $chargeJson['balance_transaction'];
            $paidAmount = $chargeJson['amount'];
            $paidCurrency = $chargeJson['currency'];
            $payment_status = $chargeJson['status'];
            $payment_date = date("Y-m-d H:i:s");
            $dt_tm = date('Y-m-d H:i:s');

            // Insert transaction data into the database (avoid storing sensitive info like card number)
            $data = [
                'name' => $name,
                'email' => $email,
                'total_amount' => $price,
                'status' => $payment_status,
                'payment_id' => $transactionID,
                'added_date' => $dt_tm
            ];

            // print_r($data); 
            // $result = insert('stripe_payment', $data);

            // If the order is successful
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
        $statusMsg = "Too many requests made to the API too quickly: " . $e->getMessage();
    } catch (\Stripe\Exception\InvalidRequestException $e) {
        $statusMsg = "Invalid parameters were supplied to Stripe's API: " . $e->getMessage();
    } catch (\Stripe\Exception\AuthenticationException $e) {
        $statusMsg = "Authentication with Stripe's API failed: " . $e->getMessage();
    } catch (\Stripe\Exception\ApiConnectionException $e) {
        $statusMsg = "Network communication with Stripe failed: " . $e->getMessage();
    } catch (\Stripe\Exception\ApiErrorException $e) {
        $statusMsg = "Stripe API error: " . $e->getMessage();
    } catch (Exception $e) {
        $statusMsg = "An error occurred: " . $e->getMessage();
    }
} else {
    $statusMsg = "Error on form submission.";
}

// Debugging the form submission
file_put_contents('form_submission_log.txt', print_r($_POST, true), FILE_APPEND);

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="icon" type="image/png" href="../img/3.svg">
    <title> Stripe Payment Gateway Integration in PHP </title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../user/assests2/css/stripe.css">
</head>

<body>
    <div class="container">
        <h2 style="text-align: center; color: blue;">Stripe Payment Gateway Integration in PHP </h2>
        <h4 style="text-align: center;">This is - Stripe Payment Success URL </h4>
        <br>
        <div class="row">
            <div class="col-lg-12">
                <div class="status">
                    <h1 class="<?php echo $ordStatus; ?>"><?php echo $statusMsg; ?></h1>

                    <h4 class="heading">Payment Information - </h4>
                    <br>
                    <p><b>Transaction ID:</b> <?php echo $transactionID ? $transactionID : 'N/A'; ?></p>
                    <p><b>Paid Amount:</b> <?php echo $paidAmount ? $paidAmount . ' ' . $paidCurrency : 'N/A'; ?> ($<?php echo $price ? $price : 'N/A'; ?>.00)</p>
                    <p><b>Payment Status:</b> <?php echo $payment_status ? $payment_status : 'N/A'; ?></p>
                    <h4 class="heading">Product Information - </h4>
                    <br>
                    <p><b>Price:</b> <?php echo $price ? $price . ' ' . $currency : 'N/A'; ?> ($<?php echo $price ? $price : 'N/A'; ?>.00)</p>
                </div>
                <a href="warehouse-dashboard.php" class="btn-continue">Back to Home</a>
            </div>
        </div>
    </div>
</body>

</html>