<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user_id'])) header("Location: index.php");

$res = $conn->query("
    SELECT r.score, r.total_questions, t.name, r.created_at 
    FROM results r 
    JOIN topics t ON r.topic_id=t.id
    WHERE r.user_id=".$_SESSION['user_id']."
    ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vēsture</title>
</head>
<body>
    <h2>Rezultātu vēsture</h2>
    <table border="1">
        <tr><th>Temats</th><th>Punkti</th><th>Datums</th></tr>
        <?php while($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['score']." / ".$row['total_questions']; ?></td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <p><a href="quiz.php">Atpakaļ uz testu izvēli</a></p>
</body>
</html>
