<?php
include('db.php');  // DB connection
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php"); // Agar login nahi hai, login page redirect
    exit;
}

$msg = '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $user_id = $_SESSION['user_id']; // Logged in user ID
    $room_id = intval($_POST['room_id']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);
    $rating = intval($_POST['rating']);

    if($room_id && $feedback && $rating){
        // Insert feedback into DB
        $sql = "INSERT INTO feedbacks (user_id, room_id, feedback, rating, created_at) 
                VALUES ($user_id, $room_id, '$feedback', $rating, NOW())";

        if(mysqli_query($conn, $sql)){
            $msg = "✅ Feedback submitted successfully!";
        } else {
            $msg = "❌ Error: " . mysqli_error($conn);
        }
    } else {
        $msg = "⚠️ Please fill all fields!";
    }
}

// Fetch rooms for dropdown
$rooms_result = mysqli_query($conn, "SELECT id, room_name FROM rooms WHERE status='available'");
?>


<!DOCTYPE html>
<html>

<head>
    <title>Submit Feedback</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="container mt-5">

    <h2>Submit Your Feedback</h2>

    <?php $rooms_result = mysqli_query($conn, "SELECT id, room_name FROM rooms WHERE status='available'");
    ?>

    <form method="POST" action="submit_feedback.php">
        <div class="mb-3">
            <label for="room" class="form-label">Select Room</label>
            <select name="room_id" id="room" class="form-select" required>
                <option value="">-- Select Room --</option>
                <?php while ($room = mysqli_fetch_assoc($rooms_result)) { ?>
                    <option value="<?php echo $room['id']; ?>"><?php echo $room['room_name']; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="feedback" class="form-label">Your Feedback</label>
            <textarea name="feedback" id="feedback" class="form-control" placeholder="Write your feedback..." required></textarea>
        </div>

        <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <select name="rating" id="rating" class="form-select" required>
                <option value="">-- Select Rating --</option>
                <option value="1">1 ⭐</option>
                <option value="2">2 ⭐⭐</option>
                <option value="3">3 ⭐⭐⭐</option>
                <option value="4">4 ⭐⭐⭐⭐</option>
                <option value="5">5 ⭐⭐⭐⭐⭐</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Submit Feedback</button>
    </form>

</body>

</html>