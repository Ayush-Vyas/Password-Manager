<?php include "db.php";
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

$id=$_GET['id'];
$data=$conn->query("SELECT * FROM vault WHERE id=$id")->fetch_assoc();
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
.result { margin-top:10px; padding:10px; background:#111; border-radius:8px; }
</style>
</head>

<body>

<div class="box">
<h2><?php echo $data['site']; ?></h2>

<form method="POST">
<input type="password" name="key" placeholder="Master Key" required>
<button name="d">Show</button>
</form>

<a class="btn edit" href="dashboard.php">⬅ Dashboard</a>

<?php
if(isset($_POST['d'])){
$key=hash('sha256',$_POST['key']);
$iv=base64_decode($data['iv']);

$dec=openssl_decrypt($data['password_encrypted'],'AES-256-CBC',$key,0,$iv);

if(!$dec){
echo "<p style='color:red;'>Wrong Key</p>";
}else{
echo "<div class='result'>
<b>User:</b> {$data['site_username']}<br>
<b>Password:</b> <span id='pwd'>$dec</span><br><br>
<button onclick='copyPwd()'>Copy</button>
</div>";
}
}
?>

</div>

<script>
function copyPwd(){
let text=document.getElementById("pwd").innerText;
navigator.clipboard.writeText(text);
alert("Copied!");
}
</script>

</body>
</html>