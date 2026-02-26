<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mini POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>


<div class="text-center p-2">
    <img src="assets/logo.png" style="max-height:60px;">
</div>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">

        <a class="navbar-brand" href="dashboard.php">Mini POS</a>

        <div>
            <a class="btn btn-outline-light btn-sm" href="dashboard.php">Dashboard</a>
            <a class="btn btn-outline-light btn-sm" href="list_products.php">Proizvodi</a>

            <!-- SVI VIDE OVO -->
            <a class="btn btn-outline-light btn-sm" href="add_products.php">Dodaj</a>
            <a class="btn btn-outline-light btn-sm" href="sale.php">Prodaja</a>
            <a class="btn btn-outline-light btn-sm" href="sales_list.php">Prodajna Lista</a>
            <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
    
               <li class="nav-item">
                <a class="nav-link" href="sales_list.php">Prodaje </a>
        </li>
        

        </div>
    

    </div>
</nav>

<div class="container mt-4">