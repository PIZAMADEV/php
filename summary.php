<?php
    session_start();
    $_SESSION["age"] = $_POST["age"];
    $_SESSION["sex"] = $_POST["sex"];
    echo $_SESSION["name"]." ".$_SESSION["surname"]." ".$_SESSION["city"]." ".$_SESSION["adres"]." ".$_SESSION["age"]." ".$_SESSION["sex"];
?>
<form action="reset.php" method="POST">
    <button type="submit">Resetuj</button>
</form> 