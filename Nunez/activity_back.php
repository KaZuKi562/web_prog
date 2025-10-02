
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submitted Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $age = $_POST['age'];
    $grade = $_POST['grade'];
    $course = $_POST['course'];
    $gender = $_POST['gender'];

    $discount_age = 0;
    $discount_grade = 0;

    if($age >= 26 && $age <= 30) {
        $discount_age = 0.05;
    }
    else {
        $discount_age = 0;
    }
    if($grade >= 95) {
        $discount_grade = 0.20;
    }
    else{
        $discount_grade = 0;
    }

    if($course == "ACT") {
        $tuition_fee = 15000;
    } elseif ($course == "HM") {
        $tuition_fee = 20000;
    } elseif ($course == "BSOA") {
        $tuition_fee = 18000;
    } else {
        $tuition_fee = 0;
    }

    $age_discount = $discount_age * $tuition_fee;
    $grade_discount = $discount_grade * $tuition_fee;

    $total_discount = ($discount_age + $discount_grade) * $tuition_fee;
    $final_fee = $tuition_fee - $total_discount;
}
else {
    echo "<div class='alert alert-danger'>No Data Submitted!</div>";
    exit;
}



?>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-3">Submitted Information</h3>
        <div class="mt-4">
            <p><b>Full Name: </b><?=$fullname?></p>
            <p><b>Age: </b><?=$age?></p>
            <p><b>Average Grade: </b><?=$grade?></p>
            <p><b>Course: </b><?=$course?></p>
            <p><b>Gender: </b><?=$gender?></p>
        </div>
           
        <div class="mt-4">
        <?php

            if ($discount_grade > 0 && $discount_age > 0) {
                echo "<b>Tuition Fee:</b> ₱", number_format($tuition_fee, 2);
                echo "<br><b>Grade Discount:</b> ₱", number_format($grade_discount, 2);
                echo "<br><b>Age Discount:</b> ₱", number_format($age_discount, 2);
                echo "<br><b>Total Discount:</b> ₱", number_format($total_discount, 2); 
                echo "<br><b>Final Tuition Fee:</b> ₱", number_format($final_fee, 2);
            }
            else if($discount_age > 0 && $discount_grade == 0) {
                echo "<b>Tuition Fee:</b> ₱", number_format($tuition_fee, 2);
                echo "<br><b>Age Discount:</b> ₱", number_format($age_discount, 2);
                echo "<br><b>Total Discount:</b> ₱", number_format($total_discount, 2); 
                echo "<br><b>Final Tuition Fee:</b> ₱", number_format($final_fee, 2);

            }

            else if($discount_age == 0 && $discount_grade > 0) {
                echo "<b>Tuition Fee:</b> ₱", number_format($tuition_fee, 2);
                echo "<br><b>Grade Discount:</b> ₱", number_format($grade_discount, 2);
                echo "<br><b>Total Discount:</b> ₱", number_format($total_discount, 2); 
                echo "<br><b>Final Tuition Fee:</b> ₱", number_format($final_fee, 2);
            }
            else{
                echo "<b>Tuition Fee:</b> ₱", number_format($tuition_fee, 2);
                echo "<br><b>No Discount Applied</b>";
                echo "<br><b>Final Tuition Fee:</b> ₱", number_format($final_fee, 2);
            }

        ?>
            
        
        </div>
            
            <a href="activity_front.php" class="btn btn-primary">Go Back</a>  
        </div>
    </div>

</body>
</html>
