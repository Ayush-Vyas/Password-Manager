<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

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
    background:#38bdf8;
    cursor:pointer;
    transition:0.2s;
}
button:hover { background:#0ea5e9; }

a { color:#38bdf8; }

</style>
</head>

<body>

<div class="box">
<h2>🔐 Login</h2>

<form method="POST">
<input name="username" placeholder="Username" required>

<div class="input-group">
<input type="password" id="pass" name="password" placeholder="Password" required>
<span class="eye" onclick="toggle()">👁</span>
</div>

<button name="login">Login</button>
</form>

<p><a href="forgot.php">Forgot Password?</a></p>
<p><a href="register.php">Register</a></p>
</div>

<script>
function toggle(){
let p=document.getElementById("pass");
p.type = (p.type === "password") ? "text" : "password";
}
</script>

<?php
if(isset($_POST['login'])){
$res=$conn->query("SELECT * FROM users WHERE username='{$_POST['username']}'");
$row=$res->fetch_assoc();

if($row && password_verify($_POST['password'],$row['password'])){
$_SESSION['user_id']=$row['id'];
header("Location: dashboard.php");
exit();
}else{
echo "<p style='color:red;text-align:center;'>Wrong login</p>";
}
}
?>

</body>
</html>