<?php

include('../config/function.php');

// Saving admin in table

if (isset($_POST['saveAdmin'])) {

    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);

    if ($name != '' && $email != '' && $password != '') {

        $emailCheck = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
        if ($emailCheck) {
            if (mysqli_num_rows($emailCheck) > 0) {
                redirect('admins-create.php', 'Email Already Exists');
            }
        }

        $bcrypt_password = password_hash($password, PASSWORD_BCRYPT);

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $bcrypt_password,
            'phone' => $phone
        ];
        $result = insert('admins', $data);

        if ($result) {
            redirect('admins.php', 'Admin Created Successfully');
        } else {
            redirect('admin-create.php', 'Something Went Wrong');
        }
    } else {
        redirect('admins-create.php', 'Please fill required feilds');
    }
}

// Update Admin Code

if (isset($_POST['updateAdmin'])) {
    $adminId = validate($_POST['adminId']);

    // fetching data by specific data
    $adminData = getById('admins', $adminId);
    if ($adminData['status'] != 200) {
        redirect('admins-edit.php?id=' . $adminId, 'Please fill required fields.');
    }

    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);

    // Verifying Email

    $EmailCheckQuery = "SELECT * FROM admins WHERE email='$email' AND id!='$adminId'";
    $checkResult = mysqli_query($conn, $EmailCheckQuery);
    if ($checkResult) {
        if ($checkResult) {
            if (mysqli_num_rows($checkResult) > 0) {
                redirect('admins-edit.php?id=' . $adminId, 'Email ALready used by another user');
            }
        }
    }

    if ($password != '') {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    } else {
        $hashedPassword = $adminData['data']['password'];
    }

    if ($name != '' && $email != '') {
        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'phone' => $phone
        ];
        $result = update('admins', $adminId, $data);

        if ($result) {
            // redirect('admins-edit.php?id' . $adminId, 'Admin Updated Successfully');
            redirect('admins.php', 'Admin Updated Successfully');
        } else {
            redirect('admins-edit.php?id' . $adminId, 'Something Went Wrong');
        }
    } else {
        redirect('admins-create.php', 'Please fill required feilds');
    }
}

// Saving Staff in staff table

if (isset($_POST['saveStaff'])) {

    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);

    if ($name != '' && $email != '' && $password != '') {

        $emailCheck = mysqli_query($conn, "SELECT * FROM staff WHERE email='$email'");
        if ($emailCheck) {
            if (mysqli_num_rows($emailCheck) > 0) {
                redirect('staffs-create.php', 'Email Already Exists');
            }
        }

        $bcrypt_password = password_hash($password, PASSWORD_BCRYPT);

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $bcrypt_password,
            'phone' => $phone
        ];
        $result = insert('staff', $data);

        if ($result) {
            redirect('staffs.php', 'Staff Created Successfully');
        } else {
            redirect('staffs-create.php', 'Something Went Wrong');
        }
    } else {
        redirect('staffs-create.php', 'Please fill required feilds');
    }
}

// Update Staff code

if (isset($_POST['updateStaff'])) {
    $staffId = validate($_POST['staffId']);

    // fetching data by specific data
    $staffData = getById('staff', $staffId);
    if ($staffData['status'] != 200) {
        redirect('staffs-edit.php?id=' . $staffId, 'Please fill required fields.');
    }

    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);

    // Verifying Email

    $EmailCheckQuery = "SELECT * FROM staff WHERE email='$email' AND id!='$staffId'";
    $checkResult = mysqli_query($conn, $EmailCheckQuery);
    if ($checkResult) {
        if ($checkResult) {
            if (mysqli_num_rows($checkResult) > 0) {
                redirect('staffs-edit.php?id=' . $staffId, 'Email ALready used by another user');
            }
        }
    }

    if ($password != '') {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    } else {
        $hashedPassword = $staffData['data']['password'];
    }

    if ($name != '' && $email != '') {
        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'phone' => $phone
        ];
        $result = update('staff', $staffId, $data);

        if ($result) {
            // redirect('admins-edit.php?id' . $adminId, 'Admin Updated Successfully');
            redirect('staffs.php', 'Staff Updated Successfully');
        } else {
            redirect('staffs-edit.php?id' . $staffId, 'Something Went Wrong');
        }
    } else {
        redirect('staffs-create.php', 'Please fill required feilds');
    }
}


// Create Category

if (isset($_POST['saveCategory'])) {
    $name = validate($_POST['name']);
    $description = validate($_POST['description']);
    $status = isset($_POST['status']) == true ? 1 : 0;

    $data = [
        'name' => $name,
        'description' => $description,
        'status' => $status
    ];

    // inserting in the table

    $result = insert('categories', $data);

    if ($result) {
        redirect('categories.php', 'Category Created Successfully');
    } else {
        redirect('categories-create.php', 'Something Went Wrong');
    }
}

// Update Category

if (isset($_POST['updateCategory'])) {

    $categoryId = validate($_POST['categoryId']);
    $name = validate($_POST['name']);
    $description = validate($_POST['description']);
    $status = isset($_POST['status']) == true ? 1 : 0;

    $data = [
        'name' => $name,
        'description' => $description,
        'status' => $status
    ];

    // updation in the table

    $result = update('categories', $categoryId, $data);

    if ($result) {
        redirect('categories.php', 'Category Updated Successfully');
    } else {
        redirect('categories-edit.php', 'Something Went Wrong');
    }
}

// Create Product

if (isset($_POST['saveProduct'])) {
    $category_id = validate($_POST['category_id']);
    $name = validate($_POST['name']);
    $description = validate($_POST['description']);
    $price = validate($_POST['price']);
    $quantity = validate($_POST['quantity']);
    $barcode = validate($_POST['barcode']); // Get barcode from form
    $status = isset($_POST['status']) == true ? 1 : 0;
 
    // Check if barcode already exists
    $checkBarcode = mysqli_query($conn, "SELECT * FROM products WHERE barcode='$barcode'");
    if (mysqli_num_rows($checkBarcode) > 0) {
        redirect('products-create.php', 'Barcode already exists! Please enter a unique barcode.');
    }
 
    // Image storing
 
    if ($_FILES['image']['size'] > 0) {
 
        $path = "../assets/uploads/products";
        $image_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
 
        $filename = time() . '.' . $image_ext;
 
        move_uploaded_file($_FILES['image']['tmp_name'], $path . "/" . $filename);
 
        $finalImage = "assets/uploads/products/" . $filename;
    } else {
 
        $finalImage = '';
    }
 
    $data = [
        'category_id' => $category_id,
        'name' => $name,
        'description' => $description,
        'price' => $price,
        'quantity' => $quantity,
        'barcode' => $barcode,
        'image' => $finalImage,
        'status' => $status
    ];
 
    // inserting in the table
 
    $result = insert('products', $data);
 
    if ($result) {
        redirect('products.php', 'Product Created Successfully');
    } else {
        redirect('products-create.php', 'Something Went Wrong');
    }
}

// Update Product
// Update Product
 
if (isset($_POST['updateProduct'])) {
 
    $product_id = validate($_POST['product_id']);
 
    $productData = getById('products', $product_id);
 
    if (!$productData) {
        redirect('products.php', 'No such product found');
    }
 
    $category_id = validate($_POST['category_id']);
    $name = validate($_POST['name']);
    $description = validate($_POST['description']);
    $price = validate($_POST['price']);
    $quantity = validate($_POST['quantity']);
    $barcode = validate($_POST['barcode']);
    $status = isset($_POST['status']) == true ? 1 : 0;
 
    // Image storing
 
    if ($_FILES['image']['size'] > 0) {
 
        $path = "../assets/uploads/products";
        $image_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
 
        $filename = time() . '.' . $image_ext;
 
        move_uploaded_file($_FILES['image']['tmp_name'], $path . "/" . $filename);
 
        $finalImage = "assets/uploads/products/" . $filename;
 
        $deleteImage = "../" . $productData['data']['image'];
        if (file_exists($deleteImage)) {
            unlink($deleteImage);
        }
    } else {
 
        $finalImage = $productData['data']['image'];
    }
 
    $data = [
        'category_id' => $category_id,
        'name' => $name,
        'description' => $description,
        'price' => $price,
        'quantity' => $quantity,
        'barcode' => $barcode,
        'image' => $finalImage,
        'status' => $status
    ];
 
    // inserting in the table
 
    $result = update('products', $product_id, $data);
 
    if ($result) {
        redirect('products.php', 'Product Updated Successfully');
    } else {
        redirect('products-create.php', 'Something Went Wrong');
    }
}

//  Create Customer

if (isset($_POST['saveCustomer'])) {

    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);
    $address = validate($_POST['address']);
    $city = validate($_POST['city']);
    $state = validate($_POST['state']);
    $zip_code = validate($_POST['zip_code']);
    $country = validate($_POST['country']);
    $status = isset($_POST['status']) ? 1 : 0;

    if ($name != '') {

        // Checking email
        $emailCheck = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email'");
        if ($emailCheck) {
            if (mysqli_num_rows($emailCheck) > 0) {
                redirect('customers.php', 'Email Id Already Exists');
            }
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'zip_code' => $zip_code,
            'country' => $country,
            'status' => $status
        ];

        $result = insert('customers', $data);
        if ($result) {
            redirect('customers.php', 'Customer Created Successfully');
        } else {
            redirect('customers.php', 'Something Went Wrong');
        }
    } else {
        redirect('customers.php', 'Please fill required fields');
    }
}


// Update Customer

if (isset($_POST['updateCustomer'])) {
    $customerId = validate($_POST['customerId']);
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);
    $address = validate($_POST['address']);
    $city = validate($_POST['city']);
    $state = validate($_POST['state']);
    $zip_code = validate($_POST['zip_code']);
    $country = validate($_POST['country']);
    $status = isset($_POST['status']) ? 1 : 0;

    if ($name != '') {

        // Checking email
        $emailCheck = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email' AND id!='$customerId'");
        if ($emailCheck) {
            if (mysqli_num_rows($emailCheck) > 0) {
                redirect('customers-edit.php?id=' . $customerId, 'Email Id Already Exists');
            }
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'zip_code' => $zip_code,
            'country' => $country,
            'status' => $status
        ];

        $result = update('customers', $customerId, $data);
        if ($result) {
            redirect('customers.php', 'Customer Updated Successfully');
        } else {
            redirect('customers.php', 'Something Went Wrong');
        }
    } else {
        redirect('customers.php', 'Please fill required fields');
    }
}



// Create Vendors 


if (isset($_POST['saveVendor'])) {

    $name = validate($_POST['name']);
    $cname = validate($_POST['cname']);
    $city = validate($_POST['city']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);
    $address = validate($_POST['address']);
    $status = isset($_POST['status']) ? 1 : 0;

    if ($name != '' && $cname != '' && $email != '' && $address != '') {

        // Checking email
        $emailCheck = mysqli_query($conn, "SELECT * FROM vendors WHERE email='$email'");
        if ($emailCheck) {
            if (mysqli_num_rows($emailCheck) > 0) {
                redirect('vendors.php', 'Email Id Already Exists');
            }
        }

        $data = [
            'name' => $name,
            'cname' => $cname,
            'city' => $city,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'status' => $status
        ];

        $result = insert('vendors', $data);
        if ($result) {
            redirect('vendors.php', 'Vendor Created Successfully');
        } else {
            redirect('vendors.php', 'Something Went Wrong');
        }
    } else {
        redirect('vendors.php', 'Please fill required fields');
    }
}

// Update Vendor 

if (isset($_POST['updatevendor'])) {
    $vendorId = validate($_POST['vendorId']);
    $name = validate($_POST['name']);
    $cname = validate($_POST['cname']);
    $city = validate($_POST['city']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);
    $address = validate($_POST['address']);
    $status = isset($_POST['status']) ? 1 : 0;

    if ($name != '') {

        // Checking email
        $emailCheck = mysqli_query($conn, "SELECT * FROM vendors WHERE email='$email' AND id!='$vendorId'");
        if ($emailCheck) {
            if (mysqli_num_rows($emailCheck) > 0) {
                redirect('vendors-edit.php?id=' . $vendorId, 'Email Id Already Exists');
            }
        }

        $data = [
            'name' => $name,
            'cname' => $cname,
            'city' => $city,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'status' => $status
        ];

        $result = update('vendors', $vendorId, $data);
        if ($result) {
            redirect('vendors.php', 'Vendor Updated Successfully');
        } else {
            redirect('vendors.php', 'Something Went Wrong');
        }
    } else {
        redirect('vendors.php', 'Please fill required fields');
    }
}









// Saving Warehouse Staff in warehouse table
 
if (isset($_POST['saveWarehouse'])) {
 
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);
 
    if ($name != '' && $email != '' && $password != '') {
 
        $emailCheck = mysqli_query($conn, "SELECT * FROM warehouse_staff WHERE email='$email'");
        if ($emailCheck) {
            if (mysqli_num_rows($emailCheck) > 0) {
                redirect('staffs-create.php', 'Email Already Exists');
            }
        }
 
        $bcrypt_password = password_hash($password, PASSWORD_BCRYPT);
 
        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $bcrypt_password,
            'phone' => $phone
        ];
        $result = insert('warehouse_staff', $data);
 
        if ($result) {
            redirect('warehouse.php', 'Warehouse Staff Created Successfully');
        } else {
            redirect('warehouse-create.php', 'Something Went Wrong');
        }
    } else {
        redirect('staffs-create.php', 'Please fill required feilds');
    }
}
 
// wareouse update staff
 
if (isset($_POST['updateWarehouse'])) {
    $staffId = validate($_POST['warehouseId']);
 
    // fetching data by specific data
    $staffData = getById('staff', $staffId);
    if ($staffData['status'] != 200) {
        redirect('warehouse-edit.php?id=' . $staffId, 'Please fill required fields.');
    }
 
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);
 
    // Verifying Email
 
    $EmailCheckQuery = "SELECT * FROM warehouse_staff WHERE email='$email' AND id!='$staffId'";
    $checkResult = mysqli_query($conn, $EmailCheckQuery);
    if ($checkResult) {
        if ($checkResult) {
            if (mysqli_num_rows($checkResult) > 0) {
                redirect('warehouse-edit.php?id=' . $staffId, 'Email ALready used by another user');
            }
        }
    }
 
    if ($password != '') {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    } else {
        $hashedPassword = $staffData['data']['password'];
    }
 
    if ($name != '' && $email != '') {
        $data = [
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'phone' => $phone
        ];
        $result = update('warehouse_staff', $staffId, $data);
 
        if ($result) {
            // redirect('admins-edit.php?id' . $adminId, 'Admin Updated Successfully');
            redirect('warehouse.php', 'Warehouse Staff Updated Successfully');
        } else {
            redirect('warehouse-edit.php?id' . $staffId, 'Something Went Wrong');
        }
    } else {
        redirect('warehouse-create.php', 'Please fill required feilds');
    }
}