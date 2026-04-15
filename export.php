<?php
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$error = "";

if(isset($_POST['export'])){

    $key = hash('sha256', $_POST['master']);
    $res = $conn->query("SELECT * FROM vault WHERE user_id=".$_SESSION['user_id']);

    $data = [];
    $success = false;

    while($row = $res->fetch_assoc()){

        $iv = base64_decode($row['iv']);

        $dec = openssl_decrypt(
            $row['password_encrypted'],
            'AES-256-CBC',
            $key,
            0,
            $iv
        );

        if($dec !== false){
            $success = true;

            $data[] = [
                "site" => $row['site'],
                "username" => $row['site_username'],
                "password" => $dec
            ];
        }
    }

    if($success){
        // 🔥 IMPORTANT: no HTML before this
        header("Content-Type: application/json");
        header("Content-Disposition: attachment; filename=vault_backup.json");
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit();
    } else {
        $error = "❌ Wrong Master Key!";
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

.error {
    color:#ef4444;
}
</style>
</head>

<body>

<div class="box">
<h2>📤 Export Vault</h2>

<form method="POST">
<input type="password" name="master" placeholder="Enter Master Key" required>
<button name="export">Download JSON</button>
</form>

<?php
if($error){
    echo "<p class='error'>$error</p>";
}
?>

<a href="dashboard.php">⬅ Back</a>

</div>

</body>
</html>