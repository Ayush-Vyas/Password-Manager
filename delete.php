<?php
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$id=$_GET['id'];

$conn->query("DELETE FROM vault WHERE id=$id AND user_id=".$_SESSION['user_id']);

header("Location: dashboard.php");
?>