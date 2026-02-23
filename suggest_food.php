<?php
include "db.php";
include "menu.php";
include "header.php";

/* 🔹 Get selected user */
$uid = $_GET['uid'] ?? 1;

/* 🔹 Load users for dropdown */
$users = $conn->query("SELECT user_id, name FROM users");

/* 🔹 Totals FOR THAT USER TODAY */
$result = $conn->query("
SELECT 
SUM(f.calories * mi.quantity/100) AS cal,
SUM(f.protein * mi.quantity/100) AS pro,
SUM(f.carbs * mi.quantity/100) AS carbs
FROM meal m
JOIN meal_item mi ON m.meal_id = mi.meal_id
JOIN food f ON mi.food_id = f.food_id
WHERE m.meal_date = CURDATE()
AND m.user_id = $uid
");

$data = $result->fetch_assoc();

$cal = round($data['cal'] ?? 0,1);
$pro = round($data['pro'] ?? 0,1);
$carbs = round($data['carbs'] ?? 0,1);

/* 🔹 Suggestion logic */
$message = "";
$query = "";

if($pro < 50){
    $message = "This user needs more protein today 💪";
    $query = "SELECT DISTINCT food_name FROM food ORDER BY protein DESC LIMIT 5";
}
elseif($cal > 2500){
    $message = "This user's calories are high today ⚠️";
    $query = "SELECT DISTINCT food_name FROM food ORDER BY calories ASC LIMIT 5";
}
elseif($carbs < 200){
    $message = "This user may need more energy foods 🔋";
    $query = "SELECT DISTINCT food_name FROM food ORDER BY carbs DESC LIMIT 5";
}
else{
    $message = "This user's diet looks balanced today 🌿";
}

$foods = $query ? $conn->query($query) : null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Food Suggestions</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="manifest" href="manifest.json">
</head>
<body>

<form method="GET" style="text-align:center;margin-top:20px;">
    <label>Select User:</label>
    <select name="uid">
        <?php while($u = $users->fetch_assoc()): ?>
            <option value="<?php echo $u['user_id']; ?>" 
                <?php if($u['user_id']==$uid) echo "selected"; ?>>
                <?php echo $u['name']; ?>
            </option>
        <?php endwhile; ?>
    </select>
    <input type="submit" value="Check">
</form>

<h2>Smart Suggestions</h2>

<div style="background:white;padding:30px;margin:40px auto;width:450px;border-radius:18px;box-shadow:0 12px 35px rgba(0,0,0,0.05);text-align:center;">

    <h3><?php echo $message; ?></h3>

    <?php if($foods): ?>
        <p style="margin-top:15px;color:#6b7a90;">You could try:</p>

        <div style="margin-top:10px;">
        <?php while($f = $foods->fetch_assoc()): ?>
            <span style="display:inline-block;background:#f1f5ff;color:#4b6cb7;padding:8px 14px;border-radius:20px;margin:5px;font-size:14px;">
                <?php echo $f['food_name']; ?>
            </span>
        <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>