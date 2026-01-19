<?php
require_once("brand-controller.php");
if(isset($_POST) && !empty($_POST)){
    switch($_POST['work']){
        case "delete":
            $result = brand::update($_POST[id]);
            break;
        case "edit":
            $result = brand::update($_POST['id'],$_POST['name']);
            break;
    }
    if($result==1){
        return "complete";
    }else{
        return "err";
    }
};
?>