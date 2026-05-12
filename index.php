<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="index.php" method="post">

<label for="quantity">Quantity</label> <br>
<input type="number" name="quantity" required> <br><br>

<input type="submit" value="total">

</form>
    
</body>
</html>

<?php

$price = 200;
$quantity = $_POST['quantity'];
$total = $quantity * $price;

echo"You have ordered {$quantity} pizza(s) and your total bill is Ksh. {$total}";

?>