<?php
include 'db.php';

$id     = $_POST['id'];
$name   = $_POST['name'];
$email  = $_POST['email'];
$course = $_POST['course'];

$sql = "UPDATE students 
        SET name='$name', email='$email', course='$course'
        WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>
<?php
include 'db.php';

$id     = $_POST['id'];
$name   = $_POST['name'];
$email  = $_POST['email'];
$course = $_POST['course'];

$stmt = $conn->prepare(
    "UPDATE students SET name=?, email=?, course=? WHERE id=?"
);

$stmt->bind_param("sssi", $name, $email, $course, $id);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    echo "Update failed";
}

$stmt->close();
$conn->close();
?>
