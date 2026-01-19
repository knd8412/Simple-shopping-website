<?php
    require_once ("product.php");
    require_once ("file-management.php");


    $result = false;
    if(isset($_POST['id']) && !empty($_POST['id'])){
        $id = $_POST['id'];
        $path = Product::getImage($id);

        if($path != null){
            FileManagement::delete($path);
        }
        $result = Product::remove($id);
    }
    echo $result;
?>
