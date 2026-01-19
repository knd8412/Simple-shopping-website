<?php
   require_once("brand-controller.php");

    $brand = Brand::select();
    $brand = json_encode($brand);
    echo $brand;
?>
