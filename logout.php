<?php
    session_start();
    unset($_SESSION["email"]);
    unset($_SESSION["id"]);
    echo "<script>window.location.assign('login.php?msg=logout successfully!!')</script>";
?>