<?php
if(isset($_COOKIE["user"]) && !empty($_COOKIE["user"]) && isset($_POST["id"]) && isset($_POST["qty"]) && !empty($_POST["id"]) && !empty($_POST["qty"])){
    $id = $_POST["id"];
    $qty = $_POST["qty"];
    $username = $_COOKIE["user"];
    require_once("db.php");
    $conn = db::connect();
    $conn->exe("USE `shop`");
    $userID = $conn->select("SELECT u.`id` FROM `user` as u WHERE u.`username` = '$username'");//get the id of user
    $userID = $userID[0]["id"];//change the array id to string id
    $orders = $conn->select("SELECT * FROM `order` as o WHERE o.`user_id` = '$userID' AND o.`product_id` = $id AND o.`status` = 'in the cart'");
    $inventory = $conn->first("SELECT p.`qty` FROM `product` AS p WHERE p.`id` = $id");
    $inventory = $inventory["qty"];//change the array id to string id
    if(empty($orders) && $inventory>= $qty){
        $newinventory = $inventory - $qty;
        $conn->update("UPDATE `product` SET `qty`= $newinventory WHERE `id` = $id");
        $add = $conn->insert("INSERT INTO `order` (`user_id`,`product_id`,`qty`,`status`) VALUES ($userID,$id,$qty,'in the cart')");
        if($add){
            header("Location: shop.php");
        }else{
            echo "false";
        }
    }else{
        echo "کمبود موجودی";
    }
}else{
  echo "ERR2";
}
?>