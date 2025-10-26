<?php
    session_start();
    $_SESSION["city"] = $_POST["city"];
    $_SESSION["adres"] = $_POST["adres"];
?>
<form action="summary.php" method="POST">
    <label for="age">Age: </label></br>
    <input type="text" name="age" id="age"></br>
    <label for="sex">Sex: </label></br>
    <input type="text" name="sex" id="sex"></br></br>
    <button type="submit">Dalej</button>
</form> 