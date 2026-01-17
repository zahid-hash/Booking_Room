<?php
include('header.php');
include('sidebar.php');
include('navbar.php');
include('../db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Rooms</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <h2 class="mb-3">All Rooms</h2>

    <!-- Alert Messages -->
    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success">✅ Your room is deleted successfully.</div>
        <?php elseif ($_GET['msg'] == 'updated'): ?>
            <div class="alert alert-success">✅ Your room is successfully updated.</div>
        <?php elseif ($_GET['msg'] == 'error'): ?>
            <div class="alert alert-danger">❌ Something went wrong, please try again.</div>
        <?php elseif ($_GET['msg'] == 'invalid'): ?>
            <div class="alert alert-warning">⚠️ Invalid room ID.</div>
        <?php endif; ?>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <tr>
            <th>ID</th>
            <th>Room Name</th>
            <th>Type</th>
            <th>Price</th>
            <th>Image</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM rooms");
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['room_name']; ?></td>
                    <td><?php echo $row['room_type']; ?></td>
                    <td>$<?php echo $row['price']; ?></td>
                    <td><img src="../uploads/<?php echo $row['image']; ?>" width="80"></td>
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td>
                        <a href="edit_room.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete_room.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this room?');">Delete</a>
                    </td>
                </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='7' class='text-center'>No rooms found</td></tr>";
        }
        ?>
    </table>

</body>
</html>

<?php
include('footer.php');
?>
