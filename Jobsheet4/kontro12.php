<?php
$price = 120000;
$priceToPay = 0;

if($price > 100000){
    $discount = $price * 0.2;
    $priceToPay = $price - $discount;
}
echo "Total price: $priceToPay";
?>