<?php

require '../config/function.php';

$paraResultId = checkParamId('id');
if (is_numeric($paraResultId)) {

    $productId = validate($paraResultId);
    // deleting the record
    $product = getById('products', $productId);
    if ($product['status'] == 200) {
        $response = deleteData('products', $productId);
        if ($response) {
            redirect('products.php', 'Something Went Wrong');
        } else {
            $deleteImage = "../" . $product['data']['image'];
            if (file_exists($deleteImage)) {
                unlink($deleteImage);
            }
            redirect('products.php', 'Product Deleted Successfully');
        }
    } else {
        redirect('products.php', $product['message']);
    }
} else {
    redirect('products.php', 'Something Went Wrong');
}
