<?php
    session_start();
    $_SESSION["name"] = $_POST["name"];
    $_SESSION["surname"] = $_POST["surname"];
?>
<form action="form3.php" method="POST">
    <label for="city">City: </label></br>
    <input type="text" name="city" id="city"></br>
    <label for="adres">Adres: </label></br>
    <input type="text" name="adres" id="adres"></br></br>
    <button type="submit">Dalej</button>
</form> 