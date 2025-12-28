<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>
<?php
include 'db.php';

$id = $_GET['id'];

$stmt = $conn->prepare(
    "DELETE FROM students WHERE id=?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
} else {
    echo "Delete failed";
}

$stmt->close();
$conn->close();
?>
