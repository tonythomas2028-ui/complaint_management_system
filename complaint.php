<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

$success_msg = '';
if (isset($_SESSION['success'])) {
    $success_msg = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Complaint</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Register Complaint</h1>
        <?php if ($success_msg != ''): ?>
            <p class="success-msg"><?= $success_msg ?></p>
        <?php endif; ?>
        <form action="register_complaint.php" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <select name="category" required>
                <option value="">Select Category</option>
                <option>Service Issue</option>
                <option>Payment Problem</option>
                <option>Product Defect</option>
                <option>Others</option>
            </select>
            <textarea name="description" placeholder="Enter complaint details" required></textarea>
            <button type="submit">Submit Complaint</button>
        </form>
        <a href="logout.php" class="view-btn">Logout</a>
    </div>
</body>
</html>
