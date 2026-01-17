<?php
session_start();
include('db.php');

// Agar user login na ho
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Bookings fetch karen user ke liye
$sql = "SELECT b.id AS booking_id, b.room_id, b.checkin_date, b.checkout_date, b.status, r.room_name, r.image
        FROM bookings b
        JOIN rooms r ON b.room_id = r.id
        WHERE b.user_id = '$user_id'
        ORDER BY b.booking_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <link rel="stylesheet" href="path/to/bootstrap.css"> <!-- apna correct path lagao -->
</head>
<body>
    <?php include('header.php'); ?>

    <div class="container my-5">
        <h2 class="mb-4">My Bookings</h2>

        <?php if(mysqli_num_rows($result) > 0) { ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Room Name</th>
                        <th>Image</th>
                        <th>Check-in Date</th>
                        <th>Check-out Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['booking_id']; ?></td>
                            <td><?php echo $row['room_name']; ?></td>
                            <td><img src="uploads/<?php echo $row['image']; ?>" width="80"></td>
                            <td><?php echo date('d M, Y', strtotime($row['checkin_date'])); ?></td>
                            <td><?php echo date('d M, Y', strtotime($row['checkout_date'])); ?></td>
                            <td><?php echo ucfirst($row['status']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p>You have no bookings yet.</p>
        <?php } ?>
    </div>

    <?php include('footer.php'); ?>
</body>
</html>
