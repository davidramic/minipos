<?php
session_start();
include "header.php";
include "db.php";

// Provjera da je admin
if($_SESSION['uloga'] != 'admin'){
    echo "<div class='alert alert-danger'>Nemate dozvolu za prodaju.</div>";
    echo "</div></body></html>";
    exit();
}

// Dohvati proizvode koji imaju stock
$products = $conn->query("SELECT * FROM products WHERE stock > 0 ORDER BY name ASC");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    // Dohvati cijenu i stanje
    $stmt = $conn->prepare("SELECT price, stock FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if(!$product){
        echo "<div class='alert alert-danger'>Proizvod ne postoji.</div>";
    }
    elseif($quantity <= 0){
        echo "<div class='alert alert-danger'>Neispravna količina.</div>";
    }
    elseif($quantity > $product['stock']){
        echo "<div class='alert alert-danger'>Nedovoljno na stanju.</div>";
    }
    else{

        $total = $product['price'] * $quantity;

        // INSERT prodaje
        $stmt = $conn->prepare("INSERT INTO sales (product_id, quantity, total_price) VALUES (?, ?, ?)");
        $stmt->bind_param("iid", $product_id, $quantity, $total);

        if($stmt->execute()){

            $sale_id = $conn->insert_id;

            $new_stock = $product['stock'] - $quantity;

            // UPDATE stock
            $stmt2 = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
            $stmt2->bind_param("ii", $new_stock, $product_id);
            $stmt2->execute();

            echo "<div class='alert alert-success'>
            Prodaja uspješna!
            <a href='receipt.php?id=$sale_id' target='_blank' class='btn btn-dark btn-sm ms-2'>
            Print račun
            </a>
            </div>";

        } else {
            echo "<div class='alert alert-danger'>Greška pri prodaji.</div>";
        }
    }
}
?>

<h2>Nova prodaja</h2>

<form method="POST">
    <select name="product_id" class="form-control mb-2" required>
        <option value="">-- Odaberi proizvod --</option>
        <?php while($p = $products->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>">
                <?= htmlspecialchars($p['name']) ?> (<?= $p['stock'] ?> na stanju)
            </option>
        <?php endwhile; ?>
    </select>

    <input type="number" name="quantity" class="form-control mb-2" placeholder="Količina" required min="1">

    <button class="btn btn-dark">Potvrdi prodaju</button>
</form>

</div>
</body>
</html>
