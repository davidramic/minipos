<?php
include "header.php";
include "db.php";

if($_SESSION['uloga'] != 'admin'){
    echo "<div class='alert alert-danger'>Nemate dozvolu.</div>";
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: list_products.php");
exit();

?>

</div>
</body>
</html>