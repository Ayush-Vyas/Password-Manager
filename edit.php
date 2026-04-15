<?php include "db.php";
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

$id=$_GET['id'];
$data=$conn->query("SELECT * FROM vault WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit</title>
<style>
body { background:#0f172a; color:white; font-family:sans-serif; }
.container {
    width:350px; margin:80px auto;
    background:#1e293b; padding:25px; border-radius:10px;
}
input, button {
    width:100%; padding:10px; margin:10px 0;
    border:none; border-radius:6px;
}
input { background:#334155; color:white; }
button { background:#22c55e; }
a { color:#38bdf8; }
</style>
</head>

<body>

<div class="container">
<h2>Edit</h2>

<form method="POST">
<input name="username" value="<?php echo $data['site_username']; ?>" required>
<input type="password" name="password" placeholder="New Password" required>
<input type="password" name="key" placeholder="Master Key" required>
<button name="u">Update</button>
</form>

<a class="btn edit" href="dashboard.php">⬅ Dashboard</a>
</div>

<?php
if(isset($_POST['u'])){
$key=hash('sha256',$_POST['key']);
$iv=openssl_random_pseudo_bytes(16);

$enc=openssl_encrypt($_POST['password'],'AES-256-CBC',$key,0,$iv);
$iv=base64_encode($iv);

$conn->query("UPDATE vault SET site_username='{$_POST['username']}',password_encrypted='$enc',iv='$iv' WHERE id=$id");

header("Location: dashboard.php");
}
?>

</body>
</html>