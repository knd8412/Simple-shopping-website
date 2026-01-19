<?php
require_once("brand-controller.php");

if(isset($_POST['name']) && !empty($_POST['name']) && isset($_COOKIE['user']) && !empty($_COOKIE['user'])) {
    $name = $_POST['name'];
    $name = htmlspecialchars($name);
    $result = brand::create("$name");
    if ($result) {
        header("Location: panel.php");
    } else {
        echo "ERR";
    }
}

?>