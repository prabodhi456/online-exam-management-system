<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Add Question</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<div style="display:flex;justify-content:center;align-items:center;height:100vh;">
<div class="center-card" style="width:450px;">
<h3>❓ Add Question</h3>

<form method="post">
Exam ID <input name="exam_id"><br><br>
Question <input name="question"><br><br>
Option 1 <input name="o1">
Option 2 <input name="o2">
Option 3 <input name="o3">
Option 4 <input name="o4"><br><br>
Correct Option (1-4) <input name="co"><br><br>
<button class="btn-main" name="add">Add Question</button>
</form>

<?php
if(isset($_POST['add'])){
$conn->query("INSERT INTO questions(exam_id,question,option1,option2,option3,option4,correct_option)
VALUES('$_POST[exam_id]','$_POST[question]','$_POST[o1]','$_POST[o2]','$_POST[o3]','$_POST[o4]','$_POST[co]')");
echo "<p style='color:green;'>Question Added!</p>";
}
?>
</div>
</div>
</body>
</html>
