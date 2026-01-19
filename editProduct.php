<?php
    require_once ("file-management.php");
    require_once ("product.php");
    require_once ("db.php");
    $file2 = "";
if(isset($_POST['name']) && !empty($_POST['name']) && isset($_COOKIE['user']) && !empty($_COOKIE['user'])){
    $conn = db::connect("localhost","root","","shop");
        $productId = $_POST['id'];
        if(isset($_FILES['pic']) && !empty($_FILES['pic'])){
            $file = $_FILES['pic'];
            $fileName = $file['name'];
            $imageId = $_POST['imageId'];
            $oldImgId = Product::getImage($productId);
            $oldImgSrc = $conn->select("SELECT i.`src` FROM `image` as i WHERE i.`id` = $oldImgId");
            FileManagement::delete($oldImgSrc);
            $file2 = FileManagement::upload($file);
        }
            $name = $_POST['name'];
            $color = $_POST['color'];
            $price = $_POST['price'];


        $sql = "UPDATE `product` SET `name` = '$name' ,
                                              `color` = '$color' ,
                                              `price` = $price,
                                              `modified_date` = NOW()
                          WHERE `product`.`id` = $productId";
        $productId2 = $conn->update($sql);
        if($file2) {
                $sql2 = "UPDATE `image` SET `name` = '$fileName' ,
                                              `src` = '$file2' ,
                                              `product_id` = $productId2
                          WHERE `id` = $imageId";
                $imageId2 = $conn->update($sql2);

                if($imageId2){
                    header("Location: panel.php");
                }
            }
        if(!empty($productId2)){
            header("Location: panel.php");
        }else{
            var_dump($productId2);
        }

    }
