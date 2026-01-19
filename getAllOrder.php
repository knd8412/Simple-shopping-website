<?php
if(isset($_POST["id"]) && !empty($_POST["id"])){
  require_once("db.php");
  $conn = db::connect();
  $conn->exe("USE `shop`");
  $id = $_POST["id"];
  $userId = $conn->select("SELECT u.`id` FROM `user` AS u WHERE u.`username` = '$id'");
  $userId = $userId[0]["id"];
  $orders = $conn->select("SELECT * , o.`qty` as 'orders' FROM `order` AS o INNER JOIN `product` AS p WHERE o.`product_id` = p.`id` AND o.`status` = 'in the cart'");
    echo json_encode($orders);
};
?>