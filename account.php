<?php
if (isset($_COOKIE["user"]) && !empty($_COOKIE["user"])){
    header("Location: panel.php");
}


?>
<!doctype html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>account</title>
    <link href="assets/style/account.css" rel="stylesheet" type="text/css">
</head>
<?php require_once "menu.php";?>
<div class="wrapper fadeInDown">
    <div id="formContent">
        <!-- Tabs Titles -->
        <h2 class="active" id="login-tab">ورود</h2>
        <h2 class="inactive underlineHover" id="register-tab">ثبت نام</h2>

        <!-- Login Form -->
        <div id="login-div">
        <form id="login-form" action="#">
            <input type="text" id="usernamel" class="fadeIn second" name="username" placeholder="نام کاربری" required>
            <input type="password" id="passwordl" class="fadeIn third" name="password" placeholder="رمز عبور" required>
            <input type="submit" class="fadeIn fourth" value="ورود به حساب کاربری">
        </form>

        <!-- Remind Passowrd -->
        <div id="formFooter">
            <a class="underlineHover" href="#">فراموشی رمز عبور</a>
        </div>
        </div>
        <div id="register-div">
        <form id="register-form" action="#">
            <input type="text" id="usernamer" class="fadeIn first" name="username" placeholder="نام کاربری" required>
            <input type="password" id="passwordr" minlength="3" class="fadeIn second" name="password" placeholder="رمز عبور" required>
            <input type="password" id="passwordrr" minlength="3" class="fadeIn third" name="passwordr" placeholder="تکرار رمز عبور" required>
            <input type="submit" class="fadeIn fourth" value="ثبت نام">
        </form>
        </div>
        <h4 id="alert"></h4>
    </div>
    <script src="assets/js/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function(){
            $('#register-div').hide();
            $('#register-tab').click(function(){
                $('#login-div').slideUp();
                $('#register-div').slideDown();
                $('#login-tab').removeClass('active');
                $('#login-tab').addClass('inactive');
                $('#register-tab').addClass('active');
                $('#register-tab').removeClass('inactive');
                $('#alert').text("");

            });
            $('#login-tab').click(function(){
                $('#register-div').slideUp();
                $('#login-div').slideDown();
                $('#login-tab').removeClass('inactive');
                $('#login-tab').addClass('active');
                $('#register-tab').addClass('inactive');
                $('#register-tab').removeClass('active');
                $('#alert').text("");

            });
            $("#login-form").on("submit",function(e){
                e.preventDefault();

                var formData = $("#login-form").serialize();
                var jqxhr = $.ajax({
                    url : "login.php" ,
                    method : "post" ,
                    data : formData
                });
                jqxhr.done(function(response){
                    console.log(response);
                    if(response == true){
                        window.location.href = "panel.php";
                    }else if(response == false){
                        $('#alert').text("کاربری با این نام کاربری و رمز عبور یافت نشد!");
                    }else{
                        $('#alert').text("خطا!");
                    }
                });
            });
            $("#register-form").on("submit",function(e){
                e.preventDefault();
                var pass1 = $("#passwordr").val();
                var pass2 = $("#passwordrr").val();
                if(pass1===pass2){
                var formData = $("#register-form").serialize();
                var jqxhr = $.ajax({
                    url : "register.php" ,
                    method : "post" ,
                    data : formData
                });
                jqxhr.done(function(response){
                    console.log(response);
                    if(response == "1"){
                        window.location.href = "panel.php";
                    }else if(response == "2"){
                        $('#alert').text("نام کاربری و یا رمز عبور شما قابل قبول نیست!");
                    }else if(response == "3"){
                        $('#alert').text("این نام کاربری قبلا استفاده شده است.لطفا دوباره امتحان کنید!");
                    }else{
                        $('#alert').text("خطا!");
                    }
                });
                }else{
                    alert("لطفا از یکسان بودن رمز عبور مطمئن باشید!")
                }
            });

        })

    </script>
</div>
</html>