```php
<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Student Management System</h1>

    <form action="add.php" method="POST">

        <label>Name:</label>
        <input type="text" name="name" placeholder="Enter student name" required>

        <br><br>

        <label>Course:</label>
        <input type="text" name="course" placeholder="Enter course" required>

        <br><br>
        <label>Category:</label>
<input type="text" name="category" placeholder="Enter category" required>

<br><br>

        <label>Subject:</label>
        <input type="text" name="subject" placeholder="Enter subject" required>

        <br><br>

        <button type="submit">Submit</button>

    </form>

</body>
</html>
```