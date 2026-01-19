<?php
    session_start();
    spl_autoload_register("load");
    function load($className){
        require_once($className . ".php");
    }
class Product
{
    public static function create($name,$color,$brand,$weight = "", $price = 0 , $qty = 0){
        $conn = db::connect("localhost","root","","shop");
        $sql = "INSERT INTO `product` (`name`,`color`,`brand`,`weight`,`price`,`qty`)
                VALUES ('$name','$color','$brand','$weight',$price,$qty);";
        $result = $conn->insert($sql);
        if($result){
            return $result;
        }
        return false;
    }


    public static function getImage($id){
        $conn = db::connect("localhost","root","","shop");
        $sql = "SELECT i.`src` as `imageId` 
                FROM `product` as p
                LEFT JOIN  `image` as i
                ON p.`id` = i.`product_id`
                WHERE p.`id` = $id" ;
        $result = $conn->select($sql);
        return $result[0]['imageId'];
    }
    public static function remove($id){
        $conn = db::connect("localhost","root","","shop");
        $sql = "UPDATE `product` SET `isdelete` = 1 WHERE `id` = '$id'";
        $result = $conn->update($sql);
        return $result;
    }
    public static function getAllProducts(){
        $conn = db::connect("localhost","root","","shop");
        $sql = "SELECT p.`name` as 'productName' , p.`id` , p.color , p.isactive , p.isdelete , p.brand , p.price , i.`name` , i.`src` 
                FROM `product` as p
                LEFT JOIN  `image` as i
                ON p.`id` = i.`product_id` 
                WHERE p.`isdelete` = 0" ;
        $result = $conn->select($sql);
        if($result){
            return $result;
    }
        return false;
    }
    public static function getProduct($id){
        $conn = db::connect("localhost","root","","shop");
        $sql = "SELECT p.* , p.`name` as 'productName' , i.`name` , i.`src` , i.`id` as 'imageId'
                FROM `product` as p
                LEFT JOIN  `image` as i
                ON p.`id` = i.`product_id`
                WHERE p.id = $id" ;
        $result = $conn->first($sql);
        if($result){
            return $result;
        }
        return false;
    }
    public static function getBrandOf($id){
        $conn = db::connect("localhost","root","","shop");
        $sql = "SELECT b.`name` , b.`id` 
                FROM `product` as p
                LEFT JOIN  `brand` as b
                ON p.`brand` = b.`id`
                WHERE p.`id` = $id" ;
        $result = $conn->first($sql);
        if(isset($result['name'])){
            return $result;
        }else {
            return false;
        }
    }

    public static function getAllBrand(){
        $conn = db::connect("localhost","root","","shop");
        $sql = "SELECT b.`id`,b.`name` FROM `brand` AS b WHERE `isdelete` = 0";
        $result = $conn->select($sql);
        if(isset($result[0])){
            return $result;
        }else {
            return false;
        }
    }
}

?>
