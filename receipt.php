<?php
include "db.php";
session_start();

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT s.id, s.quantity, s.total_price, s.created_at,
           p.name, p.price
    FROM sales s
    JOIN products p ON s.product_id = p.id
    WHERE s.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$sale = $result->fetch_assoc();

if(!$sale){
    die("Račun ne postoji.");
}
?>

<?php
$pdv = $sale['total_price'] * 0.17;
$neto = $sale['total_price'] - $pdv;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Račun #<?= $sale['id'] ?></title>
    <style>
        body { font-family: Arial; width: 300px; }
        h2 { text-align:center; }
        hr { border:1px dashed #000; }
        .right { text-align:right; }
        button { margin-top:20px; width:100%; padding:10px; }
    </style>
</head>
<body onload="window.print()">


<div class="text-align:center;">
    <img src="assets/logo.png" style="max-width:150px; margin-bottom:10px;">
<h2>MiniPOS</h2>
</div>

<p>Račun broj: <?= $sale['id'] ?></p>
<p>Datum: <?= $sale['created_at'] ?></p>
<p>Prodavač: <?= $_SESSION['username'] ?? 'Admin' ?></p> <br> 

<hr>

<p><strong>Proizvod:</strong><br>
<?= htmlspecialchars($sale['name']) ?></p>

<p>Količina: <?= $sale['quantity'] ?></p>
<p>Cijena: <?= $sale['price'] ?> KM</p>

<hr>

<p>Neto: <?= number_format($neto,2) ?> KM</p>
<p>PDV: (17%): <?= number_format($pdv,2) ?> KM</p>

<h3 class="right">
Ukupno: <?= number_format($sale['total_price'], 2) ?> KM
</h3>

<hr>
<p style="text-align:center;">Hvala na kupovini!</p>

</body>
</html>