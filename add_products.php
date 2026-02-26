<?php
include "header.php";
include "db.php";

if($_SESSION['uloga'] != 'admin'){
    echo "<div class='alert alert-danger'>Nemate dozvolu.</div>";
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $zaliha = $_POST['zaliha'];

    $stmt = $conn->prepare("INSERT INTO products (name, price, stock) VALUES (?, ?, ?)");


    $stmt->bind_param("sdi", $name, $price, $stock);

    $stmt->bind_param("sdi", $name, $price, $zaliha);
    $stmt->execute();

    echo "<div class='alert alert-success'>Proizvod dodan!</div>";
}
?>

<h2>Dodaj proizvod</h2>

<form method="POST">
    <input type="text" name="name" class="form-control mb-2" placeholder="Naziv" required>
    <input type="number" step="0.01" name="price" class="form-control mb-2" placeholder="Cijena" required>

    <input type="number" name="zaliha" class="form-control mb-2" placeholder="Zaliha" required>
    <button class="btn btn-dark">Dodaj</button>
</form>