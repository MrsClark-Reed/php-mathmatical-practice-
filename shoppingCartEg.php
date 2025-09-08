<?php
// price 
$apple_price =2.5; 
$bananna_price = 1.5; 
$orange_price = 0.7;
$kiwi_price = 1.6;
$mango_price = 2.1;
$pinapple_price = 5;

// quantity 
$apple_quantity =5; 
$bananna_quantity = 7; 
$orange_quantity = 15;
$kiwi_quantity = 16;
$mango_quantity = 5;
$pinapple_quantity =10;

//indervidual item cost 

$apple_total = $apple_price * $apple_quantity;
$bananna_total = $bananna_price * $bananna_quantity;
$orange_total = $orange_price * $orange_quantity;
$kiwi_total = $kiwi_price * $kiwi_quantity;
$mango_total = $mango_price * $mango_quantity;
$pinapple_total = $pinapple_price * $pinapple_quantity;

$grand_total = $apple_total + $bananna_total + $orange_total + $kiwi_total + $mango_total + $pinapple_total;


// apply a discount if value is over 20 

if ($grand_total > 30){
    $discount = 0.1; // 10% discount 
    $grand_total = $grand_total- ($grand_total*$discount); // total price minus any discount 
    echo "Discount Applied";
    echo "<br>";
}
if ($grand_total >80){
    $extraDiscount = 0.15;
    $grand_total = $grand_total - ($grand_total*$extraDiscount);
    echo " Enhanced discount";
    echo"<br>";
}
// final printed total 
echo "Your total price is :£". $grand_total;
echo "<br>";
echo " Your rounded total is: " . (round($grand_total));
echo "<br>";
echo " Your order number is: "  . (rand(0, 100));