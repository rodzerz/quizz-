<?php
session_start();

// Pārbaudām, vai lietotājs ir admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Tev nav piekļuves administrācijas panelim.");
}

require 'db.php';

echo "<h1>Admin Dashboard</h1>";

// Pievienot jaunu tematu
if (isset($_POST['add_topic'])) {
    $topic_name = $conn->real_escape_string($_POST['topic_name']);
    
    // Ievadām jaunu tēmu datu bāzē
    $sql = "INSERT INTO topics (name) VALUES ('$topic_name')";
    if ($conn->query($sql)) {
        echo "<p>Jauns temats veiksmīgi pievienots!</p>";
    } else {
        echo "<p>Notika kļūda pievienojot tematu: " . $conn->error . "</p>";
    }
}

// Pievienot jaunu jautājumu
if (isset($_POST['add_question'])) {
    $question_text = $conn->real_escape_string($_POST['question_text']);
    $topic_id = (int)$_POST['topic_id'];

    // Ievadām jaunu jautājumu datu bāzē
    $sql = "INSERT INTO questions (topic_id, question_text) VALUES ($topic_id, '$question_text')";
    if ($conn->query($sql)) {
        echo "<p>Jauns jautājums veiksmīgi pievienots!</p>";
    } else {
        echo "<p>Notika kļūda pievienojot jautājumu: " . $conn->error . "</p>";
    }
}

// Pievienot vairākas atbildes
if (isset($_POST['add_answers'])) {
    $answers_text = $_POST['answer_text']; // Atbilžu teksti
    $question_id = (int)$_POST['question_id']; // Jautājuma ID

    // Ievadīt vairākas atbildes
    foreach ($answers_text as $answer_text) {
        // Pārbaudām, vai atbilde nav tukša
        if (!empty($answer_text)) {
            $is_correct = isset($_POST['correct_' . $answer_text]) ? 1 : 0; // Pārbaudām, vai atbilde ir pareiza

            // Ievadām atbildi datu bāzē
            $sql = "INSERT INTO answers (question_id, answer_text, is_correct) VALUES ($question_id, '$answer_text', $is_correct)";
            if ($conn->query($sql)) {
                echo "<p>Atbilde '$answer_text' veiksmīgi pievienota!</p>";
            } else {
                echo "<p>Notika kļūda pievienojot atbildi: " . $conn->error . "</p>";
            }
        }
    }
}
?>

<h2>Pievienot jaunu tematu</h2>
<form method="POST" action="">
    <label for="topic_name">Temata nosaukums:</label>
    <input type="text" name="topic_name" required>
    <button type="submit" name="add_topic">Pievienot tematu</button>
</form>

<h2>Pievienot jaunu jautājumu</h2>
<form method="POST" action="">
    <label for="topic_id">Izvēlieties tēmu:</label>
    <select name="topic_id" required>
        <?php
        $topics_res = $conn->query("SELECT * FROM topics");
        while ($row = $topics_res->fetch_assoc()) {
            echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>";
        }
        ?>
    </select><br>
    <label for="question_text">Jautājuma teksts:</label>
    <textarea name="question_text" required></textarea><br>
    <button type="submit" name="add_question">Pievienot jautājumu</button>
</form>

<h2>Pievienot vairākas atbildes</h2>
<form method="POST" action="">
    <label for="question_id">Izvēlieties jautājumu:</label>
    <select name="question_id" required>
        <?php
        $questions_res = $conn->query("SELECT * FROM questions");
        while ($row = $questions_res->fetch_assoc()) {
            echo "<option value='" . $row['id'] . "'>" . $row['question_text'] . "</option>";
        }
        ?>
    </select><br>
    
    <!-- Dinamiski pievienot atbilžu laukus -->
    <div id="answers-container">
        <label for="answer_text[]">Atbilde 1:</label>
        <input type="text" name="answer_text[]" required><br>
        
        <label for="correct_answer_1">Vai pareiza?</label>
        <input type="checkbox" name="correct_answer_1"><br>
        
        <label for="answer_text[]">Atbilde 2:</label>
        <input type="text" name="answer_text[]" required><br>
        
        <label for="correct_answer_2">Vai pareiza?</label>
        <input type="checkbox" name="correct_answer_2"><br>
        
        <!-- Jauni atbilžu laukus var pievienot ar JavaScript -->
    </div>
    
    <button type="button" id="add-answer">Pievienot vēl vienu atbildi</button><br>
    <button type="submit" name="add_answers">Pievienot atbildes</button>
</form>

<p><a href="index.php">Atpakaļ uz sākumlapu</a></p>

<script>
    let answerIndex = 3;
    const addAnswerButton = document.getElementById('add-answer');
    const answersContainer = document.getElementById('answers-container');

    addAnswerButton.addEventListener('click', function () {
        let newAnswerField = `
            <label for="answer_text[]">Atbilde ` + answerIndex + `:</label>
            <input type="text" name="answer_text[]" required><br>
            <label for="correct_answer_` + answerIndex + `">Vai pareiza?</label>
            <input type="checkbox" name="correct_answer_` + answerIndex + `"><br>
        `;
        answersContainer.insertAdjacentHTML('beforeend', newAnswerField);
        answerIndex++;
    });
</script>
