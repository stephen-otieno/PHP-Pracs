
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="control_statement.php" method = "post">
    <label for="name">Name</label>
    <input type="text" required name="username"> <br><br>
    <label for="Age" >Age</label>
    <input type="number" name="age" required> <br><br>

    <input style="color: white; background-color: blue; border-radius: 10px; font-family:Segoe Script; font-size:large;" type="submit" value="Submit">
</form>
    
</body>
</html>
<?php

$username = $_POST['username'];
$age = $_POST['age'];

if($age>=18) {
    echo" Hello {$username}! You are eligible to vote";
}

elseif($age<=0) {
    echo"Invalid age! please try again";
}
else {
    echo "Hello {$username}! You are not eligible to vote";
}

?>