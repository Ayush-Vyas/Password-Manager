<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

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
}

input {
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    background:#1e293b;
    color:white;
}

.input-group {
    position:relative;
}

.eye {
    position:absolute;
    right:10px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
}

button {
    width:100%;
    padding:10px;
    border:none;
    border-radius:8px;
    background:#22c55e;
    cursor:pointer;
    transition:0.2s;
}
button:hover { background:#16a34a; }

a { color:#38bdf8; }

</style>
</head>

<body>

<div class="box">
<h2>Register</h2>

<form method="POST">
<input name="username" placeholder="Username" required>
<input name="email" placeholder="Email" required>

<div class="input-group">
<input type="password" id="pass" name="password" placeholder="Password" required>
<span class="eye" onclick="toggle()">👁</span>
</div>

<button name="register">Register</button>
</form>

<p><a href="login.php">Login</a></p>
</div>

<script>
function toggle(){
let p=document.getElementById("pass");
p.type = (p.type === "password") ? "text" : "password";
}
</script>

<?php
if(isset($_POST['register'])){
$u=$_POST['username'];
$e=$_POST['email'];
$p=password_hash($_POST['password'], PASSWORD_DEFAULT);

$conn->query("INSERT INTO users(username,email,password) VALUES('$u','$e','$p')");
header("Location: login.php");
}
?>

</body>
</html>