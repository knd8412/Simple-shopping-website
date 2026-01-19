<?php
require_once("db.php");
$username = $_POST['username'];
$password = $_POST['password'];
$date = date('Y/m/d h:i:s');
if(isset($username) && !empty($username) && isset($password) && !empty($password)){
    $hash =md5($password);
    $conn = db::connect();
    $conn->exe("USE `shop`");
    $users = $conn->getConnection()->prepare("SELECT * FROM `user` WHERE `username` = :username AND `password` = :password LIMIT 1;");
    $users->bindParam(":username",$username);
    $users->bindParam(":password",$hash);
    $users->execute();
    $result = $users->fetchAll(PDO::FETCH_ASSOC);

    if(empty($result[0])){
        echo false;
    }else{
        if ($conn->update("UPDATE `user`
        SET `last_login` = '$date'
        WHERE `username` = '$username';")) {
            setcookie("user", "", time() - 86400);
            setcookie('user', $username, time() + 3 * 86400);
            echo true;
        }else{
            echo "ERORR";
        }
    }

}
?>