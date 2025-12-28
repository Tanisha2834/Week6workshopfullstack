<?php
include 'db.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<style>
body {
    font-family: Arial;
    background: #f4f6f8;
}
.card {
    width: 40%;
    margin: 100px auto;
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
}
button {
    background: green;
    color: white;
    padding: 10px;
    border: none;
    width: 100%;
}
</style>
</head>

<body>
<div class="card">
<h2>Edit Student</h2>
<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
    <input type="text" name="name" value="<?php echo $data['name']; ?>">
    <input type="email" name="email" value="<?php echo $data['email']; ?>">
    <input type="text" name="course" value="<?php echo $data['course']; ?>">
    <button type="submit">Update Student</button>
</form>
</div>
</body>
</html>
