<?php
include('../db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = intval($_POST['booking_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    // Allowed statuses
    $allowed = ['Pending', 'Approved', 'Canceled'];

    if ($booking_id > 0 && in_array($status, $allowed)) {
        $sql = "UPDATE bookings SET status='$status' WHERE id=$booking_id";
        if (mysqli_query($conn, $sql)) {
            header("Location: all_bookings.php?msg=status_updated");
            exit;
        } else {
            header("Location: all_bookings.php?msg=error");
            exit;
        }
    } else {
        header("Location: all_bookings.php?msg=invalid");
        exit;
    }
} else {
    header("Location: all_bookings.php");
    exit;
}
