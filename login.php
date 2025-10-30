<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);

    // Meklējiet lietotāju datu bāzē
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Saglabājiet lietotāja sesijas datus
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];

            // Novirzīt uz dashboard atkarībā no lomas
            if ($user['role'] === 'admin') {
                header('Location: admin_dashboard.php');
            } else {
                header('Location: quiz.php');
            }
            exit;
        } else {
            echo "Nepareiza parole.";
        }
    } else {
        echo "Lietotājs netika atrasts.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pieteikšanās</title>
</head>
<body>
<h2>Pieteikties</h2>
<form method="POST" action="">
    <label for="username">Lietotājvārds:</label>
    <input type="text" name="username" required><br><br>
    <label for="password">Parole:</label>
    <input type="password" name="password" required><br><br>
    <button type="submit">Pieteikties</button>
</form>
</body>
</html>
