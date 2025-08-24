<?php

require '../config/function.php';

$paraResultId = checkParamId('id');
if (is_numeric($paraResultId)) {

    $vendorId = validate($paraResultId);
    // deleting the record
    $vendor = getById('vendors', $vendorId);
    if ($vendor['status'] == 200) {
        $response = deleteData('vendors', $vendorId);
        if ($response) {
            redirect('vendors.php', 'Something Went Wrong');
        } else {
            redirect('vendors.php', 'Vendor Deleted Successfully');
        }
    } else {
        redirect('vendors.php', $vendor['message']);
    }
} else {
    redirect('vendors.php', 'Something Went Wrong');
}
