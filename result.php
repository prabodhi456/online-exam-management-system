<?php
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

$q = $conn->query("
SELECT results.score, exams.title, exams.pass_mark
FROM results
JOIN exams ON results.exam_id = exams.id
WHERE results.user_id = $user_id
ORDER BY results.id DESC
LIMIT 1
");

$res = $q->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam Result</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<div style="display:flex;justify-content:center;align-items:center;height:100vh;">
<div class="center-card" style="width:360px;text-align:center;">

<h2>📘 Exam Result</h2>

<?php if($res){ ?>
    <p><b>Exam:</b> <?= $res['title'] ?></p>
    <h1><?= $res['score'] ?></h1>

    <?php if($res['score'] >= $res['pass_mark']){ ?>
        <p style="color:green;font-weight:bold;">✅ PASS</p>
    <?php } else { ?>
        <p style="color:red;font-weight:bold;">❌ FAIL</p>
    <?php } ?>

<?php } else { ?>
    <p>No exam results found.</p>
<?php } ?>

<a href="dashboard.php" class="btn-main">Back to Dashboard</a>

</div>
</div>
</body>
</html>
