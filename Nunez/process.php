<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link rel="stylesheet" href="css/bootstrap.css">
  </head>
  <body>
    <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4"> <!-- Small width -->
        <div class="card shadow-sm rounded-4">
          <div class="card-header bg-primary text-white text-center">
            <h5>The sum of two number is</h5>
          </div>
          <div class="card-body">
            <form action="subok5.php">

              <div class="mb-3">
                <?php
                
                $x=$_GET['num1'];
                $y=$_GET['num2'];

                $sum = $x + $y;
                echo "<br>$sum";
                echo "<br>";

                ?>
                
                <button type="submit" class="btn btn-success w-100">Back</button>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  </body>
</html>