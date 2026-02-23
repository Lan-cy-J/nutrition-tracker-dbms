<?php
include "db.php";
include "menu.php";
include "header.php";

$users = $conn->query("SELECT * FROM users");

if(isset($_POST['submit'])){
    $user_id = $_POST['user_id'];
    $date = $_POST['meal_date'];
    $type = $_POST['meal_type'];

    $sql = "INSERT INTO meal (user_id, meal_date, meal_type)
            VALUES ('$user_id','$date','$type')";

    if($conn->query($sql)){
        echo "Meal created successfully!";
    } else {
        echo "Error creating meal.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Meal</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="manifest" href="manifest.json">
</head>
<body>

<h2>Create Meal</h2>

<form method="POST">

User:
<select name="user_id">
<?php
while($row = $users->fetch_assoc()){
    echo "<option value='{$row['user_id']}'>{$row['name']}</option>";
}
?>
</select>

<br><br>

Date:
<input type="date" name="meal_date" required>

<br><br>

Meal Type:
<select name="meal_type">
    <option>Breakfast</option>
    <option>Lunch</option>
    <option>Dinner</option>
    <option>Snack</option>
</select>

<br><br>

<input type="submit" name="submit" value="Create Meal">

</form>

</body>
</html>