<?php
    require_once ("product.php");
    require_once ("file-management.php");
    require_once ("db.php");
    date_default_timezone_set("Asia/Tehran");

    if(isset($_POST['name']) && !empty($_POST['name']) && isset($_COOKIE['user']) && !empty($_COOKIE['user'])){
        $name = $_POST['name'];
        $color = $_POST['color'];
        $brand = $_POST['brand'];
        $price = $_POST['price'];
        $file = $_FILES['pic'];
        $fileName = $file['name'];
        $result = Product::create($name,$color,$brand,"",$price);
        var_dump($file);
        if($result){
            $src = FileManagement::upload($file);
            var_dump($src);
            if($src) {
                $conn = db::connect("localhost","root","","shop");
                $sql = "INSERT INTO `image` (`name`,`src`,`product_id`) VALUES ('$fileName','$src',$result)";
                $imageId = $conn->insert($sql);
            }
        }
        header("Location: panel.php");
    }
?>
