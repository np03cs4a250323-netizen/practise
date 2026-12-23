<?php

require_once "connect.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM student_practice WHERE id = ?");
$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $course = $_POST['course'];
    $subject = $_POST['subject'];
    $category = $_POST['category'];

    $stmt = $conn->prepare(
        "UPDATE student_practice SET name = ?, course = ?, subject = ?, category = ? WHERE id = ?"
    );

    $stmt->execute([$name, $course, $subject, $category, $id]);

    header("Location: students.php");
    exit;

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Edit Student</h1>

    <form method="POST">

        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>

        <br><br>

        <label>Course:</label>
        <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required>

        <br><br>

        <label>Subject:</label>
        <input type="text" name="subject" value="<?= htmlspecialchars($student['subject']) ?>" required>

        <br><br>

        <label>Category:</label>
        <input type="text" name="category" value="<?= htmlspecialchars($student['category']) ?>" required>

        <br><br>

        <button type="submit">Update Student</button>

    </form>

</body>
</html>