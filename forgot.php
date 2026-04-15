<?php
include "db.php";

// ✅ MUST BE HERE (TOP ONLY)
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>

<style>
body {
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    font-family:sans-serif;
    color:white;
}

.box {
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(15px);
    padding:30px;
    border-radius:15px;
    width:320px;
    text-align:center;
}

input,button {
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:8px;
}

input { background:#1e293b; color:white; }

button { background:#38bdf8; cursor:pointer; }

a { color:#38bdf8; text-decoration:none; }

.msg { margin-top:10px; }
.error { color:#ef4444; }
.success { color:#22c55e; }
</style>
</head>

<body>

<div class="box">
<h2>🔑 Forgot Password</h2>

<form method="POST">
<input type="email" name="email" placeholder="Enter your email" required>
<button name="send">Send OTP</button>
</form>

<a href="login.php">⬅ Back</a>

<?php
if(isset($_POST['send'])){

    $email = trim($_POST['email']);

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($res->num_rows == 0){
        echo "<p class='msg error'>❌ Email not found</p>";
    } else {

        $otp = rand(100000,999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['reset_email'] = $email;

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'ayurahampers@gmail.com';   // CHANGE
            $mail->Password = 'ozwr nznh awtv uasw';      // CHANGE
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('ayurahampers@gmail.com', 'Password Manager');
            $mail->addAddress($email);

            $mail->Subject = 'OTP Verification';
            $mail->Body = "Your OTP is: $otp";

            $mail->send();

            echo "<p class='msg success'>✅ OTP sent</p>";
            header("Refresh:2; url=verify_otp.php");

        } catch (Exception $e) {
            echo "<p class='msg error'>❌ Mail failed: {$mail->ErrorInfo}</p>";
        }
    }
}
?>

</div>

</body>
</html>