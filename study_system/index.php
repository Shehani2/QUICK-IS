<!DOCTYPE html>
<html>
<head>
    <title>UniBook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body class="bg-light">
<!-- <?php include('includes/navbar.php'); ?> -->

<!-- Custom styling -->
<style>
    body {
        background: 
            linear-gradient(to right, rgba(184, 193, 181, 0.4), rgba(174, 234, 148, 0.4)),
            url('Uni.jpg'); /* 🔁 Replace with your actual image path */
        background-size: cover;
        background-position: center;
        min-height: 100vh;
        margin: 0;
        padding: 0;
        font-family: sans-serif;
    }

    .welcome-card {
        background-color: #051f18ff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
    }

    .welcome-card:hover {
        transform: scale(1.01);
    }

    .welcome-card h1 {
        color: #00796b;
        font-weight: bold;
    }

    .btn-lg i {
        margin-right: 8px;
    }
</style>


<div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="welcome-card text-center col-md-8 col-lg-6">
        
    <p class="lead mb-4" style="color: #708A58;font-weight: bold;">Access study notes, past papers, and department info all in one place.</p>


        <div class="d-grid gap-3">
            <a href="user/login.php" class="btn btn-primary btn-lg">
                <i class="fas fa-sign-in-alt"></i> User Login
            </a>
            <!-- <a href="user/register.php" class="btn btn-success btn-lg">
                <i class="fas fa-user-plus"></i> User Register
            </a> -->
            <a href="admin/login.php" class="btn btn-dark btn-lg">
                <i class="fas fa-user-shield"></i> Admin Login
            </a>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>