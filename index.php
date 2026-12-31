<?php
require 'connect.php'; 
             
$sql = "SELECT exam_players .*, exam_cities.city_id
        FROM exam_players                                           
        JOIN exam_cities ON exam_players.city_id = exam_cities.city_id 
        ORDER BY exam_players.player_id DESC";

              

$stmt = $pdo->query($sql);
$random = $stmt->fetchAll(PDO::FETCH_ASSOC);    


?>
<!DOCTYPE html>
<html>
<head>
    <title>players</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Players</h1>
    <a href="add.php">Add</a>
    
    <form>
    <table>
        <thead>
            <tr>
                <th>Player Name:</th>
                <th>age: </th>
                <th>city name:</th>
            </tr>
        </thead>
        <tbody> 
            <?php if (count($random) > 0): ?> 

                <?php foreach ($random as $row): ?>

                    <tr>       
                        <td><?= $row['player_id'] ?></td>
                        <td><?= htmlspecialchars($row['player_name']) ?></td>
                        <td><?= htmlspecialchars($row['age']) ?></td>
                        <td><?= htmlspecialchars($row['city_id']) ?></td>
                      
                    </tr>
                <?php endforeach; ?>
            <?php else: ?> 
                <tr>
                    <td colspan="4">empty</td>   
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    </form>
</body>
</html>
