<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>
<style>
body {
    background:linear-gradient(135deg,#0f172a,#1e293b);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    color:white;
    font-family:sans-serif;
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
button { background:#22c55e; }
</style>
</head>

<body>

<div class="box">
<h2>Verify OTP</h2>

<form method="POST">
<input name="otp" placeholder="Enter OTP" required>
<button name="verify">Verify</button>
</form>

<?php
if(isset($_POST['verify'])){
    if($_POST['otp'] == $_SESSION['otp']){
        header("Location: reset_password.php");
        exit();
    } else {
        echo "<p style='color:red;'>Wrong OTP</p>";
    }
}
?>

</div>
</body>
</html>