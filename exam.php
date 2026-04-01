<?php include 'db.php';
$exam_id=$_GET['id'];
$q=$conn->query("SELECT * FROM questions WHERE exam_id=$exam_id");
?>
<!DOCTYPE html>
<html>
<head>
<title>Exam</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<div class="center-card" style="width:700px;margin:40px auto;">
<h2>📝 Online Exam</h2>

<form method="post" action="submit_exam.php">
<?php while($row=$q->fetch_assoc()){ ?>
<p><b><?= $row['question'] ?></b></p>
<input type="radio" name="ans[<?= $row['id'] ?>]" value="1"> <?= $row['option1'] ?><br>
<input type="radio" name="ans[<?= $row['id'] ?>]" value="2"> <?= $row['option2'] ?><br>
<input type="radio" name="ans[<?= $row['id'] ?>]" value="3"> <?= $row['option3'] ?><br>
<input type="radio" name="ans[<?= $row['id'] ?>]" value="4"> <?= $row['option4'] ?><br><br>
<?php } ?>
<input type="hidden" name="exam_id" value="<?= $exam_id ?>">
<button class="btn-main">Submit Exam</button>
</form>
</div>
</body>
</html>
