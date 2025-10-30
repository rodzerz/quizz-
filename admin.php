<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin') header("Location: index.php");

// Pievienot jaunu tematu
if(isset($_POST['add_topic'])){
    $name = $_POST['name'];
    $stmt = $conn->prepare("INSERT INTO topics (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
}

// Pievienot jaunu jautājumu
if(isset($_POST['add_question'])){
    $topic_id = $_POST['topic_id'];
    $question = $_POST['question'];
    $stmt = $conn->prepare("INSERT INTO questions (topic_id, question_text) VALUES (?, ?)");
    $stmt->bind_param("is", $topic_id, $question);
    $stmt->execute();
    $question_id = $stmt->insert_id;

    // Atbildes
    foreach($_POST['answers'] as $text => $is_correct){
        $stmt2 = $conn->prepare("INSERT INTO answers (question_id, answer_text, is_correct) VALUES (?,?,?)");
        $stmt2->bind_param("ssi", $question_id, $text, $is_correct);
        $stmt2->execute();
    }
}
$topics = $conn->query("SELECT * FROM topics");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin panelis</title>
</head>
<body>
    <h2>Pievienot Tematu</h2>
    <form method="post">
        <input type="text" name="name" required>
        <button type="submit" name="add_topic">Pievienot</button>
    </form>

    <h2>Pievienot Jautājumu</h2>
    <form method="post">
        <select name="topic_id">
            <?php foreach($topics as $t): ?>
                <option value="<?php echo $t['id']; ?>"><?php echo $t['name']; ?></option>
            <?php endforeach; ?>
        </select><br>
        <textarea name="question" placeholder="Jautājums" required></textarea><br>
        <p>Atbildes:</p>
        <input type="text" name="answers[Atbilde 1]" required> Pareiza? <input type="checkbox" name="answers[Atbilde 1]"><br>
        <input type="text" name="answers[Atbilde 2]" required> Pareiza? <input type="checkbox" name="answers[Atbilde 2]"><br>
        <input type="text" name="answers[Atbilde 3]" required> Pareiza? <input type="checkbox" name="answers[Atbilde 3]"><br>
        <button type="submit" name="add_question">Pievienot Jautājumu</button>
    </form>

    <p><a href="quiz.php">Uz testu izvēli</a></p>
</body>
</html>
