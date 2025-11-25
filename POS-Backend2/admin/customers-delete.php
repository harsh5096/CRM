<?php

require '../config/function.php';

$paraResultId = checkParamId('id');
if (is_numeric($paraResultId)) {

    $customerId = validate($paraResultId);
    // deleting the record
    $customer = getById('customers', $customerId);
    if ($customer['status'] == 200) {
        $response = deleteData('customers', $customerId);
        if ($response) {
            redirect('customers.php', 'Something Went Wrong');
        } else {
            redirect('customers.php', 'Customer Deleted Successfully');
        }
    } else {
        redirect('customers.php', $customer['message']);
    }
} else {
    redirect('customers.php', 'Something Went Wrong');
}
