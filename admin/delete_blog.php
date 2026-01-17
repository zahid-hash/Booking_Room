<?php
include('../db.php');

$id = $_GET['id'];

// Image bhi delete karni ho to pehle fetch karo
$result = mysqli_query($conn, "SELECT image FROM blogs WHERE id=$id");
$row = mysqli_fetch_assoc($result);
$imagePath = "../uploads/blogs/" . $row['image'];

if (file_exists($imagePath)) {
    unlink($imagePath); // delete image file
}

$sql = "DELETE FROM blogs WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header("Location: manage_blogs.php?msg=Blog Deleted Successfully");
} else {
    echo "Error: " . mysqli_error($conn);
}
