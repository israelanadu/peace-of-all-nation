<?php
require "model_index.php";

    $username = $_POST["fullname"];
    $number = $_POST["number"];

    $validNewUser = registercontact($username, $number);
    if ($validNewUser == true) {
        header("Location: ../index.php");
    }
?>