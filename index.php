<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Student Management System</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f8;
}

.container {
    width: 80%;
    margin: auto;
}

.card {
    background: white;
    padding: 20px;
    margin-top: 30px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
}

input[type=text], input[type=email] {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
}

button {
    background: #007BFF;
    color: white;
    padding: 10px 20px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
}

button:hover {
    background: #0056b3;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    text-align: center;
}

th {
    background: #007BFF;
    color: white;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

.action-btn {
    padding: 6px 12px;
    text-decoration: none;
    color: white;
    border-radius: 4px;
}

.edit {
    background: green;
}

.delete {
    background: red;
}
</style>
</head>

<body>
<div class="container">

<div class="card">
<h2>Add Student</h2>
<form action="insert.php" method="post">
    <input type="text" name="name" placeholder="Student Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="text" name="course" placeholder="Course Name" required>
    <button type="submit">Add Student</button>
</form>
</div>

<div class="card">
<h2>Student List</h2>
<table>
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM students");
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['course']}</td>
        <td>
            <a class='action-btn edit' href='edit.php?id={$row['id']}'>Edit</a>
            <a class='action-btn delete' href='delete.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
        </td>
    </tr>";
}
?>
</table>
</div>

</div>
</body>
</html>
