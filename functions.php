<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="functions.php" method="post">

<label for="quantity">Value1</label> <br>
<input type="number" name="value1" required><br><br>

<label for="quantity">Value2</label> <br>
<input type="number" name="value2" required><br><br>

<input type="submit" value="Result">


</form>
    
</body>
</html>

<?php

// Absolute function using the abs() method
$val1= abs($_POST['value1']);
$val2= abs($_POST['value2']);

// max()  function
$result = max($val1, $val2);

 

echo "{$result} is the maximum number";


?>