<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['fullname']);
    $course = trim($_POST['course']);

    if (strlen($name) < 3 || strlen($course) < 2) {
        die("Invalid input");
    }

    $stmt = $conn->prepare("INSERT INTO students (fullname, course) VALUES (?,?)");
    $stmt->bind_param("ss", $name, $course);
    $stmt->execute();
}

header("Location: dashboard.php");
exit();