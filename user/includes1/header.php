<?php
require 'config/function.php';
require 'authentication.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link rel="icon" type="image/png" href="../img/3.svg">
    <title>Dashboard - User</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" />
    <link href="assets/css/styles.css" rel="stylesheet" />
    <!-- <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script> -->
    <!-- Search Bar -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="./css/admindashboard.css" rel="stylesheet" />
    <style>
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            /* Slightly lighter background on hover */
        }
    </style>
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.min.css" />
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/default.min.css" />
    <!-- CSS -->
    <!-- <link rel="stylesheet" href="user/assests2/css/custom.css">
    <link rel="stylesheet" href="user/assests2/css/cardstyles.css"> -->
    <style>
        #layoutSidenav_nav {
            background-color: #2c3e50;
            color: #ecf0f1;
            overflow-y: auto;
            /* Enable vertical scrolling */
            height: 100vh;
            /* Make the sidebar full viewport height */
            position: sticky;
            /* Keep the sidebar in place */
            top: 0;
        }

        #layoutSidenav_nav .sb-sidenav-menu {
            padding: 1rem 0;
        }

        #layoutSidenav_nav .sb-sidenav-menu-heading {
            color: #bdc3c7;
            padding: 0 1rem;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            margin-top: 15px;
        }

        #layoutSidenav_nav .nav-link {
            color: #ecf0f1;
            padding: 0.85rem 1rem;
            position: relative;
            transition: background-color 0.15s ease-out;
        }

        #layoutSidenav_nav .nav-link:hover,
        #layoutSidenav_nav .nav-link.active {
            background-color: #34495e;
            color: #ffffff;
            z-index: 1;
            transform: translateZ(0);
        }

        #layoutSidenav_nav .nav-link .sb-nav-link-icon {
            margin-right: 0.75rem;
        }

        #layoutSidenav_nav .sb-sidenav-collapse-arrow {
            margin-left: auto;
        }

        #layoutSidenav_nav .sb-sidenav-menu-nested .nav-link {
            padding-left: 1rem;
        }

        #layoutSidenav_nav .nav-link.active {
            border-left: 3px solid #3498db;
        }
    </style>
    <link href="./css/user-dashboard.css" rel="stylesheet" />
    <!-- <link href="./user/css/cardstyles.css/> -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <?php include('navbar.php'); ?>
    <div id="layoutSidenav">
        <?php include('sidebar.php'); ?>
        <div id="layoutSidenav_content">
            <main>


                <!-- <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Dashboard - User</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" />
   
    <link href="./user/assests2/css/styles.css" rel="stylesheet" />
    <link href="./css/admindashboard.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->