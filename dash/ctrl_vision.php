<?php
require "model_vision.php";

    $head = $_POST["head"];
    $body = $_POST["body"];

    $validinfo = visionsharing($head, $body);
    if ($validinfo == true) {
        header("Location: ./dashboard.php");
    }
?>