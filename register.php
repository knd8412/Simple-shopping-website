<?php
require_once("db.php");
$username = $_POST['username'];
$password = $_POST['password'];
$password2 = $_POST['passwordr'];
$date = date('Y/m/d h:i:s');
if(isset($username) && !empty($username) && isset($password) && !empty($password)&& isset($password2) && !empty($password2) && $password==$password2){
    $hash =md5($password);
    $conn = db::connect();
    $conn->exe("USE `shop`");
    $users = $conn->getConnection()->prepare("SELECT * FROM `user` WHERE `user`.`username` = :username LIMIT 1;");
    $users->bindParam(":username",$username);
    $users->execute();
    $result = $users->fetchAll(PDO::FETCH_ASSOC);
    if(!empty($result[0])){
        echo "3";
        exit();
    }else{
        $newuser = $conn->insert("INSERT INTO `user` (`username`,`password`,`last_login`) VALUES ('$username','$hash','$date')");
        setcookie("user","",time()-86400);
        setcookie("user",$username,time()+3*86400);
        echo "1";
    }
}else{
        echo "2";
        exit();
    }
?>