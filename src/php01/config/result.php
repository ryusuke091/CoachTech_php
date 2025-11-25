<?php
$name = htmlspecialchars($_POST["name"], ENT_QUOTES);
$wish = htmlspecialchars($_POST["wish"], ENT_QUOTES);
$number = htmlspecialchars($_POST["number"], ENT_QUOTES);
echo "お客様名：" . $name . "<br>";
echo "購入商品：" . $wish . "<br>";
echo "　注文数：" . $number;