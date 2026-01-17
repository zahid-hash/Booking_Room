<?php
include('header.php');
include('sidebar.php');
include('navbar.php');
include('../db.php');

// Rooms aur Users ka data join karte hain
$sql = "SELECT b.id, b.booking_date, b.status, 
               r.room_name, r.image, r.price, 
               u.name as customer_name, u.email as customer_email
        FROM bookings b
        JOIN rooms r ON b.room_id = r.id
        JOIN users u ON b.user_id = u.id
        ORDER BY b.booking_date DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container my-5">
    <h2 class="text-center mb-4">All Bookings</h2>

    <!-- ✅ Alerts -->
    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'status_updated'): ?>
            <div class="alert alert-success">✅ Booking status updated successfully.</div>
        <?php elseif ($_GET['msg'] == 'error'): ?>
            <div class="alert alert-danger">❌ Something went wrong, please try again.</div>
        <?php elseif ($_GET['msg'] == 'invalid'): ?>
            <div class="alert alert-warning">⚠️ Invalid request.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="card shadow-lg p-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Booking ID</th>
                        <th>Room</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['room_name']; ?></td>
                            <td>
                                <img src="../uploads/<?php echo $row['image']; ?>" width="80" class="rounded shadow-sm">
                            </td>
                            <td>
                                <span class="fw-bold text-success">$<?php echo $row['price']; ?></span>
                            </td>
                            <td><?php echo $row['customer_name']; ?></td>
                            <td><?php echo $row['customer_email']; ?></td>
                            <td><?php echo $row['booking_date']; ?></td>
                            <td>
                                <form method="POST" action="update_status.php" class="d-inline">
                                    <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="Pending"  <?php if ($row['status'] == "Pending") echo "selected"; ?>>Pending</option>
                                        <option value="Approved" <?php if ($row['status'] == "Approved") echo "selected"; ?>>Approved</option>
                                        <option value="Canceled" <?php if ($row['status'] == "Canceled") echo "selected"; ?>>Canceled</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include('footer.php');
?>
