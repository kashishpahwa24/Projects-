<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Grammavine</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@600&family=Lobster+Two:wght@700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-fluid bg-white p-0">



        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top px-4 px-lg-5 py-lg-0">
            <a href="index.php" class="navbar-brand">
                <h1 class="m-0 text-primary"><i class="fa fa-book-reader me-3"></i>Grammavine</h1>
            </a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto">
                    <a href="index.php" class="nav-item nav-link ">Home</a>
                    <a href="about_us.php" class="nav-item nav-link">About Us</a>
                    <a href="classes.php" class="nav-item nav-link">Courses</a>

                    <?php
                    if (isset($_SESSION["email"])) {

                    ?>
                        <a href="view_appointments.php" class="nav-item nav-link">Appointments</a>
                    <?php

                    }
                    ?>

                    <a href="contactus.php" class="nav-item nav-link">Contact Us</a>
                </div>
                <?php
                if (isset($_SESSION["email"])) {
                    echo  "<a href='logout.php' class='btn btn-primary rounded-pill px-3 d-none d-lg-block ms-1'>Logout</a>";
                } else {
                    echo " <a href='login.php' class='btn btn-primary rounded-pill px-3 d-none d-lg-block ms-1'>Log in</a>";
                    echo " <a href='registration.php' class='btn btn-primary rounded-pill px-3 d-none d-lg-block ms-1'>Join Us<i class='fa fa-arrow-right ms-3'></i></a>";
                }
                ?>

                <!-- <a href="signin.php" class="btn btn-primary rounded-pill px-3 d-none d-lg-block ms-1">Sign up</a> -->

            </div>
        </nav>
        <!-- Navbar End -->