<?php

require 'config/function.php';

// Pressing Sign In Button
if (isset($_POST['staffLoginBtn'])) {
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);

    // Checking the fields are filled or not
    if ($email != '' && $password != '') {
        $query = "SELECT * FROM staff WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        // Email checking
        if ($result) {

            if (mysqli_num_rows($result) == 1) {

                // Password matching
                $row = mysqli_fetch_assoc($result);
                $hashedPassword = $row['password'];

                if (!password_verify($password, $hashedPassword)) {
                    redirect('staff-login.php', 'Invalid Password');
                }

                // Storing Authentication Data

                $_SESSION['loggedIn'] = true;
                $_SESSION['loggedInUser'] = [
                    'user_id' => $row['id'],
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'phone' => $row['phone'],
                ];

                redirect('staff-dashboard.php', 'Logged In Successfully');
            } else {
                redirect('staff-login.php', 'Invalid Email Address');
            }
        } else {
            redirect('staff-login.php', 'Something Went Wrong');
        }
    } else {
        redirect('staff-login.php', 'All feilds are mandatory');
    }
}
