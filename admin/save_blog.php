<?php
include('../db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Image Upload
    $image = $_FILES['image']['name'];
    $target = "../uploads/blogs/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $sql = "INSERT INTO blogs (title, description, image, created_at) 
                VALUES ('$title', '$description', '$image', NOW())";

        if (mysqli_query($conn, $sql)) {
            header("Location: manage_blogs.php?msg=Blog Added Successfully");
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Image upload failed!";
    }
} else {
    header("Location: add_blog.php");
    exit;
}
