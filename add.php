<?php
require 'connect.php';

$catStmt = $pdo->query("SELECT * FROM exam_players");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $player_name = $_POST['player_name']; 
    $age = $_POST['age'];
    $city_id = $_POST['city_id'];
                                 
    $sql = "INSERT INTO exam_players (player_name, age, city_id) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$player_name, $age, $city_id]);

    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Add </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add</h2>

    <form method="post">
        <label>Player name:</label>
        <input type="text" name="player_name" placeholder="type players name" required>
         
         <label>Age:</label>
        <input type="number" name="age" placeholder="type players age" required>

        <label>City name:</label>
        <select name="city_id" > 
            <option value="">Select City</option>
            <?php foreach ($categories as $cat): ?>

                <option value="<?= $cat['city_id'] ?>"> <?= htmlspecialchars($cat['city_name']) ?>  </option>

            <?php endforeach; ?>

        </select>
         <button type="submit">Add</button>
     <a href="index.php">Back</a>
    </form>
</body>
</html>

































