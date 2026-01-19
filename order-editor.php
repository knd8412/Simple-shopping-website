<?php
if(isset($_POST["id"]) && !empty($_POST["id"]) && isset($_COOKIE["user"]) && !empty($_COOKIE["user"])){
    require_once("db.php");
    $id = $_POST["id"];
    $username = $_COOKIE["user"];
    $conn = db::connect();
    $conn->exe("USE `shop`");
    $userId = $conn->first("SELECT u.`id` FROM `user` AS u WHERE u.`username`='$username'");
    $userId = $userId["id"];
    if($_POST["work"]=="delete"){
        $inventory = $conn->first("SELECT p.`qty` FROM `product` AS p WHERE p.`id` = $id");
        $inventory = $inventory["qty"];
        $qty3 = $conn->first("SELECT o.`qty` FROM `order` AS o WHERE o.`product_id` = $id");
        var_dump($qty3);
        $qty3 = $qty3["qty"];
        $inventory2 = $inventory + $qty3;
        $conn->update("DELETE FROM `order` WHERE `product_id` = $id");
        $conn->update("UPDATE `product` SET `qty`=$inventory2 WHERE `id` = $id");

    }elseif($_POST["work"]=="edit"){
        $qty = $_POST["qty"];
        $inventory = $conn->first("SELECT p.`qty` FROM `product` AS p WHERE p.`id` = $id");
        $inventory = $inventory["qty"];
        $qty2 = $conn->first("SELECT o.`qty` FROM `order` AS o WHERE o.`product_id` = $id");
        $qty2 = $qty2["qty"];
        $newinventory = $inventory + $qty2 - $qty; //the new qty of the product
        $conn->update("UPDATE `order` SET `qty` = $qty WHERE `product_id` = $id AND `user_id` = $userId AND `status` = 'in the cart'");
        $conn->update("UPDATE `product` SET `qty` = $newinventory WHERE `id` = $id");
    }
}else{
    return "false";
}



?>