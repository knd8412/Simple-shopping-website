<?php
    require_once ("product.php");

    $newProduct = "test";

    if(isset($_POST['id']) && !empty($_POST['id'])){
        $id = $_POST['id'];
        $product = Product::getProduct($id);
        $brand = Product::getBrandOf($product["brand"]);
        if(isset($brand['name'])){
            $brandName = $brand['name'];
        }else{
            $brandName = null;
        }
        $temp = array("brand" => $brandName);
        $newProduct = array_merge($product,$temp);
    }
echo json_encode($newProduct);
