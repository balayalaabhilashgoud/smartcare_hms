<?php
session_start();
include("config/db.php");

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE username='$username' AND password_hash='$password'";

    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: dashboard.php");
    } else {
        echo "<p style='color:red;'>Invalid Login!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card p-4 mx-auto" style="width:300px;">
    <h3 class="text-center">Login</h3>

    <form method="POST">
      <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
      <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>

  </div>
</div>

</body>
</html>