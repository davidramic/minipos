<?php
include "header.php";
include "db.php";

if($_SESSION['uloga'] != 'admin'){
    echo "<div class='alert alert-danger'>Nemate dozvolu.</div>";
    echo "</div></body></html>";
    exit();
}

$id = (int)$_GET['id'];

// Uzmi proizvod
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if(!$product){
    echo "<div class='alert alert-danger'>Proizvod ne postoji.</div>";
    echo "</div></body></html>";
    exit();
}

// UPDATE
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $nabavna_cijena = $_POST['nabavna_cijena'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, nabavna_cijena=?, stock=? WHERE id=?");
    $stmt->bind_param("sddii", $name, $price, $nabavna_cijena, $stock, $id);
    $stmt->execute();

    echo "<div class='alert alert-success'>Proizvod ažuriran!</div>";

    // Refresh podataka nakon update
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
}
?>

<h2>Uredi proizvod</h2>

<form method="POST">

    <input type="text" 
           name="name" 
           class="form-control mb-2" 
           value="<?= htmlspecialchars($product['name']) ?>" 
           placeholder="Naziv proizvoda" 
           required>

    <input type="number" 
           step="0.01" 
           name="price" 
           class="form-control mb-2" 
           value="<?= $product['price'] ?>" 
           placeholder="Prodajna cijena" 
           required>

    <input type="number" 
           step="0.01" 
           name="nabavna_cijena" 
           class="form-control mb-2" 
           value="<?= $product['nabavna_cijena'] ?>" 
           placeholder="Nabavna cijena" 
           required>

    <input type="number" 
           name="stock" 
           class="form-control mb-2" 
           value="<?= $product['stock'] ?>" 
           placeholder="Zaliha" 
           required>

    <button class="btn btn-dark">Spremi izmjene</button>

</form>

</div>
</body>
</html>