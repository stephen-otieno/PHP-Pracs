<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="logical_operators.php" method="post">
        <label for="username">Username</label> <br>
        <input type="text" required name="username" placeholder="Enter username"> <br><br>

        <label for="age">Age</label> <br>
        <input type="number" required placeholder="Enter your age" name="user_age"> <br><br>

        <label for="nationality">Nationality</label> <br>
        <select name="citizen" id="citizen"><br>
            <option value="">Select Nationality</option>
            <option value="citizen">Citizen</option>
            <option value="non-citizen">Non-citizen</option>
        </select> <br><br>

        <input type="submit" value="submit"> 
    </form>
</body>
</html>

<?php
$name = $_POST['username'];
$age = $_POST['user_age'];
$nationality = $_POST['citizen'];

if($age >=18 && $nationality =='non-citizen') {
    echo"You must be a Kenyan citizen to vote";
}

elseif($age >=18 && $nationality=='citizen') {
    echo"You are eligible to vote";
}


elseif($age<=18 && $nationality =='citizen') {
    echo"You are too young to vote";
}

else{
    echo"Provide correct details please";
}
?>