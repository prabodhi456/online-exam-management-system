<?php
include 'db.php';
$user_id = $_SESSION['user']['id'];

$q = $conn->query("
SELECT exams.title, results.score
FROM results
JOIN exams ON results.exam_id = exams.id
WHERE results.user_id = $user_id
");

$titles = [];
$scores = [];

while($row = $q->fetch_assoc()){
    $titles[] = $row['title'];
    $scores[] = $row['score'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Result Chart</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
<div class="center-card" style="width:600px;margin:40px auto;">
<h2>📊 Exam Performance Chart</h2>

<canvas id="myChart"></canvas>

<script>
const ctx = document.getElementById('myChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($titles) ?>,
        datasets: [{
            label: 'Score',
            data: <?= json_encode($scores) ?>
        }]
    }
});
</script>

<a href="dashboard.php" class="btn-main">Back</a>
</div>
</body>
</html>
