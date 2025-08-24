<!-- // admin loin -->
<?php

require './config/function.php';

// Pressing Sign In Button
if (isset($_POST['loginBtn'])) {
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);

    // Checking the fields are filled or not
    if ($email != '' && $password != '') {
        $query = "SELECT * FROM admins WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        // Email checking
        if ($result) {

            if (mysqli_num_rows($result) == 1) {

                // Password matching
                $row = mysqli_fetch_assoc($result);
                $hashedPassword = $row['password'];

                if (!password_verify($password, $hashedPassword)) {
                    redirect('admin-login.php', 'Invalid Password');
                }

                // Storing Authentication Data

                $_SESSION['loggedIn'] = true;
                $_SESSION['loggedInUser'] = [
                    'user_id' => $row['id'],
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'phone' => $row['phone'],
                ];

                redirect('admin/index.php', 'Logged In Successfully');
            } else {
                redirect('admin-login.php', 'Invalid Email Address');
            }
        } else {
            redirect('admin-login.php', 'Something Went Wrong');
        }
    } else {
        redirect('admin-login.php', 'All feilds are mandatory');
    }
}





//userlogin //staff

// if (isset($_POST['userloginBtn'])) {
//     $email = validate($_POST['email']);
//     $password = validate($_POST['password']);

//     // Checking the fields are filled or not
//     if ($email != '' && $password != '') {
//         $query = "SELECT * FROM staff WHERE email='$email' LIMIT 1";
//         $result = mysqli_query($conn, $query);

//         // Email checking
//         if ($result) {

//             if (mysqli_num_rows($result) == 1) {

//                 // Password matching
//                 $row = mysqli_fetch_assoc($result);
//                 $hashedPassword = $row['password'];

//                 if (!password_verify($password, $hashedPassword)) {
//                     redirect('admin-login.php', 'Invalid Password');
//                 }

//                 // Storing Authentication Data

//                 $_SESSION['loggedIn'] = true;
//                 $_SESSION['loggedInUser'] = [
//                     'user_id' => $row['id'],
//                     'name' => $row['name'],
//                     'email' => $row['email'],
//                     'phone' => $row['phone'],
//                 ];

//                 redirect('staff-dashboard.php', 'Logged In Successfully');
//             } else {
//                 redirect('admin-login.php', 'Invalid Email Address');
//             }
//         } else {
//             redirect('admin-login.php', 'Something Went Wrong');
//         }
//     } else {
//         redirect('admin-login.php', 'All feilds are mandatory');
//     }
// }



if (isset($_POST['userloginBtn'])) {
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
 
    if ($email != '' && $password != '') {
        // First, check in staff table
        $staffQuery = "SELECT * FROM staff WHERE email='$email' LIMIT 1";
        $staffResult = mysqli_query($conn, $staffQuery);
 
        if ($staffResult && mysqli_num_rows($staffResult) == 1) {
            $row = mysqli_fetch_assoc($staffResult);
            if (password_verify($password, $row['password'])) {
                $_SESSION['loggedIn'] = true;
                $_SESSION['loggedInUser'] = [
                    'user_id' => $row['id'],
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'phone' => $row['phone'],
                ];
                redirect('staff-dashboard.php', 'Logged In Successfully as Staff');
            } else {
                redirect('admin-login.php', 'Invalid Password');
            }
        } else {
            // If not found in staff, check in warehouse_staff
            $whQuery = "SELECT * FROM warehouse_staff WHERE email='$email' LIMIT 1";
            $whResult = mysqli_query($conn, $whQuery);
 
            if ($whResult && mysqli_num_rows($whResult) == 1) {
                $row = mysqli_fetch_assoc($whResult);
                if (password_verify($password, $row['password'])) {
                    $_SESSION['loggedIn'] = true;
                    $_SESSION['loggedInUser'] = [
                        'user_id' => $row['id'],
                        'name' => $row['name'],
                        'email' => $row['email'],
                        'phone' => $row['phone'],
                    ];
                    redirect('./warehouse/warehouse-dashboard.php', 'Logged In Successfully as Warehouse Staff');
                } else {
                    redirect('admin-login.php', 'Invalid Password');
                }
            } else {
                redirect('admin-login.php', 'Invalid Email Address');
            }
        }
    } else {
        redirect('admin-login.php', 'All fields are mandatory');
    }
}