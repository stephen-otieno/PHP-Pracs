<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form action="grading_system.php" method="post">
        <label for="unit1">SOEN302</label>
        <input type="number" required name="unit1"> <br> <br>

        <label for="unit2">SOEN305</label>
        <input type="number" required name="unit2"> <br> <br>

        <label for="unit3">SOEN308</label>
        <input type="number" required name="unit3"> <br> <br>

        <label for="unit4">SOEN330</label>
        <input type="number" required name="unit4"> <br> <br>

        <label for="unit5">SOEN380</label>
        <input type="number" required name="unit5"> <br> <br>

        <label for="unit6">SOEN398</label>
        <input type="number" required name="unit6"> <br> <br>

        <input type="submit" value="submit">
    </form>

</body>

</html>

<?php

$unit1 = $_POST['unit1'];
$unit2 = $_POST['unit2'];
$unit3 = $_POST['unit3'];
$unit4 = $_POST['unit4'];
$unit5 = $_POST['unit5'];
$unit6 = $_POST['unit6'];

$mean = round(($unit1 + $unit2 + $unit3 + $unit4 + $unit5 + $unit6) / 6, 2);
$grade= "A";
$date = date("l");

if ($mean > 100 || $mean < 0) {
    echo "Invalid marks! Please try again";
} elseif ($mean >= 70) {
    $grade = "A";
} elseif ($mean >= 60) {
    $grade = "B";
} elseif ($mean >= 50) {
    $grade = "C";
} elseif ($mean >= 40) {
    $grade = "D";
} else {
    $grade = "F";
}

echo" ----- RESULTS ----- <br>
Report generated on $date <br>";

echo" SOEN 302: $unit1 <br>
      SOEN 305: $unit2 <br>  
      SOEN 308: $unit3 <br>
      SOEN 330: $unit4 <br>
      SOEN 380: $unit5 <br>
      SOEN 398: $unit6 <br>
      Mean Marks: $mean <br>
      Mean Grade: $grade";

?>