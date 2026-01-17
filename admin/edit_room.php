<?php
include('../db.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: all_rooms.php?msg=invalid");
    exit;
}

// Fetch current room data
$res = mysqli_query($conn, "SELECT * FROM rooms WHERE id = $id");
if (!$res || mysqli_num_rows($res) == 0) {
    die("Room not found");
}
$room = mysqli_fetch_assoc($res);

// Handle POST update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_name = mysqli_real_escape_string($conn, $_POST['room_name']);
    $room_type = mysqli_real_escape_string($conn, $_POST['room_type']);
    $price     = floatval($_POST['price']);
    $status    = mysqli_real_escape_string($conn, $_POST['status']);

    // Image handling
    $newImage = $room['image'];
    if (!empty($_FILES['image']['name'])) {
        $filename = basename($_FILES['image']['name']);
        $filename = preg_replace("/[^A-Za-z0-9\._-]/", "_", $filename);
        $targetDir = "../uploads/";
        $target = $targetDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            if (!empty($room['image']) && file_exists($targetDir . $room['image']) && $room['image'] !== $filename) {
                @unlink($targetDir . $room['image']);
            }
            $newImage = $filename;
        }
    }

    $sql = "UPDATE rooms SET room_name='$room_name', room_type='$room_type', price='$price', image='$newImage', status='$status' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: all_rooms.php?msg=updated");
        exit;
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<?php
include('header.php');
include('sidebar.php');
include('navbar.php');
?>

<div class="container my-5">
    <h2 class="mb-4">Edit Room</h2>
    <?php if (isset($msg)) echo "<div class='alert alert-danger'>$msg</div>"; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Room Name</label>
                <input type="text" name="room_name" class="form-control" value="<?php echo htmlspecialchars($room['room_name']); ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Room Type</label>
                <select name="room_type" class="form-control" required>
                    <option value="Single" <?php if ($room['room_type']=='Single') echo 'selected'; ?>>Single</option>
                    <option value="Double" <?php if ($room['room_type']=='Double') echo 'selected'; ?>>Double</option>
                    <option value="Suite"  <?php if ($room['room_type']=='Suite')  echo 'selected'; ?>>Suite</option>
                    <option value="Deluxe" <?php if ($room['room_type']=='Deluxe') echo 'selected'; ?>>Deluxe</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Price (per night)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($room['price']); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Current Image</label><br>
                <?php if (!empty($room['image']) && file_exists('../uploads/' . $room['image'])) { ?>
                    <img src="../uploads/<?php echo $room['image']; ?>" alt="room" style="width:200px; height:auto; object-fit:cover; border:1px solid #ddd; padding:4px;">
                <?php } else { ?>
                    <div class="p-3 border text-muted">No image</div>
                <?php } ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Change Image (optional)</label>
                <input type="file" name="image" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="available" <?php if ($room['status']=='available') echo 'selected'; ?>>Available</option>
                    <option value="booked" <?php if ($room['status']=='booked') echo 'selected'; ?>>Booked</option>
                </select>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Update Room</button>
            <a href="all_rooms.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include('footer.php'); ?>
