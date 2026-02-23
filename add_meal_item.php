<?php
include "db.php";
include "menu.php";
include "header.php";

$meals = $conn->query("SELECT * FROM meal");
$foods = $conn->query("SELECT * FROM food");

if(isset($_POST['submit'])){
    $meal_id = $_POST['meal_id'];
    $food_id = $_POST['food_id'];
    $qty = $_POST['quantity'];

    $sql = "INSERT INTO meal_item (meal_id, food_id, quantity)
            VALUES ('$meal_id','$food_id','$qty')";

    if($conn->query($sql)){
        echo "Food added to meal!";
    } else {
        echo "Error adding item.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Food to Meal</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="manifest" href="manifest.json">
</head>
<body>

<h2>Add Food to Meal</h2>

<form method="POST">

Meal:
<select name="meal_id">
<?php
while($m = $meals->fetch_assoc()){
    echo "<option value='{$m['meal_id']}'>Meal {$m['meal_id']} ({$m['meal_type']})</option>";
}
?>
</select>

<br><br>

Food:
<select name="food_id">
<?php
while($f = $foods->fetch_assoc()){
    echo "<option value='{$f['food_id']}'>{$f['food_name']}</option>";
}
?>
</select>

<br><br>

Quantity (grams):
<input type="number" name="quantity" required>

<br><br>

<input type="submit" name="submit" value="Add Item">

</form>

</body>
</html>