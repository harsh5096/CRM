<?php
session_start();
include('../config/function.php');

// displaying errors
ob_clean(); // Clears any previous output
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ensure session variables are initialized properly
if (!isset($_SESSION['productItems'])) {
    $_SESSION['productItems'] = [];
}
if (!isset($_SESSION['productItemIds'])) {
    $_SESSION['productItemIds'] = [];
}

// Ensure session variables are initialized properly
if (!isset($_SESSION['vendorProductItems'])) {
    $_SESSION['vendorProductItems'] = [];
}
if (!isset($_SESSION['vendorProductItemIds'])) {
    $_SESSION['vendorProductItemIds'] = [];
}

// Button Pressed
// Button Pressed
if (isset($_POST['addItem'])) {
    // $productId = validate($_POST['product_id']);
    $barcode = validate($_POST['barcode']);
    $quantity = validate($_POST['quantity']);
 
    // query
    $checkProduct = mysqli_query($conn, "SELECT * FROM products WHERE barcode='$barcode' LIMIT 1");
 
    if ($checkProduct) {
        if (mysqli_num_rows($checkProduct) > 0) {
 
            $row = mysqli_fetch_assoc($checkProduct);
            if ($row['quantity'] < $quantity) {
                redirect('orders-create.php', 'Only ' . $row['quantity'] . ' quantity available');
            }
 
            $productData = [
                'product_id' => $row['id'],
                'name' => $row['name'],
                'barcode' => $row['barcode'],
                'image' => $row['image'],
                'price' => $row['price'],
                'quantity' => $quantity,
            ];
 
            // Check if product already exists in cart
            if (!in_array($row['id'], $_SESSION['productItemIds'])) {
                array_push($_SESSION['productItemIds'], $row['id']);
                array_push($_SESSION['productItems'], $productData);
            } else {
                foreach ($_SESSION['productItems'] as $key => $prodSessionItem) {
                    if ($prodSessionItem['product_id'] == $row['id']) {
                        $_SESSION['productItems'][$key]['quantity'] += $quantity;
                    }
                }
            }
 
            redirect('orders-create.php', 'Item Added: ' . $row['name']);
        } else {
            redirect('orders-create.php', 'No such product found!');
        }
    } else {
        redirect('orders-create.php', 'Something Went Wrong');
    }
}


// Increment-Decrement function

if (isset($_POST['productIncDec'])) {
    $productId = validate($_POST['product_id']);
    $quantity = validate($_POST['quantity']);

    $flag = false;
    foreach ($_SESSION['productItems'] as $key => $item) {
        if ($item['product_id'] == $productId) {

            $flag = true;
            $_SESSION['productItems'][$key]['quantity'] = $quantity;
        }
    }

    if ($flag) {

        jsonResponse(200, 'success', 'Quantity Updated');
    } else {

        jsonResponse(500, 'error', 'Something Went Wrong. Please re-fresh');
    }
}





// Proceed To Payment

if (isset($_POST['proceedToPlaceBtn'])) {

    $phone = validate($_POST['cphone']);
    $payment_mode = validate($_POST['payment_mode']);
    // Preserve existing billing_type; only set when provided explicitly
    if (isset($_POST['billing_type']) && $_POST['billing_type'] !== '') {
        $incoming_billing_type = strtolower(trim(validate($_POST['billing_type'])));
        $_SESSION['billing_type'] = $incoming_billing_type;
    }

    // Checking for customer
    $checkCustomer = mysqli_query($conn, "SELECT * FROM customers WHERE phone='$phone' LIMIT 1");

    if ($checkCustomer) {
        if (mysqli_num_rows($checkCustomer) > 0) {
            $_SESSION['invoice_no'] = "INV-" . rand(111111, 999999);
            $_SESSION['cphone'] = $phone;
            $_SESSION['payment_mode'] = $payment_mode;
            jsonResponse(200, 'success', 'Customer Found');
        } else {
            jsonResponse(404, 'warning', 'Customer Not Found');
        }
    } else {
        jsonResponse(500, 'error', 'Something Went Wrong');
    }
}





// Modals Add Customer


if (isset($_POST['saveCustomerBtn'])) {
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);
    $address = validate($_POST['address']);
    $city = validate($_POST['city']);
    $state = validate($_POST['state']);
    $zipcode = validate($_POST['zipcode']);
    $country = validate($_POST['country']);


    if ($name != '' && $phone != '') {

        $existingCustomer = getByPhone('customers', $phone);

        if ($existingCustomer) {
            jsonResponse(409, 'warning', 'Customer Already Exists');
        } else {
            $data = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'city' => $city,
                'state' => $state,
                'zip_code' => $zipcode,
                'country' => $country

            ];
            $result = insert('customers', $data);
            //add now
            if ($result) {
                jsonResponse(200, 'success', 'Customer Created Successfully');
            } else {
                jsonResponse(500, 'error', 'Something Went Wrong');
            }
        }
    } else {
        jsonResponse(422, 'warning', 'Please fill required fields');
    }
}



// Save Order In Order Summary
 
if (isset($_POST['saveOrder'])) {
    $phone = validate($_SESSION['cphone']);
    $invoice_no = validate($_SESSION['invoice_no']);
    $payment_mode = validate($_SESSION['payment_mode']);
    $order_placed_by_id = $_SESSION['loggedInUser']['user_id'];
 
    // query
    $checkCustomer = mysqli_query($conn, "SELECT * FROM customers WHERE phone='$phone' LIMIT 1");
 
    if (!$checkCustomer) {
        jsonResponse(500, 'error', 'Something Went Wrong');
    }
 
    if (mysqli_num_rows($checkCustomer) > 0) {
        $customerData = mysqli_fetch_assoc($checkCustomer);
        $provience = $customerData['city'];
 
        if (!isset($_SESSION['productItems'])) {
            jsonResponse(404, 'warning', 'No Items to place order!');
        }
 
        // Decide order status: weekly/monthly -> pending_bill, instant -> paid
        $billing_type = '';
        if (isset($_POST['billing_type']) && $_POST['billing_type'] !== '') {
            $billing_type = strtolower(trim(validate($_POST['billing_type'])));
        } elseif (isset($_SESSION['billing_type'])) {
            $billing_type = strtolower(trim(validate($_SESSION['billing_type'])));
        }

        if ($billing_type === 'weekly' || $billing_type === 'monthly') {
            $order_status = 'pending_bill';
        } elseif ($billing_type === 'instant') {
            $order_status = 'paid';
        } else {
            // Fallback if billing_type missing: infer from payment mode
            $order_status = (stripos($payment_mode, 'credit') !== false) ? 'pending_bill' : 'paid';
        }
 
        $sessionProducts = $_SESSION['productItems'];
        $totalAmount = 0;
        foreach ($sessionProducts as $amtItem) {
            $totalAmount += $amtItem['price'] * $amtItem['quantity'];
        }
 
        // adding gst
        $taxRate = getTaxRateByProvince($provience);
        $taxAmount = ($totalAmount * $taxRate) / 100;
        $grandTotal = $totalAmount + $taxAmount;
 
        // data
        $data = [
            'customer_id' => $customerData['id'],
            'tracking_no' => rand(111111, 999999),
            'invoice_no' => $invoice_no,
            'total_amount' => $totalAmount,
            'gst_amount' => $taxAmount,
            'grand_total' => $grandTotal,
            'order_date' => date('Y-m-d'),
            'order_status' => $order_status,
            'payment_mode' => $payment_mode,
            'order_placed_by_id' => $order_placed_by_id
        ];
        $result = insert('orders', $data);
        // last order id
        $lastOrderId = mysqli_insert_id($conn);
 
        foreach ($sessionProducts as $prodItem) {
 
            $productId = $prodItem['product_id'];
            $price = $prodItem['price'];
            $quantity = $prodItem['quantity'];
 
            // Inserting order items
            $dataOrderItem = [
                'order_id' => $lastOrderId,
                'product_id' => $productId,
                'price' => $price,
                'quantity' => $quantity,
            ];
            $orderItemQuery = insert('order_items', $dataOrderItem);
 
            // Checking for the booked quantity and decreasing quantity and making total Quantity
            $checkProductQuantityQuery = mysqli_query($conn, "SELECT * FROM products WHERE id='$productId'");
            $productQtyData = mysqli_fetch_assoc($checkProductQuantityQuery);
            $totalProductQuantity = $productQtyData['quantity'] - $quantity;
 
            $dataUpdate = [
                'quantity' => $totalProductQuantity
            ];
            $updateProductQty = update('products', $productId, $dataUpdate);
        }
 
        // unsetting all sessions
 
        unset($_SESSION['productItemIds']);
        unset($_SESSION['productItems']);
        unset($_SESSION['cphone']);
        unset($_SESSION['payment_mode']);
        unset($_SESSION['invoice_no']);
        unset($_SESSION['billing_type']);
 
        // ob_clean();  //Clears any accidental whitespaces/output
        // Include computed status for debugging/verification
        echo json_encode([
            "status" => 200,
            "status_type" => "success",
            "message" => "Order Placed Successfully",
            "computed_status" => $order_status,
            "computed_billing_type" => $billing_type,
            "payment_mode" => $payment_mode
        ]);
    } else {
        // jsonResponse(404, 'warning', 'No Customer Found!');
        echo json_encode(["status" => 404, "status_type" => "warning", "message" => "No Customer Found!"]);
    }
    exit();
}





// Vendor Add Item Order


if (isset($_POST['addLowStockItem'])) {
    $vendorId = validate($_POST['vendor_id']);
    $productId = validate($_POST['product_id']);
    $quantity = validate($_POST['quantity']);

    // Check if vendor is selected
    if (empty($vendorId)) {
        redirect('low-stock-vendor-orders.php', 'Please select a vendor.');
    }

    // Check if product exists and is low on stock
    $checkProduct1 = mysqli_query($conn, "SELECT * FROM products WHERE id='$productId' AND quantity < 10 LIMIT 1");

    if ($checkProduct1 && mysqli_num_rows($checkProduct1) > 0) {
        $row = mysqli_fetch_assoc($checkProduct1);

        $productData = [
            'product_id' => $row['id'],
            'name' => $row['name'],
            'barcode' => $row['barcode'],
            'image' => $row['image'],
            'price' => $row['price'],
            'quantity' => $quantity,
            'vendor_id' => $vendorId,
            'status' => 'Pending',
        ];


        // Check if the product is already in the session for the same vendor
        if (!in_array($row['id'], $_SESSION['vendorProductItemIds'])) {
            array_push($_SESSION['vendorProductItemIds'], $row['id']);
            array_push($_SESSION['vendorProductItems'], $productData);
        } else {
            foreach ($_SESSION['vendorProductItems'] as $key => $prodSessionItem) {
                if ($prodSessionItem['product_id'] == $row['id'] && $prodSessionItem['vendor_id'] == $vendorId) {
                    $_SESSION['vendorProductItems'][$key]['quantity'] += $quantity;
                }
            }
        }

        // Check if the product is already added to the low_stock_orders for the same vendor
        $checkExistingOrder = mysqli_query($conn, "SELECT * FROM low_stock_orders WHERE vendor_id='$vendorId' AND product_id='$productId' LIMIT 1");

        if ($checkExistingOrder && mysqli_num_rows($checkExistingOrder) > 0) {
            // If product exists, update the quantity
            $existingOrder = mysqli_fetch_assoc($checkExistingOrder);
            $newQuantity = $existingOrder['quantity'] + $quantity;

            $updateOrder = mysqli_query($conn, "UPDATE low_stock_orders SET quantity='$newQuantity' WHERE id='{$existingOrder['id']}'");

            if ($updateOrder) {
                redirect('low-stock-vendor-orders.php', 'Quantity updated in the order.');
            } else {
                redirect('low-stock-vendor-orders.php', 'Failed to update quantity.');
            }
        } else {
            // Insert new order if product is not already in low_stock_orders
            $insertOrder = mysqli_query($conn, "INSERT INTO low_stock_orders (vendor_id, product_id, quantity, status, created_at) 
                                                VALUES ('$vendorId', '$productId', '$quantity', 'Pending', NOW())");

            if ($insertOrder) {
                redirect('low-stock-vendor-orders.php', 'Low-stock order created successfully.');
            } else {
                redirect('low-stock-vendor-orders.php', 'Failed to create order.');
            }
        }
    } else {
        redirect('low-stock-vendor-orders.php', 'No such low-stock product found!');
    }
}


// Vendor Proceed To Place Order

if (isset($_POST['createInvoiceBtn'])) {

    $phone = validate($_POST['vphone']);
    $payment_mode = validate($_POST['payment_mode']); // Fixed issue here

    // Checking for customer
    $checkCustomer = mysqli_query($conn, "SELECT * FROM vendors WHERE phone='$phone' LIMIT 1");

    if ($checkCustomer) {
        if (mysqli_num_rows($checkCustomer) > 0) {
            $_SESSION['invoice_no'] = "INV-" . rand(111111, 999999);
            $_SESSION['vphone'] = $phone;
            $_SESSION['vpayment_mode'] = $payment_mode;
            jsonResponse(200, 'success', 'Customer Found');
        } else {
            jsonResponse(404, 'warning', 'Vendor Not Found');
        }
    } else {
        jsonResponse(500, 'error', 'Something Went Wrong');
    }
}



// Vendor Save Order In Order Summary

if (isset($_POST['vendorSaveOrder'])) {
    $phone = validate($_SESSION['vphone']);
    $invoice_no = validate($_SESSION['invoice_no']);
    $payment_mode = isset($_SESSION['vpayment_mode']) ? validate($_SESSION['vpayment_mode']) : ''; // ✅ FIXED
    $order_placed_by_id = $_SESSION['loggedInUser']['user_id'];

    // query
    $checkCustomer = mysqli_query($conn, "SELECT * FROM vendors WHERE phone='$phone' LIMIT 1");

    if (!$checkCustomer) {
        jsonResponse(500, 'error', 'Something Went Wrong');
    }

    if (mysqli_num_rows($checkCustomer) > 0) {
        $customerData = mysqli_fetch_assoc($checkCustomer);
        $provience = $customerData['city'];

        if (!isset($_SESSION['vendorProductItems'])) {
            jsonResponse(404, 'warning', 'No Items to place order!');
        }

        $sessionProducts = $_SESSION['vendorProductItems'];
        $totalAmount = 0;
        $orderIds = []; // Store order IDs to remove from display

        foreach ($sessionProducts as $amtItem) {
            $totalAmount += $amtItem['price'] * $amtItem['quantity'];
        }

        // adding gst
        $taxRate = getTaxRateByProvince($provience);
        $taxAmount = ($totalAmount * $taxRate) / 100;
        $grandTotal = $totalAmount + $taxAmount;

        // data
        $data = [
            'vendor_id' => $customerData['id'],
            'tracking_no' => rand(111111, 999999),
            'invoice_no' => $invoice_no,
            'total_amount' => $totalAmount,
            'gst_amount' => $taxAmount,
            'grand_total' => $grandTotal,
            'order_date' => date('Y-m-d'),
            'order_sttatus' => 'booked',
            'payment_mode' => $payment_mode,
        ];
        $result = insert('vendor_orders', $data);
        // last order id
        $lastOrderId = mysqli_insert_id($conn);

        foreach ($sessionProducts as $prodItem) {
            $productId = $prodItem['product_id'];
            $price = $prodItem['price'];
            $quantity = $prodItem['quantity'];

            // Inserting order items
            $dataOrderItem = [
                'order_id' => $lastOrderId,
                'product_id' => $productId,
                'price' => $price,
                'quantity' => $quantity,
            ];
            $orderItemQuery = insert('vendor_order_items', $dataOrderItem);

            // Store the order ID for removal
            $orderIds[] = $prodItem['order_id'] ?? null;
        }

        // unsetting all sessions
        unset($_SESSION['vendorProductItemIds']);
        unset($_SESSION['vendorProductItems']);
        unset($_SESSION['vphone']);
        unset($_SESSION['vpayment_mode']);
        unset($_SESSION['invoice_no']);

        // Return JSON response with removed order IDs
        echo json_encode([
            "status" => 200,
            "status_type" => "success",
            "message" => "Order Placed Successfully",
            "removedIds" => array_filter($orderIds) // Ensure no null values
        ]);
    } else {
        echo json_encode(["status" => 404, "status_type" => "warning", "message" => "No Customer Found!"]);
    }
    exit();
}



// Modal Add Vendor

if (isset($_POST['saveVendorBtn'])) {
    $name = validate($_POST['name']);
    $cname = validate($_POST['cname']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);
    $address = validate($_POST['address']);

    if ($name != '' && $cname != '' && $phone != '') {

        $existingVendor = getByPhone('vendors', $phone);

        if ($existingVendor) {
            jsonResponse(409, 'warning', 'Vendor Already Exists');
        } else {
            $data = [
                'name' => $name,
                'cname' => $cname,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
            ];
            $result = insert('vendors', $data);
            if ($result) {
                jsonResponse(200, 'success', 'Vendor Created Successfully');
            } else {
                jsonResponse(500, 'error', 'Something Went Wrong');
            }
        }
    } else {
        jsonResponse(422, 'warning', 'Please Fill Required Fields');
    }
}


// Update Inventory By Barcode (only when a barcode is explicitly posted)
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['barcode']) && strlen(trim($_POST['barcode'])) > 0
) {
    $barcode = trim($_POST['barcode']);
    $quantity = 1; // always add 1 per scan

    $stmt = $conn->prepare("SELECT * FROM products WHERE barcode = ?");
    $stmt->bind_param("s", $barcode);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $new_quantity = $product['quantity'] + $quantity;

        $update = $conn->prepare("UPDATE products SET quantity = ? WHERE barcode = ?");
        $update->bind_param("is", $new_quantity, $barcode);
        $update->execute();

        header("Location: update-inventory.php?message=Updated '{$product['name']}' to quantity: $new_quantity");
        exit;
    } else {
        header("Location: update-inventory.php?message=Product not found for barcode: $barcode");
        exit;
    }
}


// fetching order details

// fetching order details
if (isset($_POST['search_customer'])) {
    $nameInput = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '';
    $phoneInput = isset($_POST['customer_phone']) ? trim($_POST['customer_phone']) : '';

    $pendingBills = [];
    $customerName = "";
    $customerPhone = "";
    $grandDue = 0;

    if ($nameInput === '' && $phoneInput === '') {
        $_SESSION['msg'] = 'Please enter customer name or phone.';
        header("Location: pending-bills.php");
        exit();
    }

    // 1. Get customer details (search by name and/or phone)
    $custQuery = "SELECT * FROM customers WHERE 1=1";
    $types = '';
    $params = [];
    if ($nameInput !== '') {
        $custQuery .= " AND name LIKE ?";
        $types .= 's';
        $params[] = "%" . $nameInput . "%";
    }
    if ($phoneInput !== '') {
        $custQuery .= " AND phone LIKE ?";
        $types .= 's';
        $params[] = "%" . $phoneInput . "%";
    }
    $custQuery .= " LIMIT 1";

    $stmt = $conn->prepare($custQuery);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $custResult = $stmt->get_result();

    if ($custResult->num_rows > 0) {
        $customer = $custResult->fetch_assoc();
        $customerName = $customer['name'];
        $customerPhone = $customer['phone'];

        // 2. Get pending bills (all orders for that customer)
        $orderQuery = "SELECT * 
                       FROM orders 
                       WHERE customer_id = ? 
                       AND order_status = 'pending_bill'";
        $stmt2 = $conn->prepare($orderQuery);
        $stmt2->bind_param("i", $customer['id']);
        $stmt2->execute();
        $resultOrders = $stmt2->get_result();

        while ($row = $resultOrders->fetch_assoc()) {
            $pendingBills[] = $row;
            $grandDue += $row['total_amount'];
        }
    }

    // Store results in session
    $_SESSION['customerName'] = $customerName;
    $_SESSION['customerPhone'] = $customerPhone;
    $_SESSION['pendingBills'] = $pendingBills;
    $_SESSION['grandDue'] = $grandDue;

    // Redirect back
    header("Location: pending-bills.php");
    exit();
}

// changing order status
if (isset($_POST['mark_paid_multiple']) && !empty($_POST['order_ids'])) {
    $orderIds = array_map('intval', $_POST['order_ids']);
    $idsPlaceholder = implode(',', array_fill(0, count($orderIds), '?'));

    $updateQuery = "UPDATE orders SET order_status = 'paid' WHERE id IN ($idsPlaceholder)";
    $stmt = $conn->prepare($updateQuery);

    // bind dynamically
    $types = str_repeat('i', count($orderIds));
    $stmt->bind_param($types, ...$orderIds);

    if ($stmt->execute()) {
        $_SESSION['msg'] = count($orderIds) . " bill(s) marked as paid.";
    } else {
        $_SESSION['msg'] = "Error updating bills.";
    }

    header("Location: pending-bills.php");
    exit();
}
