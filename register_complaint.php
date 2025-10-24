<?php
session_start();
include 'db.php';

// Make sure the user is logged in and is a normal user
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $sql = "INSERT INTO complaints (name, email, category, description)
            VALUES ('$name', '$email', '$category', '$description')";

    if ($conn->query($sql)) {
        // Redirect back to complaint page with a success message
        $_SESSION['success'] = "Complaint submitted successfully!";
        header("Location: complaint.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
