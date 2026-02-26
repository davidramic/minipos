<?php
include "header.php";
include "db.php";

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<h2>Lista proizvoda</h2>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Naziv</th>
        <th>Cijena</th>
        <th>Zaliha</th>
        <?php if($_SESSION['uloga'] == 'admin'): ?>
            <th>Akcije</th>
        <?php endif; ?>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= $row['price'] ?> KM</td>
            <td><?= $row['stock'] ?></td>

            <?php if($_SESSION['uloga'] == 'admin'): ?>
                <td>
                    <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete_product.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endwhile; ?>
</table>