<?php
require_once("menu.php");

?>
<!doctype html>
<html>
<head>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/product.css">
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>shop</title>
    <style>
        .product-image-wrapper{
            position: relative;
            width: 40%;
        }
    </style>
</head>
<body>

<div class="products-wrapper row m-0">
</div>

<script src="assets/js/bootstrap.bundle.min.js"></script>
<script>
    getAllProducts();
    function getAllProducts(){
        var jqxhr = $.ajax({
            url: "getAllProducts.php",
            method: "POST",
            data:"id = all"
        });
        jqxhr.done(function (response) {
            var products = JSON.parse(response);
            for(var i = 0 ; i < products.length ; i++){
                var productWrapper = $("<div></div>",{
                    class : "product-wrapper col-3 p-3"
                });
                var product = $("<div></div>",{
                    class : "product"
                });
                var productImage = $("<div></div>",{
                    class : "product-image"
                });
                if(products[i]['src'] == null){
                    var src = 'assets/img/no-image.png';
                } else{
                    var src = products[i]['src'];
                }
                var image = $("<img />",{
                    src : src
                });
                image.appendTo(productImage);
                productImage.appendTo(product)
                var productName = $("<h5></h5>",{
                    text: products[i]['productName'],
                    class : "p-2 px-3 text-overflow"
                });
                var productPrice = $("<p></p>",{
                    text: products[i]['price'],
                    class : "p-2 px-3"
                });
                // var buyBtn = $("<button></button>",{
                //     "data-id" : products[i]['id'],
                //     class : "btn btn-success",
                //     text: "خرید"
                // });
                var buyBtn = $("<a></a>",{
                    href :"product-details.php?id="+products[i]['id'],
                    class : "btn btn-success",
                    text : "خرید"
                });
                product.append(productName);
                product.append(productPrice);
                product.append(buyBtn);
                productWrapper.append(product);
                $(".products-wrapper").append(productWrapper);
            }
        })
    };
</script>
</body>
</html>
