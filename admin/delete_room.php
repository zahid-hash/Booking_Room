<?php
include('../db.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: all_rooms.php?msg=invalid");
    exit;
}

// Get image filename to delete from disk
$res = mysqli_query($conn, "SELECT image FROM rooms WHERE id = $id");
if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    $image = $row['image'];
    $imagePath = "../uploads/" . $image;
    if (!empty($image) && file_exists($imagePath)) {
        @unlink($imagePath);
    }
}

// Delete DB record
$sql = "DELETE FROM rooms WHERE id = $id";
if (mysqli_query($conn, $sql)) {
    header("Location: all_rooms.php?msg=deleted");
    exit;
} else {
    header("Location: all_rooms.php?msg=error");
    exit;
}
