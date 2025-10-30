<?php
session_start();

// Ja lietotājs ir jau pieteicies, novirzām uz "dashboard" vai citu lapu (noņemam šo pārbaudi, jo nevajag novirzīšanu uz dashboard).
if (isset($_SESSION['user_id'])) {
    echo "<h2>Jūs esat jau pieteicies kā " . $_SESSION['username'] . "!</h2>";
    // Šeit vari piedāvāt iespēju iziet no sistēmas vai piekļūt citiem resursiem
    echo "<a href='logout.php'>Izlogoties</a>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Sistēma</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Quiz Sistēma</h1>
            <p>Izvēlies: Pieteikties vai Reģistrēties</p>
        </header>

        <section class="form-container">
            <div class="button-container">
                <a href="index.php?action=register" class="button register-button">Reģistrēties</a>
                <a href="index.php?action=login" class="button login-button">Pieteikties</a>
            </div>
        </section>
    <?php
    // Ja tiek izvēlēta reģistrēšanās forma
    if (isset($_GET['action']) && $_GET['action'] == 'register') { ?>
        <h2>Reģistrēties</h2>
        <form method="POST" action="register.php">
            <label for="username">Lietotājvārds:</label>
            <input type="text" name="username" required><br><br>
            <label for="password">Parole:</label>
            <input type="password" name="password" required><br><br>
            <label for="role">Loma:</label>
            <select name="role" required>
                <option value="user">Lietotājs</option>
                <option value="admin">Admins</option>
            </select><br><br>
            <button type="submit">Reģistrēties</button>
        </form>
    <?php } 
    // Ja tiek izvēlēta pieteikšanās forma
    elseif (isset($_GET['action']) && $_GET['action'] == 'login') { ?>
        <h2>Pieteikties</h2>
        <form method="POST" action="login.php">
            <label for="username">Lietotājvārds:</label>
            <input type="text" name="username" required><br><br>
            <label for="password">Parole:</label>
            <input type="password" name="password" required><br><br>
            <button type="submit">Pieteikties</button>
        </form>
    <?php } ?>
</body>
</html>
