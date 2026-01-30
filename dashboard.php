<?php
include 'db.php';
if (!isset($_SESSION['user'])) header("Location: login.php");
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
body{
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
}
.card{
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}
.gradient1{background: linear-gradient(45deg,#ff6a00,#ee0979);}
.gradient2{background: linear-gradient(45deg,#00c6ff,#0072ff);}
.gradient3{background: linear-gradient(45deg,#7f00ff,#e100ff);}
.gradient4{background: linear-gradient(45deg,#11998e,#38ef7d);}
.text-white{color:white;}
</style>
</head>

<body>
<div class="container py-5">
    <div class="row mb-4">
        <div class="col text-white">
            <a href="result_chart.php">View Result Chart</a>
            <h2>👋 Welcome, <?= $user['name'] ?></h2>
            <p>Online Exam Management System</p><a href="result_chart.php">View Result Chart</a>
        </div>
        <div class="col text-end">
            <a href="logout.php" class="btn btn-light">Logout</a>
        </div>
    </div>

    <div class="row g-4">
        <?php if($user['role']=='admin'){ ?>

        <div class="col-md-4">
            <div class="card gradient1 text-white p-4">
                <h4><i class="fa fa-file-circle-plus"></i> Add Exam</h4>
                <p>Create new online exams</p>
                <a href="admin_add_exam.php" class="btn btn-light">Open</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card gradient2 text-white p-4">
                <h4><i class="fa fa-question-circle"></i> Add Questions</h4>
                <p>Manage exam questions</p>
                <a href="admin_add_question.php" class="btn btn-light">Open</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card gradient3 text-white p-4">
                <h4><i class="fa fa-chart-bar"></i> View Results</h4>
                <p>Student performance</p>
                <a href="result.php" class="btn btn-light">View</a>
            </div>
        </div>

        <?php } else { ?>

        <?php
        $exams = $conn->query("SELECT * FROM exams");
        while($e = $exams->fetch_assoc()){
        ?>
        <div class="col-md-4">
            <div class="card gradient4 text-white p-4">
                <h4><?= $e['title'] ?></h4>
                <p>Duration: <?= $e['duration'] ?> minutes</p>
                <a href="exam.php?id=<?= $e['id'] ?>" class="btn btn-light">Start Exam</a>
            </div>
        </div>
        <?php } } ?>
    </div>
</div>
</body>
</html>

