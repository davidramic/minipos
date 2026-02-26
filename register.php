<?php
include "db.php";

if(isset($_POST['register'])) {
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password)
VALUES ('$username', '$password')";

if($conn->query($sql) === TRUE) {
echo "Korisnik uspješno registriran 🔥";
} else {
echo "Greška: " . $conn->error;
}
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Registracija</h2>

<form method="POST">
Username: <input type="text" name="username"><br><br>
Password: <input type="password" name="password"><br><br>
<button type="submit" name="register">Registriraj</button>
</form>

</body>
</html>