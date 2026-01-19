<?php
        $_COOKIE['user'] = "";
        setcookie("user","",time()-60);
        unset($_COOKIE['user']);
        header("Location: account.php");
?>