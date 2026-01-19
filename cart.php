<?php
require_once("menu.php");
if(isset($_COOKIE["user"]) && !empty($_COOKIE)):
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <title>cart</title>
    <style>
        #cart-table {
            margin-top: 30px;
            border-collapse: collapse;
            border-spacing: 0;
            width: 100%;
            border: 1px solid #ddd;
        }
        #cart-table *{
            border: #ccc 1px solid;
        }
        #cart-table th, #cart-table td {
            text-align: left;
            padding: 16px;
            text-align: center;
        }

        #cart-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        #cart-table th {
            background-color: #4CAF50;
            color: white;
        }
    </style>
</head>
<body>
<h1 class="mt-4 text-center">سبد خرید</h1>
<table id="cart-table">
<tr>
    <th>ردیف</th>
    <th>نام محصول</th>
    <th>تعداد</th>
    <th>قیمت واحد</th>
    <th>قیمت نهایی</th>
    <th>عملیات</th>
</tr>
</table>
    <button id="submitOrder" class="btn btn-success m-5">ثبت خرید و ورود به درگاه</button>
</body>
<script>
var jqxhr = $.ajax({
    method: "post",
    url: "getAllOrder.php",
    data: "<?php echo "id=".$_COOKIE['user']; ?>"
});
jqxhr.done(function(response){
    var i;
    var data = JSON.parse(response);
    console.log(data);
    for(i=0;i<data.length;i++){
        $('#cart-table').append('<tr><td>'+(i+1)+'</td><td>'+data[i]["name"]+'</td><td>'+data[i]["orders"]+'</td><td>'+data[i]["price"]+'</td><td>'+(data[i]["orders"]*data[i]["price"])+'</td><td><button class="btn btn-danger delete-btn" data-id='+(i+1)+'>حذف</button> <button class="btn btn-warning edit-btn" data-id='+(i+1)+'>ویرایش</button></td></tr>');
    }

    $('td button').click(function(){
        var id = $(this).data("id");
        var work;
        var qty;
        switch ($(this).text()) {
            case "حذف" :
                work = "delete";
                break;
            case "ویرایش" :
                do {
                    qty = prompt("تعداد مورد نظر:");
                }while(qty>5);
                work = "edit&qty="+qty;
                break;
        }
        var jqxhr2 = $.ajax({
            method: "post",
            url: "order-editor.php",
            data: "id="+id+"&work="+work
        });
        jqxhr2.done(function(response2){
                window.location.reload();
        });
    });
    $('#submitOrder').click(function(){
        var price = 0; //sum of each product
        var total = 0; //total price
        for(i=0;i<data.length;i++){
            price = data[i]["price"] * data[i]["orders"];
            total += price;
        }
        var jqxhr3 = $.ajax({
            method: "post",
            url: "add-recipt.php",
            data: "price="+total
        });
        jqxhr3.done(function(response3){
            alert(response3);

        })
    })
});
</script>
</html>

<?php endif;
if(!isset($_COOKIE["user"]) || empty($_COOKIE)){
    echo "<a href='account.php'>برای مشاهده سبد خرید خود ابتدا وارد حساب کاربریتان شوید!</a>";
}
?>