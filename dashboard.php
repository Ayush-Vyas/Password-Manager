<?php include "db.php";
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
body { margin:0; font-family:sans-serif; background:#0f172a; color:white; display:flex; }

.sidebar {
    width:220px; height:100vh; background:#020617; padding:20px; position:fixed;
}
.sidebar a {
    display:block; padding:12px; margin:10px 0; color:#cbd5f5; text-decoration:none;
    border-radius:8px; transition:0.2s;
}
.sidebar a:hover { background:#1e293b; transform:translateX(5px); color:white; }

.main { margin-left:240px; width:100%; padding:20px; }

.topbar { display:flex; justify-content:space-between; margin-bottom:20px; }

input.search {
    padding:10px; width:250px; border:none; border-radius:8px;
    background:#1e293b; color:white;
}

.card {
    display:flex; justify-content:space-between; padding:15px;
    margin-bottom:15px; border-radius:12px;
    background:rgba(255,255,255,0.05);
}

.btn { padding:6px 10px; border-radius:6px; color:white; text-decoration:none; margin-left:5px; }
.view { background:#22c55e; }
.edit { background:#38bdf8; }
.delete { background:#ef4444; }
</style>
</head>

<body>

<div class="sidebar">
<h2>🔐 Vault</h2>
<a href="dashboard.php">🏠 Dashboard</a>
<a href="add.php">➕ Add</a>
<a href="import.php">📥 Import</a>
<a href="export.php">📤 Export</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<div class="topbar">
<h2>Passwords</h2>
<input type="text" id="search" class="search" placeholder="Search...">
</div>

<div id="list">

<?php
$res=$conn->query("SELECT * FROM vault WHERE user_id=".$_SESSION['user_id']);

while($row=$res->fetch_assoc()){
echo "
<div class='card item'>
<div>
<b>{$row['site']}</b><br>
<small>{$row['site_username']}</small>
</div>

<div>
<a class='btn view' href='view.php?id={$row['id']}'>View</a>
<a class='btn edit' href='edit.php?id={$row['id']}'>Edit</a>
<a class='btn delete' href='delete.php?id={$row['id']}'>Delete</a>
</div>
</div>
";
}
?>

</div>

</div>

<script>
document.getElementById("search").addEventListener("keyup", function(){
    let val = this.value.toLowerCase();
    let items = document.querySelectorAll(".item");

    items.forEach(item => {
        item.style.display = item.innerText.toLowerCase().includes(val) ? "flex" : "none";
    });
});
</script>

</body>
</html>