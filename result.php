<?php
session_start();
require 'db.php';

// Pārbaudām, vai lietotājs ir pieteicies
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Pārbaudām, vai atbildes ir nosūtītas
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answers = $_POST['answer']; // Atbildes no formas
    $topic_id = (int)$_POST['topic_id']; // Temata ID

    $score = 0; // Sākotnējais rezultāts
    $total = count($answers); // Kopējais jautājumu skaits

    // Pārbaudām katru atbildi
    foreach ($answers as $question_id => $answer_id) {
        $res = $conn->query("SELECT is_correct FROM answers WHERE id=" . intval($answer_id)); // Meklēt atbildes pareizību
        $row = $res->fetch_assoc();
        
        if ($row['is_correct'] == 1) {
            $score++; // Ja atbilde ir pareiza, palielinām punktus
        }
    }

    // Saglabājam rezultātu datubāzē
    $stmt = $conn->prepare("INSERT INTO results (user_id, topic_id, score, total_questions) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiii", $_SESSION['user_id'], $topic_id, $score, $total);
    $stmt->execute();

    // Parāda rezultātu lietotājam
    echo "<h2>Tavs rezultāts</h2>";
    echo "<p>Pareizi atbildēti " . $score . " no " . $total . " jautājumiem.</p>";

    // Ievieto saites uz testu izvēli vai rezultātu vēsturi
    echo "<p><a href='quiz.php'>Atpakaļ uz testu izvēli</a></p>";
    echo "<p><a href='highscore.php'>Skatīt rezultātu vēsturi</a></p>";
} else {
    // Ja forma nav nosūtīta, novirzām uz testu lapu
    header("Location: quiz.php");
    exit;
}
?>
