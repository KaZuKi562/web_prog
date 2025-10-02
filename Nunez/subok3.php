<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method= "post" action="">
        <input type="number" name = "age" require>
        <input type="submit" value ="sumbit">

    </form>
</body>
</html>

<?php


if($_SERVER["REQUEST_METHOD"] == "POST"){
$age = intval($_POST['age']);

    if ($age >= 0 && $age <= 12) {
        echo "Child";
    }
    elseif($age >= 13 && $age <= 17){
        echo "Teenager";
    }
    elseif($age >= 18 && $age <= 59){
        echo "Adult";
    }
    elseif($age >= 60){
     echo "Senior Citizen";
    }
    else {
        echo "Please input your age!";
    }
}




?>