<?php
session_start();
session_unset();
session_destroy();

// Novirza uz sākumlapu (index.php)
header("Location: index.php");
exit;
