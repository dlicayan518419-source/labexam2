<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Basic validation
    if (strlen($username) < 3 || strlen($password) < 6) {
        $message = "Username must be 3+ chars, Password 6+ chars";
    } else {

        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Insert using prepared statement
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashed);

        if ($stmt->execute()) {
            $message = "Account created successfully!";
        } else {
            $message = "Username already exists!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Register Account</h2>

<form method="POST">

    <input type="text" name="username" placeholder="Username" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">Register</button>

    <p style="color:green"><?= htmlspecialchars($message) ?></p>

</form>

<a href="login.php">Go to Login</a>

</body>
</html>