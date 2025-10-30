<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) header("Location: index.php");

if (!isset($_GET['topic_id'])) {
    $topics = $conn->query("SELECT * FROM topics");
    echo "<h2>Izvēlies tematu</h2>";
    while($topic = $topics->fetch_assoc()) {
        echo "<p><a href='quiz.php?topic_id={$topic['id']}'>{$topic['name']}</a></p>";
    }
    echo "<p><a href='logout.php'>Izlogoties</a></p>";
    exit;
}

$topic_id = (int)$_GET['topic_id'];

$questions_res = $conn->query("SELECT * FROM questions WHERE topic_id=$topic_id ORDER BY RAND() LIMIT 15");
$questions = $questions_res->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testa jautājumi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>Izvēlies testu</h2>
        </header>
    <form method="post" action="result.php">
    <!-- Progress bar -->
    <div>
        <progress id="progressBar" value="0" max="100" style="width: 100%;"></progress>
    </div>

    <?php foreach($questions as $index => $q): ?>
        <div class="question">
            <p><b><?php echo $index + 1 . ". " . $q['question_text']; ?></b></p>
            <?php 
                $answers_res = $conn->query("SELECT * FROM answers WHERE question_id={$q['id']} ORDER BY RAND()");
                $answers = $answers_res->fetch_all(MYSQLI_ASSOC);
                foreach($answers as $a): 
            ?>
                <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="<?php echo $a['id']; ?>" required> <?php echo $a['answer_text']; ?><br>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
    
    <input type="hidden" name="topic_id" value="<?php echo $topic_id; ?>">
    <button type="submit" class="submit-button">Iesniegt</button>
</form>

    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var questions = document.querySelectorAll('.question');
        var totalQuestions = questions.length;
        var progressBar = document.getElementById('progressBar');
        
        // Sākotnējais progress
        progressBar.value = 0;

        // Update progress bar atkarībā no izvēlēto atbilžu skaita
        var radioButtons = document.querySelectorAll('input[type="radio"]');
        
        // Izmanto event listener, lai uzraudzītu atbilžu izvēli
        radioButtons.forEach(function(radio) {
            radio.addEventListener('change', function() {
                var selectedAnswers = document.querySelectorAll('input[type="radio"]:checked').length;
                var progress = Math.floor((selectedAnswers / totalQuestions) * 100);
                progressBar.value = progress;
            });
        });
    });
</script>

</body>
</html>
