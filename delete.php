<?php

require_once "connect.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $conn->prepare(
        "DELETE FROM student_practice WHERE id = ?"
    );

    $stmt->execute([$id]);

}

header("Location: students.php");
exit;

?>