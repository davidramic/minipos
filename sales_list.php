<?php
include "header.php";
include "db.php";

$result = $conn->query("
    SELECT s.id, p.name, s.quantity, s.total_price, s.created_at
    FROM sales s
    JOIN products p ON s.product_id = p.id
    ORDER BY s.id DESC
");
?>

<h2>Povijest prodaja</h2>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Proizvod</th>
        <th>Količina</th>
        <th>Ukupno</th>
        <th>Datum</th>
        <th>PRINT</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= number_format($row['total_price'],2) ?> KM</td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <a href="receipt.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-dark btn-sm">
                    Print
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</div>
</body>
</html>