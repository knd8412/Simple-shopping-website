<?php require_once("menu.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>contant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }

        html {
            box-sizing: border-box;
        }

        *, *:before, *:after {
            box-sizing: inherit;
        }

        .column {
            float: left;
            width: 33.3%;
            margin-bottom: 16px;
            padding: 0 8px;
        }

        .card {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            margin: 8px;
        }

        .about-section {
            padding: 50px;
            text-align: center;
            background-color: #474e5d;
            color: white;
        }

        .container {
            padding: 0 16px;
        }

        .container::after, .row::after {
            content: "";
            clear: both;
            display: table;
        }

        .title {
            color: grey;
        }

        .button {
            border: none;
            outline: 0;
            display: inline-block;
            padding: 8px;
            color: white;
            background-color: #000;
            text-align: center;
            cursor: pointer;
            width: 100%;
        }

        .button:hover {
            background-color: #555;
        }

        @media screen and (max-width: 650px) {
            .column {
                width: 100%;
                display: block;
            }
        }
    </style>
</head>
<body>

<div class="about-section">
    <h1>درباره ی ما</h1>
    <p>سایت فروشگاهی کامی لند</p>
    <p>بهترین قیمت های لپتاپ</p>
</div>

<h2 style="text-align:center">تیم ما</h2>
<div class="row">
    <div class="column">
        <div class="card">
            <div class="container">
                <h2>فلان فلانی</h2>
                <p class="title">CEO & Founder</p>
                <p> یه سری چیزا</p>
                <p>jane@example.com</p>
                <p><button class="button">ارتباط با او</button></p>
            </div>
        </div>
    </div>

    <div class="column">
        <div class="card">
            <div class="container">
                <h2>فلان فلانی</h2>
                <p class="title">Art Director</p>
                <p>یه سری چیزا</p>
                <p>mike@example.com</p>
                <p><button class="button">ارتباط با او</button></p>
            </div>
        </div>
    </div>

    <div class="column">
        <div class="card">
            <div class="container">
                <h2>فلان فلانی</h2>
                <p class="title">Designer</p>
                <p>یه سری چیزا</p>
                <p>john@example.com</p>
                <p><button class="button">ارتباط با او</button></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
