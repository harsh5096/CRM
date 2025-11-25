<?php

require '../config/function.php';

$paraResultId = checkParamId('id');
if (is_numeric($paraResultId)) {

    $staffId = validate($paraResultId);
    // deleting the record
    $admin = getById('staff', $staffId);
    if ($admin['status'] == 200) {
        $adminDeleteRes = deleteData('staff', $staffId);
        if ($adminDeleteRes) {
            redirect('staffs.php', 'Something Went Wrong');
        } else {
            redirect('staffs.php', 'Admin Deleted Successfully');
        }
    } else {
        redirect('staffs.php', $admin['message']);
    }
    // echo $staffId;
} else {
    redirect('staffs.php', 'Something Went Wrong');
}
