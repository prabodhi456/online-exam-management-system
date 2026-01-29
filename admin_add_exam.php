<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Add Exam</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<div style="display:flex;justify-content:center;align-items:center;height:100vh;">
<div class="center-card" style="width:400px;">
<h3>➕ Add Exam</h3>

<form method="post">
Title
<input name="title"><br><br>
Duration (minutes)
<input name="duration"><br><br>
<button class="btn-main" name="add">Add Exam</button>
</form>

<?php
if(isset($_POST['add'])){
    $conn->query("INSERT INTO exams(title,duration) VALUES('$_POST[title]','$_POST[duration]')");
    echo "<p style='color:green;'>Exam Added!</p>";
}
?>
</div>
</div>
</body>
</html>
