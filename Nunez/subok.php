<?php 
$item = "Ballpen";
$quantity = 10;
$price = 20;
$DiscountRate = 0.10;
$AmountPaid = 300;

$TotalBeforeDiscount = $quantity * $price;
$discount = $TotalBeforeDiscount * $DiscountRate;
$TotalAfterDiscount = $TotalBeforeDiscount - $discount;
$change = $AmountPaid - $TotalAfterDiscount;

echo "Purchace Summary <br>";
echo "-------------------<br><br>";
echo "Item: $item <br>";
echo "Quantity: $quantity <br>";
echo "Price per item: ₱$price <br>";
echo "Total Before Discount: ₱$TotalBeforeDiscount <br>";
echo "Discount(10%): ₱$discount <br>";
echo "Total After Discount: ₱$TotalAfterDiscount <br>";
echo "Amount Paid: ₱$AmountPaid <br>";
echo "Change: ₱$change  <br>";

?>