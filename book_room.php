<?php
session_start();
include('db.php');

// Agar user login nahi hai to login page pe bhej do
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $room_id    = intval($_GET['id']);
    $user_id    = $_SESSION['user_id'];
    $user_name  = $_SESSION['user_name'];
    // $user_email = $_SESSION['user_email'];

    // ✅ Agar tumhare table me checkin_date/checkout_date hain
    $checkin_date  = date("Y-m-d");
    $checkout_date = date("Y-m-d", strtotime("+1 day"));

    $sql = "INSERT INTO bookings (user_id, user_name, room_id, checkin_date, checkout_date, status)
        VALUES ('$user_id', '$user_name','$room_id', '$checkin_date', '$checkout_date', 'pending')";

    if (mysqli_query($conn, $sql)) {
        mysqli_query($conn, "UPDATE rooms SET status='booked' WHERE id='$room_id'");
        echo "✅ Room booked successfully!";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }
} else {
    echo "⚠ Invalid request!";
}
