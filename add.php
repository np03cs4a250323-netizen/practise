```php
<?php

require_once "connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $course = $_POST['course'];
    $subject = $_POST['subject'];
    $category = $_POST['category'];

    $stmt = $conn->prepare(
        "INSERT INTO student_practice (name, course, subject,category) VALUES (?, ?, ?,?)"
    );

    $stmt->execute([$name, $course, $subject,$category]);

    header("Location: students.php");
    exit;

}

?>
```