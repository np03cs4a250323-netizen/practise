<?php

require_once "connect.php";

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "SELECT * FROM student_practice WHERE 1=1";
$params = [];

if ($search != '') {
    $sql .= " AND (name LIKE ? OR course LIKE ? OR subject LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category != '') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$catStmt = $conn->query("SELECT DISTINCT category FROM student_practice");
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Student Records</h1>

    <form method="GET">

        <input type="text" name="search"
               placeholder="Search records"
               value="<?= htmlspecialchars($search) ?>">

        <select name="category">

            <option value="">All Categories</option>

            <?php foreach ($categories as $cat): ?>

                <option value="<?= htmlspecialchars($cat) ?>"
                    <?= $category == $cat ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Search</button>

    </form>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>Subject</th>
            <th>Category</th>
            <th>Action</th>
        </tr>

        <?php foreach ($students as $row): ?>

        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['course']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td>

            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                |
                <a href="delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

    <br>

    <a href="index.php">Add Another Student</a>

</body>
</html>