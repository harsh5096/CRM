<?php

require '../config/function.php';

$paraResultId = checkParamId('id');
if (is_numeric($paraResultId)) {

    $adminId = validate($paraResultId);
    // deleting the record
    $admin = getById('admins', $adminId);
    if ($admin['status'] == 200) {
        $adminDeleteRes = deleteData('admins', $adminId);
        if ($adminDeleteRes) {
            redirect('admins.php', 'Something Went Wrong');
        } else {
            redirect('admins.php', 'Admin Deleted Successfully');
        }
    } else {
        redirect('admins.php', $admin['message']);
    }
    // echo $adminId;
} else {
    redirect('admins.php', 'Something Went Wrong');
}
