<?php
if(isset($_POST) && !empty($_POST)) {
    if($_POST["event"] == "getAll") {
        require_once("db.php");
        $conn = db::connect();
        $conn->exe("USE `shop`");
        $users = $conn->select("SELECT * FROM `user`");
        echo json_encode($users);
    }
}
?>