<?php
$user = $_COOKIE['user'];
if(!isset($user) || empty($user)){
    header("Location: account.php");
}
require_once("db.php");
    $conn = db::connect();
    $conn->exe("USE `shop`");
    $role = $conn->select("SELECT u.`role` FROM `user` as u where u.`username` = '$user'");
    if($role[0]["role"]!="admin"){
        header("Location: profile.php");
    }
    date_default_timezone_set("Asia/Tehran");
?>
<html>
<head>
    <title>account</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/product.css">
    <style>
        [data-target="#add-brand"]{
            margin: 22px;
        }
        input,select{
            margin-top: 20px;
        }
        header{
         padding: 12px;
         text-align: center;
        }
        .input-file-container {
            position: relative;
            width: 225px;
        }
        .js .input-file-trigger {
            display: block;
            padding: 14px 45px;
            background: #39D2B4;
            color: #fff;
            font-size: 1em;
            transition: all .4s;
            cursor: pointer;
        }
        .js .input-file {
            position: absolute;
            top: 0; left: 0;
            width: 225px;
            opacity: 0;
            padding: 14px 0;
            cursor: pointer;
            display: none;
        }
        .js .input-file:hover + .input-file-trigger,
        .js .input-file:focus + .input-file-trigger,
        .js .input-file-trigger:hover,
        .js .input-file-trigger:focus {
            background: #34495E;
            color: #39D2B4;
        }

        .file-return {
            margin: 0;
        }
        .file-return:not(:empty) {
            margin: 1em 0;
        }
        .js .file-return {
            font-style: italic;
            font-size: .9em;
            font-weight: bold;
        }
        .js .file-return:not(:empty):before {
            content: "Selected file: ";
            font-style: normal;
            font-weight: normal;
        }

        .editImage{
            width: 100%;
        }
        .product-image-wrapper{
            position: relative;
            width: 40%;
        }
        .delete-image{
            cursor: pointer;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            border:solid 2px white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            transition: 0.6s;
            background-color: #000;
        }
        .delete-image:hover{
            width: 60px;
            height: 60px;
            line-height: 50px;
        }
        .delete-image span{
            font-size:30px;
            color:white;
        }
        .accordion {
            background-color: #eee;
            color: #444;
            cursor: pointer;
            padding: 18px;
            width: 100%;
            border: none;
            text-align: left;
            outline: none;
            font-size: 15px;
            transition: 0.4s;
        }

        .activeAccordion, .accordion:hover {
            display: block !important;
            background-color: #ccc;
        }

        #brand-table {
            border-collapse: collapse;
            border-spacing: 0;
            width: 100%;
            border: 1px solid #ddd;
        }
        #brand-table *{
            border: #ccc 1px solid;
        }
        #brand-table th, #brand-table td {
            text-align: left;
            padding: 16px;
            text-align: center;
        }

        #brand-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        #brand-table th {
            background-color: #4CAF50;
            color: white;
        }
        /* Create two equal columns that floats next to each other */
        .columnuser {
            border: #000 1px solid;
            float: left;
            width: 50%;
            padding: 10px;
            height: 150px;
        }
        /* Clear floats after the columns */
        .rowuser:after {
            content: "";
            /*display: table;*/
            clear: both;
        }

        edit-user{
            width: auto;
        }

        /* The Modal (background) */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgb(0,0,0); /* Fallback color */
            background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
            padding-top: 60px;
        }

        /* Modal Content/Box */
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto 15% auto; /* 5% from the top, 15% from the bottom and centered */
            border: 1px solid #888;
            width: 80%; /* Could be more or less, depending on screen size */
        }

        /* The Close Button (x) */
        .close {
            position: absolute;
            right: 25px;
            top: 0;
            color: #000;
            font-size: 35px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: red;
            cursor: pointer;
        }

        /* Add Zoom Animation */
        .animate {
            -webkit-animation: animatezoom 0.6s;
            animation: animatezoom 0.6s
        }

        @-webkit-keyframes animatezoom {
            from {-webkit-transform: scale(0)}
            to {-webkit-transform: scale(1)}
        }

        @keyframes animatezoom {
            from {transform: scale(0)}
            to {transform: scale(1)}
        }

        /* Change styles for span and cancel button on extra small screens */
        @media screen and (max-width: 300px) {
            span.psw {
                display: block;
                float: none;
            }
            .cancelbtn {
                width: 100%;
            }
        }
    </style>
</head>
<?php require_once("menu.php");?>
<body>
<header>
<h2>پنل ادمین</h2>
<b><a href="logout.php">خروج از حساب کاربری</a></b>
</header>
<!--product editor-->
    <hr>
<button class="accordion" data-section="product-section">محصولات</button>
<section id="product-section">
   <div class="row m-0">
       <div class="col-12 p-4">
           <div class="mt-2">
               <button class="btn btn-success" data-toggle="collapse" data-target="#add-product">ایجاد محصول</button>
           </div>
       </div>
   </div>
    <div class="collapse" id="add-product">
    <form action="addProduct.php" class="form px-4" method="post" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="نام محصول" class="form-control">
        <input type="text" name="color" placeholder="رنگ" class="form-control">
        <input type="number" name="price" placeholder="قیمت" class="form-control">
        <select name="brand" id="brand-wrapper" class="form-control">

        </select>
        <br>
        <input class="input-file" id="my-file" name="pic" type="file">

        <input type="submit" class="btn btn-info" value="ایجاد">
    </form>

    </div>

   <hr>

   <div class="products-wrapper row m-0">
   </div>

   <hr>

   <form action="editProduct.php" id="editProduct" class="form px-4 edit" method="post" enctype="multipart/form-data">
       <input type="hidden" name="id">
       <input type="hidden" name="imageId">
       <input type="text" name="name" placeholder="نام محصول" class="form-control">
       <input type="text" name="color" placeholder="رنگ" class="form-control">
       <input type="number" name="price" placeholder="قیمت" class="form-control">
       <select name="brand" id="brand-wrapper2" class="form-control">

       </select>
       <br>
       <input name="pic" type="file">

       <input type="submit" class="btn btn-info" value="اعمال تغییرات">
       <input type="button" value="انصراف" id="cancel-editProduct" class="btn btn-danger">
   </form>
</section>
<hr>

<!--brand editor-->
<button class="accordion" data-section="brand-section">برند</button>
<section id="brand-section">
    <button class="btn btn-success" data-toggle="collapse" data-target="#add-brand">ایجاد برند</button>
    <div class="collapse" id="add-brand">
        <form action="addBrand.php" class="form px-4" method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="نام برند" class="form-control">
            <input type="submit" class="btn btn-info" value="ایجاد">
        </form>
    </div>
<table id="brand-table">
<tr>
    <th>ردیف</th>
    <th>برند</th>
    <th>عملیات</th>
</tr>
</table>
</section>

</section>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/product.js"></script>
    <script>
        // set edit and delete and cancel brand button
        $(document).ready(function(){
            $(".delete-brand").click(function(){
                if(confirm("آیا از حذف این برند اطمنان دارید؟")){
                    var id = $(this).data("id");
                    var jqxhr = $.ajax({
                        url: "brandEditor.php",
                        method: "POST",
                        data: "work=delete&id=" + id
                    });
                    jqxhr.done(function () {
                        window.location.reload()
                    });
                }});
            $(".edit-brand").click(function(){
                var name = prompt("نام برند خود را مشخص کنید.");
                if(confirm("آیا از تغییر این برند اطمنان دارید؟")) {
                    var id = $(this).data("id");
                    var jqxhr = $.ajax({
                        url: "brandEditor.php",
                        method: "POST",
                        data: "work=edit&id=" + id + "&name=" + name
                    });
                    jqxhr.done(function () {
                        window.location.reload()
                    })
                }});
            $("#cancel-editProduct").click(function(){
                $("#editProduct").slideUp();
            });


        });

// load all brand for brand sections
var jqxhrbrand = $.ajax({
    url: "brand.php",
    method: 'POST'
});
jqxhrbrand.done(function(response){
    if(response != -1){
        var data = JSON.parse(response);
        for(var i = 0 ; i < data.length ; i++){
            var newElement = "<tr><td>"+(i+1)+"</td><td>"+data[i]['name']+"</td><td><button class='delete-brand btn btn-danger' data-id="+data[i]['id']+">حذف</button> <button class='edit-brand btn btn-info' data-id="+data[i]['id']+">ویرایش</button></td></tr>";
            $("#brand-table").append(newElement);
        }
    }
});
        // open and close the sections
        $(".accordion").click(function(){
                $(this).toggleClass("activeAccordion");

                var panel = $(this).data("section");
                $('#'+panel).slideToggle();
            });

        // hide the product editor form & hide brand editor & all sections
        $("#add-brand").slideUp();
        $(".edit").slideUp();
        $("section").hide();

        //product loader - load brand of product
        brandWrapper = $("#brand-wrapper");
        getAllProducts();

        $("input[type='submit']").on("click",function(){
            brandWrapper.change();
        });
        var jqxhr = $.ajax({
            url: "brand.php",
            method: 'POST'
        });
        jqxhr.done(function(response){
            if(response != -1){
                var data = JSON.parse(response);

                for(var i = 0 ; i < data.length ; i++){
                    var newElement = $("<option></option>",{
                        "data-id" : data[i]['id'],
                        value: data[i]['id'],
                        text: data[i]['name']
                    });
                    if(i == 0){
                        newElement.attr("selected","selected");
                    }
                    brandWrapper.append(newElement);
                }
            }
        });

        function getAllProducts(){
            var jqxhr = $.ajax({
                url: "getAllProducts.php",
                method: "POST"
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

                    var deleteBtn = $("<button></button>",{
                        "data-id" : products[i]['id'],
                        "data-action" : "delete",
                        class : "btn btn-danger remove-product",
                        "onclick" : `removeProduct('${products[i]["id"]}')`,
                        text: "حذف"
                    });
                    var editBtn = $("<button></button>",{
                        "data-id" : products[i]['id'],
                        "onclick" : `searchProduct('${products[i]["id"]}')`,
                        class : "btn btn-warning edit-product",
                        text: "ویرایش"
                    });
                    product.append(productName);
                    product.append(productPrice);
                    product.append(deleteBtn);
                    product.append(editBtn);
                    productWrapper.append(product);
                    $(".products-wrapper").append(productWrapper);
                }
            })
        };

    </script>

</body>
</html>
