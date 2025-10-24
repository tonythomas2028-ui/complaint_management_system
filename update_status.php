<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
  header("Location: login.php");
  exit();
}

$id = $_POST['id'];
$status = $_POST['status'];
$conn->query("UPDATE complaints SET status='$status' WHERE id=$id");
header("Location: admin_dashboard.php");
?>
