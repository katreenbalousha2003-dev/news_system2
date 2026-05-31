<?php
include 'config.php';
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); }

$id = $_GET['id'];
mysqli_query($conn, "UPDATE news SET deleted=1 WHERE id=$id");
header("Location: view_news.php");
?>