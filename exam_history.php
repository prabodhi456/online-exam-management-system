<?php
include 'db.php';
$user_id = $_SESSION['user']['id'];

$q = $conn->query("
SELECT exams.title, results.score, exams.pass_mark
FROM results
JOIN exams ON results.exam_id = exams.id
WHERE results.user_id = $user_id
ORDER BY results.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam History</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<div class="center-card" style="width:600px;margin:40px auto;">
<h2>📜 Exam History</h2>

<table width="100%" border="1" cellpadding="10">
<tr>
    <th>Exam</th>
    <th>Score</th>
    <th>Status</th>
</tr>

<?php while($row = $q->fetch_assoc()){ ?>
<tr>
    <td><?= $row['title'] ?></td>
    <td><?= $row['score'] ?></td>
    <td>
        <?php if($row['score'] >= $row['pass_mark']){ ?>
            <span style="color:green;">PASS</span>
        <?php } else { ?>
            <span style="color:red;">FAIL</span>
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php" class="btn-main">Back</a>
</div>
</body>
</html>
