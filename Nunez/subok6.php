<?php

$rate = 550;
$subunit = 3;
$subunit2 = 4;
$subunit3 = 5;


$totalunit = $subunit + $subunit2 + $subunit3;
$TotalTuition = $totalunit * $rate;

if ($TotalTuition >= 5000){
    $discount = 0.05;
}
else if ($TotalTuition >= 9999){
    $discount = 0.10;
}
else if ($TotalTuition >= 10000){
    $discount = 0.15;
}
else{
    $discount = 0;
}

$TotalDiscount = $TotalTuition * $discount;
$Discounted_Tuition = $TotalTuition - $TotalDiscount;

echo "<br>Total Unit: P$totalunit";
echo "<br>Total Tuition: P$TotalTuition";
echo "<br>Total Discount: P$TotalDiscount";
echo "<br>Final Tuition: P$Discounted_Tuition";

?>