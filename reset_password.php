<?php
session_start();
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<style>
body {
    background:linear-gradient(135deg,#0f172a,#1e293b);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    color:white;
}
.box {
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(15px);
    padding:30px;
    border-radius:15px;
    width:320px;
}
input,button {
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:8px;
}
input { background:#1e293b; color:white; }
button { background:#38bdf8; }
</style>
</head>

<body>

<div class="box">
<h2>Reset Password</h2>

<form method="POST">
<input type="password" name="newpass" placeholder="New Password" required>
<button name="reset">Reset Password</button>
</form>

<?php
if(isset($_POST['reset'])){
    $new = password_hash($_POST['newpass'], PASSWORD_DEFAULT);
    $email = $_SESSION['reset_email'];

    $conn->query("UPDATE users SET password='$new' WHERE email='$email'");

    session_destroy();
    echo "<p style='color:lightgreen;'>Password Updated!</p>";
    header("Refresh:2; url=login.php");
}
?>

</div>
</body>
</html>