<?php
session_start();

// Pārbauda, vai lietotājs ir pieteicies
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    die("Tev nav piekļuves lietotāja panelim.");
}

echo "<h1>User Dashboard</h1>";

// Te vari pievienot funkcionalitāti, piemēram, testu izvēli vai lietotāja datus
?>

<a href="logout.php">Izlogoties</a>
