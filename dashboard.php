<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Dashboard</h2>

<a href="logout.php">Logout</a>

<hr>

<h3>Add Student</h3>

<form action="add_student.php" method="POST">

    <input type="text" name="fullname" placeholder="Full Name" required>

    <input type="text" name="course" placeholder="Course" required>

    <button type="submit">Add</button>

</form>

<hr>

<h3>Student List</h3>

<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= htmlspecialchars($row['fullname']) ?></td>

<td><?= htmlspecialchars($row['course']) ?></td>

<td>
<a href="delete_student.php?id=<?= $row['id'] ?>" 
   onclick="return confirm('Delete?')">Delete</a>
</td>

</tr>

<?php endwhile; ?>

</table>

</body>
</html>