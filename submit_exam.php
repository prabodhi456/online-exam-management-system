<?php
include 'db.php';
$score = 0;

foreach ($_POST['ans'] as $qid => $ans) {
    $q = $conn->query("SELECT correct_option FROM questions WHERE id=$qid");
    $c = $q->fetch_assoc();
    if ($ans == $c['correct_option']) $score++;
}

$user_id = $_SESSION['user']['id'];
$exam_id = $_POST['exam_id'];

$conn->query("INSERT INTO results (user_id, exam_id, score)
VALUES ($user_id, $exam_id, $score)");

header("Location: result.php");
?>
