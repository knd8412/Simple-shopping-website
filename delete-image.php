<?php
require_once ("file-management.php");

    $result = FileManagement::delete($_POST['src']);

    echo $result;