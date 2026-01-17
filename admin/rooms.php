<?php

include('header.php');
include('sidebar.php');
include('navbar.php');
include('../db.php');
// session_start()

// Add Room Form Submit
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $room_name = $_POST['room_name'] ?? '';
    $room_type = $_POST['room_type'] ?? '';
    $price     = $_POST['price'] ?? 0;
    $status    = $_POST['status'] ?? 'available';

    // Image upload
    $image = $_FILES['image']['name'];
    $target = "../uploads/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $sql = "INSERT INTO rooms (room_name, room_type, price, image, status) 
                VALUES ('$room_name', '$room_type', '$price', '$image', '$status')";
        if (mysqli_query($conn, $sql)) {
            $msg = "✅ Room added successfully!";
        } else {
            $msg = "❌ Error: " . mysqli_error($conn);
        }
    } else {
        $msg = "❌ Failed to upload image!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Room</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <h2 class="mb-3">Add New Room</h2>
    <?php if (isset($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

    <!-- Add Room Form -->
    <form method="POST" enctype="multipart/form-data" class="mb-4">
        <div class="row">
            <div class="col-md-3">
                <input type="text" name="room_name" class="form-control" placeholder="Room Name" required>
            </div>
            <div class="col-md-2">
                <select name="room_type" class="form-control" required>
                    <option value="Single">Single</option>
                    <option value="Double">Double</option>
                    <option value="Suite">Suite</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="price" class="form-control" placeholder="Price" required>
            </div>
            <div class="col-md-2">
                <input type="file" name="image" class="form-control" required>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-control" required>
                    <option value="available">Available</option>
                    <option value="booked">Booked</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary">Add</button>
            </div>
        </div>
    </form>

</body>
</html>
<?php
include('footer.php');
?>