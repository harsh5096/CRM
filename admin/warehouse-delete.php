<?php

require '../config/function.php';

$paraResultId = checkParamId('id');
if (is_numeric($paraResultId)) {

    $adminId = validate($paraResultId);
    // deleting the record
    $admin = getById('warehouse_staff', $adminId);
    if ($admin['status'] == 200) {
        $adminDeleteRes = deleteData('warehouse_staff', $adminId);
        if ($adminDeleteRes) {
            redirect('warehouse.php', 'Something Went Wrong');
        } else {
            redirect('warehouse.php', 'Warehouse Staff Deleted Successfully');
        }
    } else {
        redirect('warehouse.php', $admin['message']);
    }
    // echo $adminId;
} else {
    redirect('warehouse.php', 'Something Went Wrong');
}
