<?php
session_start();
require 'db.php';

// Pārbauda, vai ir nosūtīta forma
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);
    $role = $_POST['role'];

    // Pārbauda, vai lietotājs jau eksistē
    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($result->num_rows > 0) {
        echo "Šāds lietotājvārds jau pastāv!";
    } else {
        // Ievada lietotāja datus datubāzē
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sss', $username, $hashed_password, $role);
        
        if ($stmt->execute()) {
            echo "Reģistrācija veiksmīga. Tagad vari <a href='login.php'>pieteikties</a>.";
        } else {
            echo "Kļūda reģistrējot lietotāju: " . $conn->error;
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reģistrācija</title>
</head>
<body>
<h2>Reģistrēties</h2>
<form method="POST" action="">
    <label for="username">Lietotājvārds:</label>
    <input type="text" id="username" name="username" required><br><br>
    <label for="password">Parole:</label>
    <input type="password" id="password" name="password" required><br><br>
    <label for="role">Loma:</label>
    <select name="role" id="role">
        <option value="user">Lietotājs</option>
        <option value="admin">Admins</option>
    </select><br><br>
    <input type="submit" value="Reģistrēties">
</form>
</body>
</html>
