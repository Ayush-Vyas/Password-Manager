<?php
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$msg = "";

if(isset($_POST['import'])){

    if(isset($_FILES['file']) && $_FILES['file']['error'] == 0){

        $json = file_get_contents($_FILES['file']['tmp_name']);
        $data = json_decode($json, true);

        if(!$data){
            $msg = "❌ Invalid file format";
        } else {

            $key = hash('sha256', $_POST['master']);

            foreach($data as $item){

                $iv = openssl_random_pseudo_bytes(16);

                $enc = openssl_encrypt(
                    $item['password'],
                    'AES-256-CBC',
                    $key,
                    0,
                    $iv
                );

                $iv = base64_encode($iv);

                $site = $item['site'];
                $user = $item['username'];

                $conn->query("INSERT INTO vault(user_id,site,site_username,password_encrypted,iv)
                VALUES({$_SESSION['user_id']},'$site','$user','$enc','$iv')");
            }

            $msg = "✅ Import successful!";
        }

    } else {
        $msg = "❌ Please upload a file";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    background:#0f172a;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    font-family:sans-serif;
}

.box {
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
    padding:30px;
    border-radius:15px;
    width:350px;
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

.msg { margin-top:10px; }
.success { color:#22c55e; }
.error { color:#ef4444; }
</style>
</head>

<body>

<div class="box">
<h2>📥 Import Vault</h2>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="file" accept=".json" required>
<input type="password" name="master" placeholder="Enter Master Key" required>
<button name="import">Import</button>
</form>

<?php
if($msg){
    $class = (strpos($msg,"✅") !== false) ? "success" : "error";
    echo "<p class='msg $class'>$msg</p>";
}
?>

<a href="dashboard.php">⬅ Back</a>

</div>

</body>
</html>