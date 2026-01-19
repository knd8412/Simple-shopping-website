<!doctype html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="assets/style/menu.css">
</head>
<body>
<div class="topnav" id="myTopnav">
    <header>
    <a id="home" href="http://localhost/final-project/index.php">خانه</a>
    <a id="shop" href="http://localhost/final-project/shop.php">فروشگاه</a>
    <a id="account" href="http://localhost/final-project/account.php">حساب کاربری</a>
    <a id="cart" href="http://localhost/final-project/cart.php">سبد خرید</a>
    <a id="contant" href="http://localhost/final-project/contant.php">ارتباط با ما</a>
    </header>
    <nav>
        <a href="panel.php"><?php if(isset($_COOKIE["user"]) && !empty($_COOKIE["user"])){echo $_COOKIE["user"]." خوش آمدید!";} ?></a>
    </nav>
    <script src="assets/js/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function () {
            //active the menu button
            var page = $("title").text();
            $("a[id="+page+"]").addClass("active");
        });
    </script>
</div>
</body>
</html>