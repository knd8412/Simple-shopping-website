<?php
$username = $_COOKIE["user"];
if(isset($username) && !empty($username) && isset($_POST["price"]) && !empty($_POST["price"])){
    $price = $_POST["price"];
    require_once("db.php");
    $conn = db::connect();
    $conn->exe("USE `shop`");
    $conn->getConnection()->beginTransaction();
    $userId = $conn->first("SELECT u.`id` FROM `user` AS u WHERE u.`username`='$username'"); //get user id
    $userId = $userId["id"];
    $reciptId = $conn->insert("INSERT INTO `recipt` (`user_id`,`price`) VALUES ($userId,$price)"); //add recipt
    $result = $conn->update("UPDATE `order` SET `recipt_id` = $reciptId,`status` = 'sold' WHERE `order`.`user_id` = $userId AND `order`.`status` = 'in the cart'");
    if($result){
        $conn->getConnection()->commit();
        echo "true";
    }else{
        $conn->getConnection()->rollBack();
        echo "false";
    }
}else{
    echo "لطفا ابتدا وارد حساب کاربری خود شوید";
}
?>