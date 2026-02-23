<?php
include "db.php";
include "menu.php";
include "header.php";

/* 🔹 Get users for dropdown */
$users = $conn->query("SELECT user_id, name FROM users");

/* 🔹 Selected user */
$uid = $_GET['uid'] ?? 1;

/* 🔹 Calculate TODAY totals for selected user */
$result2 = $conn->query("
SELECT 
SUM(f.calories * mi.quantity/100) AS cal,
SUM(f.protein * mi.quantity/100) AS pro
FROM meal m
JOIN meal_item mi ON m.meal_id = mi.meal_id
JOIN food f ON mi.food_id = f.food_id
WHERE m.user_id = $uid
AND m.meal_date = CURDATE()
");

$data = $result2->fetch_assoc();

$totalCalories = round($data['cal'] ?? 0,1);
$totalProtein  = round($data['pro'] ?? 0,1);

/* 🔹 Suggestion logic */
$suggestionMsg = "";
$suggestionQuery = "";

if($totalProtein < 50){
    $suggestionMsg = "You may need more protein today 💪";
    $suggestionQuery = "SELECT DISTINCT food_name FROM food ORDER BY protein DESC LIMIT 4";
}
elseif($totalCalories > 2500){
    $suggestionMsg = "Calories are high today ⚠️ Try lighter foods";
    $suggestionQuery = "SELECT DISTINCT food_name FROM food ORDER BY calories ASC LIMIT 4";
}
else{
    $suggestionMsg = "Your intake looks balanced today 🌿";
}

$suggestFoods = $suggestionQuery ? $conn->query($suggestionQuery) : null;

/* 🔹 Calorie status logic */
$status = "";
$color = "";

if($totalCalories < 1800){
    $status = "Low intake ⚠️";
    $color = "#e67e22";
}
elseif($totalCalories <= 2500){
    $status = "Healthy range ✅";
    $color = "#27ae60";
}
else{
    $status = "High intake 🔥";
    $color = "#c0392b";
}

/* 🔹 Table query (TODAY + selected user) */
$query = "
SELECT 
    m.meal_date,
    m.meal_type,
    u.name,
    SUM(f.calories * mi.quantity/100) AS total_calories,
    SUM(f.protein * mi.quantity/100) AS total_protein,
    SUM(f.carbs * mi.quantity/100) AS total_carbs,
    SUM(f.fat * mi.quantity/100) AS total_fat
FROM meal m
JOIN users u ON m.user_id = u.user_id
JOIN meal_item mi ON m.meal_id = mi.meal_id
JOIN food f ON mi.food_id = f.food_id
WHERE m.user_id = $uid
AND m.meal_date = CURDATE()
GROUP BY m.meal_id
ORDER BY m.meal_date DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nutrition Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Nutrition Dashboard</h2>

<!-- 🔹 User Selector -->
<form method="GET" style="text-align:center;margin:20px;">
    <label>Select User:</label>
    <select name="uid">
        <?php while($u = $users->fetch_assoc()): ?>
            <option value="<?php echo $u['user_id']; ?>" 
            <?php if($uid==$u['user_id']) echo "selected"; ?>>
                <?php echo $u['name']; ?>
            </option>
        <?php endwhile; ?>
    </select>
    <input type="submit" value="View">
</form>

<!-- 🔹 Cards -->
<div style="display:flex;gap:20px;justify-content:center;margin-top:30px;">

<div style="background:white;padding:20px;border-radius:12px;width:230px;box-shadow:0 6px 20px rgba(0,0,0,.05);text-align:center;">
    <h3>Total Calories</h3>
    <h1 style="color:#4b6cb7;"><?php echo $totalCalories; ?></h1>
    <p style="margin-top:5px;color:<?php echo $color; ?>;font-weight:600;">
        <?php echo $status; ?>
    </p>
</div>

<div style="background:white;padding:20px;border-radius:12px;width:230px;box-shadow:0 6px 20px rgba(0,0,0,.05);text-align:center;">
    <h3>Total Protein</h3>
    <h1 style="color:#27ae60;"><?php echo $totalProtein; ?> g</h1>
</div>

</div>

<!-- 🔹 Suggestion box -->
<div style="background:white;padding:20px;margin:25px auto;width:420px;border-radius:14px;box-shadow:0 10px 25px rgba(0,0,0,0.05);text-align:center;">
    <h3><?php echo $suggestionMsg; ?></h3>

    <?php if($suggestFoods): ?>
        <div style="margin-top:10px;">
        <?php while($f = $suggestFoods->fetch_assoc()): ?>
            <span style="display:inline-block;background:#eef2ff;color:#4b6cb7;padding:8px 14px;border-radius:20px;margin:5px;font-size:14px;">
                <?php echo $f['food_name']; ?>
            </span>
        <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<!-- 🔹 Table -->
<table border="1" cellpadding="10">
<tr>
    <th>User</th>
    <th>Date</th>
    <th>Meal</th>
    <th>Calories</th>
    <th>Protein</th>
    <th>Carbs</th>
    <th>Fat</th>
</tr>

<?php
while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['meal_date']}</td>
        <td>{$row['meal_type']}</td>
        <td>".round($row['total_calories'],1)."</td>
        <td>".round($row['total_protein'],1)."</td>
        <td>".round($row['total_carbs'],1)."</td>
        <td>".round($row['total_fat'],1)."</td>
    </tr>";
}
?>

</table>

</body>
</html>