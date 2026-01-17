<?php
include('../db.php');  // database connection

if (isset($_POST['user_id']) && isset($_POST['role'])) {
    $user_id = $_POST['user_id'];
    $role = $_POST['role'];

    // Role update query
    $sql = "UPDATE users SET role = '$role' WHERE id = $user_id";

    if (mysqli_query($conn, $sql)) {
        // Wapis users page pe bhej do
        header("Location: users.php?msg=Role updated successfully");
        exit();
    } else {
        echo "Error updating role: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request!";
}
?>
