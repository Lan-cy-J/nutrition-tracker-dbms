<?php
include "db.php";
include "menu.php";
include "header.php";

if(isset($_POST['submit'])){
    $name = $_POST['food_name'];
    $cal = $_POST['calories'];
    $protein = $_POST['protein'];
    $carbs = $_POST['carbs'];
    $fat = $_POST['fat'];
    $cat = $_POST['category'];

    $sql = "INSERT INTO food (food_name, calories, protein, carbs, fat, category)
            VALUES ('$name','$cal','$protein','$carbs','$fat','$cat')";

    if($conn->query($sql)){
        echo "Food added successfully!";
    } else {
        echo "Error adding food.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Food</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="manifest" href="manifest.json">
</head>
<body>

<h2>Add Food Item</h2>

<form method="POST">
    Food Name: <input type="text" name="food_name" required><br><br>
    Calories: <input type="text" name="calories" required><br><br>
    Protein: <input type="text" name="protein" required><br><br>
    Carbs: <input type="text" name="carbs" required><br><br>
    Fat: <input type="text" name="fat" required><br><br>
    Category: <input type="text" name="category" required><br><br>

    <input type="submit" name="submit" value="Add Food">
</form>

</body>
</html>