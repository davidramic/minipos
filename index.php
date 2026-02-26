<?php
include "db.php";
?>


<!DOCTYPE html>
<html>
  <head>
    <title>MiniPOS</title>
  </head>
  <body>
   
  <h2>Unesi svoje ime: </h2>

  <form method ="POST">
      <input type="text" name="ime">    
      <button type="submit">Pošalji</button>
</form>    

<?php

if(isset($_POST['ime'])) {
    $ime = $_POST['ime'];
    echo "<h3>Pozdrav " .$ime. " Dobrodošao </h3>";
}

  ?>

  </body>
</html>