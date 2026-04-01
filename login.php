<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<div style="display:flex;justify-content:center;align-items:center;height:100vh;">
    <div class="center-card" style="width:350px;">
        <h2 align="center">🔐 Login</h2><br>

        <form method="post">
            Email
            <input type="email" name="email" required><br><br>
            Password
            <input type="password" name="password" required><br><br>
            <button class="btn-main" name="login" style="width:100%;">Login</button>
        </form>

        <?php
        if(isset($_POST['login'])){
            $email=$_POST['email'];
            $pass=md5($_POST['password']);
            $q=$conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");
            if($q->num_rows>0){
                $_SESSION['user']=$q->fetch_assoc();
                header("Location: dashboard.php");
            }else{
                echo "<p style='color:red;text-align:center;'>Invalid Login</p>";
            }
        }
        ?>
    </div>
</div>
</body>
</html>
