<?php

    spl_autoload_register("load");
    function load($className){
        require_once($className . ".php");
    }

    class Brand{
        public static function create($name){
            $conn = db::connect("localhost","root","","shop");

            $result = $conn->insert("INSERT INTO `brand` (`name`) VALUES ('$name'); ");
            if($result == "duplicate")
                return -2; //Duplicate
            else if($result != null)
                return 1;
            else
                return -1; //Error
        }


        public static function update($id,$newName = ""){ //update and delete
            $conn = db::connect("localhost","root","","shop");
            if($newName == ""){
                $sql = "UPDATE `brand` SET `isdelete` = 1 WHERE `id` = $id";
            }else{
                $sql = "UPDATE `brand` SET `name` = '$newName' WHERE `id` = $id";
            }
            $result = $conn->update($sql);
            if($result)
                return 1;
            else
                return -1;
        }

        public static function select(){
            $conn = db::connect("localhost","root","","shop");
            $sql = "SELECT `id` , `name` FROM `brand` WHERE `isdelete` = 0 AND `isactive` = 1";
            $result = $conn->select($sql);
            if(!empty($result)){
                return $result;
            }else{
                return array();
            }
        }
    }

?>
