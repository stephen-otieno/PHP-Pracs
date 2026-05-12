<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="area.php" method="post">
    <label for="radius">Radius</label>
    <input type="number" name="radius" required placeholder="Enter radius"><br><br>

    <input type="submit" value="submit">
</form>
    
</body>
</html>

<?php

$radius = $_POST['radius'];
// Rounding off the results to 2 decimal places after calculations.
$area = round(pi() * pow($radius,2), 2);
$circumference = round(2*PI()*$radius, 2);
$volume = 4/3*PI()* pow($radius,3);
$volume = round($volume,2);


echo "The area of the circle is {$area} <br>";
echo "The Circumference of the cirlce is {$circumference} cm <br>";
echo "The volume of the circle is {$volume} ";
?>