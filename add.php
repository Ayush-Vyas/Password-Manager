<?php include "db.php";
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
?>

<!DOCTYPE html>
<html>
<head>
<style>
body { background:#0f172a; color:white; display:flex; justify-content:center; align-items:center; height:100vh; }
.box { background:rgba(255,255,255,0.05); backdrop-filter:blur(10px); padding:30px; border-radius:15px; width:320px; }
input,button { width:100%; padding:10px; margin:10px 0; border:none; border-radius:8px; }
input { background:#1e293b; color:white; }
button { background:#38bdf8; }
a { color:#38bdf8; }
</style>
</head>

<body>

<div class="box">
<h2>Add</h2>

<form method="POST">
<input name="site" placeholder="Website" required>
<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<input type="password" name="key" placeholder="Master Key" required>
<button name="save">Save</button>
</form>

<a class="btn edit" href="dashboard.php">⬅ Dashboard</a>
</div>

<?php
if(isset($_POST['save'])){
$key=hash('sha256',$_POST['key']);
$iv=openssl_random_pseudo_bytes(16);
$enc=openssl_encrypt($_POST['password'],'AES-256-CBC',$key,0,$iv);
$iv=base64_encode($iv);

$conn->query("INSERT INTO vault(user_id,site,site_username,password_encrypted,iv)
VALUES({$_SESSION['user_id']},'{$_POST['site']}','{$_POST['username']}','$enc','$iv')");
}
?>

</body>
</html>