<?php
    require_once("product.php");

    $products = Product::getAllProducts();
    echo json_encode($products);
?>
