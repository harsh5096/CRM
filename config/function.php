<?php

session_start();
require 'dbcon.php';
 
// Input Feild Validation
// function validate($inputData)
// {
//     global $conn;
//     $validateData = mysqli_real_escape_string($conn, $inputData);
//     return trim($validateData);
// }
function validate($value) {
    global $conn;
    return isset($value) ? mysqli_real_escape_string($conn, $value) : ''; // ✅ FIXED
}


// Redirect from 1 page to another with the mmessage (status)

function redirect($url, $status)
{
    $_SESSION['status'] = $status;
    header('Location: ' . $url);
    exit(0);
}

// Display messages or status after any process

// function alertMessage()
// {
//     if (isset($_SESSION['status'])) {
//         echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
//             <h6>' . $_SESSION['status'] . '</h6>
//             <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
//         </div>';
//         unset($_SESSION['status']);
//     }
// }

function alertMessage()
{
    if (isset($_SESSION['status'])) {
        echo '<div id="alertMessage" class="alert alert-warning alert-dismissible fade show position-fixed" 
                style="z-index: 1050; justify-content:center; width: 100vw; top: 0; left: 0; margin-top:10px; text-align: center;" role="alert">
                <h6 class="my-2">' . $_SESSION['status'] . '</h6>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
        unset($_SESSION['status']);

        echo '<script>
            setTimeout(function() {
                let alertBox = document.getElementById("alertMessage");
                if (alertBox) {
                    alertBox.classList.remove("show");
                    setTimeout(() => alertBox.remove(), 200); // Delay for fade-out animation
                }
            }, 2000);
        </script>';
    }
}



// CRUD Operations
// Insert record using the function

function insert($tableName, $data)
{
    global $conn;

    $table = validate($tableName);
    $columns = array_keys($data);
    $values = array_values($data);

    $finalColumn = implode(',', $columns);
    $finalValues = "'" . implode("', '", $values) . "'";

    $query = "INSERT INTO $table ($finalColumn) VALUES ($finalValues)";
    $result = mysqli_query($conn, $query);
    return $result;
}

// Update data using this function


function update($tableName, $id, $data)
{
    global $conn;

    $table = validate($tableName);
    $id = validate($id);

    $updateDataString = "";

    foreach ($data as $column => $value) {
        $updateDataString .= "$column = '$value', ";
    }

    // Remove the last comma and space
    $finalUpdateData = rtrim($updateDataString, ", ");

    $query = "UPDATE $table SET $finalUpdateData WHERE id='$id'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query Failed: " . mysqli_error($conn));
    }

    return $result;
}


// function to fetch all the data from table

function getAll($tableName, $status = NULL)
{
    global $conn;

    $table = validate($tableName);
    $status = validate($status);

    if ($status == 'status') {
        $query = "SELECT * FROM $table WHERE status='0'";
    } else {
        $query = "SELECT * FROM $table";
    }
    return mysqli_query($conn, $query);
}

// function to fetch a specific record

function getById($tableName, $id)
{
    global $conn;

    $table = validate($tableName);
    $id = validate($id);

    $query = "SELECT * FROM $table WHERE id='$id' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result) {

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);
            $response = [
                'status' => 200,
                'data' => $row,
                'message' => 'Record Found'
            ];
            return $response;
        } else {
            $response = [
                'status' => 404,
                'message' => 'No Data Found'
            ];
            return $response;
        }
    }
}

// Delete data from database using id

function deleteData($tableName, $id)
{
    global $conn;

    $table = validate($tableName);
    $id = validate($id);

    $query = "DELETE FROM $table WHERE id='$id' LIMIT 1";
    $result = mysqli_query($conn, $query);
}

// Check Parameter Id

function checkParamId($type)
{

    if (isset($_GET[$type])) {
        if ($_GET[$type] != '') {
            return $_GET[$type];
        } else {
            return '<h5>No id found</h5>';
        }
    } else {
        return '<h5>No id given</h5>';
    }
}

// Logout Code

function logoutSession()
{

    unset($_SESSION['loggedIn']);
    unset($_SESSION['loggedInUser']);
}

function jsonResponse($status, $status_type, $message)
{

    header("Content-Type: application/json");
    $response = [
        'status' => $status,
        'status_type' => $status_type,
        'message' => $message
    ];
    echo json_encode($response);
    exit;
}

// getCount function

function getCount($tableName)
{
    global $conn;
    $table = validate($tableName);
    $query = "SELECT * FROM $table";
    $query_run = mysqli_query($conn, $query);
    if ($query_run) {
        $totalCount = mysqli_num_rows($query_run);
        return $totalCount;
    } else {
        return 'Something Went Wrong!';
    }
}


// function to get tax rate based on provience

function getTaxRateByProvince($province)
{
    $taxRates = [
        "Alberta" => 5,
        "British Columbia" => 12,
        "Manitoba" => 12,
        "New Brunswick" => 15,
        "Newfoundland and Labrador" => 15,
        "Northwest Territories" => 5,
        "Nova Scotia" => 15,
        "Nunavut" => 5,
        "Ontario" => 13,
        "Prince Edward Island" => 15,
        "Quebec" => 14.975,
        "Saskatchewan" => 11,
        "Yukon" => 5
    ];

    return $taxRates[$province] ?? 5;
}


// get by phone function
function getByPhone($table, $phone)
{
    global $conn;
    $phone = mysqli_real_escape_string($conn, $phone);
    $query = "SELECT * FROM $table WHERE phone = '$phone' LIMIT 1";
    $result = mysqli_query($conn, $query);
    return mysqli_num_rows($result) > 0 ? mysqli_fetch_assoc($result) : false;
}