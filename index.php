<?php
include "db.php";
include "menu.php";
include "header.php";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];

    $sql = "INSERT INTO users (name, age, gender, height, weight)
            VALUES ('$name','$age','$gender','$height','$weight')";

    if($conn->query($sql)){
        echo "User added successfully!";
    } else {
        echo "Error adding user.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nutrition System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="manifest" href="manifest.json">
</head>
<body>

<h2>User Registration</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Age: <input type="number" name="age" required><br><br>
    Gender: <input type="text" name="gender" required><br><br>
    Height: <input type="text" name="height" required><br><br>
    Weight: <input type="text" name="weight" required><br><br>

    <input type="submit" name="submit" value="Register">
</form>

</body>
</html>