<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
    } else {
        echo "<script>alert('Invalid Username or Password'); window.location='admin_login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang=\"en\">
<head>
  <meta charset=\"UTF-8\">
  <title>Admin Login - Complaint System</title>
  <link rel=\"stylesheet\" href=\"style.css\">
</head>
<body>
  <div class=\"container\">
    <h1>Admin Login</h1>
    <form method=\"POST\">
      <input type=\"text\" name=\"username\" placeholder=\"Username\" required>
      <input type=\"password\" name=\"password\" placeholder=\"Password\" required>
      <button type=\"submit\">Login</button>
    </form>
    <a href=\"index.html\" class=\"view-btn\">Back to Home</a>
  </div>
</body>
</html>
