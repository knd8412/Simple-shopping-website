<?php
//if(!isset($_GET["id"]) || empty($_GET["id"])){
//    header("Location: shop.php");
//}
$product_id = $_GET["id"];
require_once("product.php");
$product = product::getProduct($product_id);
if($product["isdelete"]=="0"):
$image = product::getImage($product_id);
$brand = product::getBrandOf($product_id);
?>
<!doctype html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>shop</title>
    <link href="assets/css/bootstrap.min.css.map">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <style>
        #product-wrapper *{
            line-height: normal;
            text-align: center;
        }
        #Pbuy{
            margin-left: 740px;
        }
        #Pbuysection{
            display: inline;
        }
        #Pbuysection input[type="number"]{
            width: 50px;
            border:2px solid;
            height:37.2px;
        }
    </style>
</head>
<body>
<?php require_once("menu.php"); ?>
<div id="product-wrapper">
    <h1 id="Pname"></h1>
    <h2 id="Pprice"></h2>
    <h2 id="Pbrand"></h2>
    <h3 id="Pcolor"></h3>
    <h3 id="Pweight"></h3>
    <h4 id="Pstock"></h4>
    <button id="Pbuy" class=" btn btn-success">خرید</button>
    <section id="PbuyS" style="display: none;">
        <button id="Pcancel" class="btn btn-danger m-2">لغو</button>
        <form id="Pbuysection" method="post" action="add-order.php">
            <input type="submit" value="اضافه کردن به سبد خرید" id="Porder" class="btn btn-info m-2">
            <input type="number" max="5" min="1" class="rounded border-success" name="qty" required>
            <input type="hidden" name="id" id="Pid">
        </form>
    </section>
</div>
</body>
</html>


<script>
    var product = <?php echo json_encode($product);?>;
    var brand = <?php echo json_encode($brand);?>;
    var image = <?php echo json_encode($image);?>;
$('#Pname').text("نام محصول: "+product["productName"]);
if(image!=null){
    $('#product-wrapper').prepend('<img id="Pimage" class="mx-auto d-block" width="600px">')
    $('#Pimage').attr("src",image);
    $('#Pimage').attr("alt",product["name"]);
}
$('#Pbrand').text("برند: "+brand["name"]);
$('#Pcolor').text("رنگ: "+product["color"]);
$('#Pweight').text("وزن: "+product["weight"]);
if (product["qty"]<5){
    $('#Pstock').text("تعداد باقی مانده: "+product["qty"]);

}
    $('#Pbuy').click(function(){
        $('#PbuyS').css("display","block");
        $(this).hide();
    });
    $('#Pcancel').click(function(){
        $('#PbuyS').css("display","none");
        $('#Pbuy').show();
    });
    $('#Pid').val(product["id"]);
</script>
<?php
//if there is no product the bellow code will be run
endif;
if($product["isdelete"]=="1" || !isset($product) ||empty($product)){
    echo "<title>shop</title>";//for the menu
    $notFound = "محصول مورد نظر یافت نشد.";
    echo"<h1 style='text-align:center;color:gray;'>$notFound</h1>" ;
}
    ?>