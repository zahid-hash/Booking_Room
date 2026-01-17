<?php
include('db.php'); // DB connection

// Latest 5 feedbacks fetch karo
$sql = "SELECT f.feedback, f.rating, u.name, r.image
        FROM feedbacks f
        JOIN users u ON f.user_id = u.id
        JOIN rooms r ON f.room_id = r.id
        ORDER BY f.created_at DESC
        LIMIT 5";
$result = mysqli_query($conn, $sql);
?>

<!--================ Testimonial Area =================-->
<section class="testimonial_area section_gap">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Testimonial from our Clients</h2>
            <p>Our clients love our service. Here’s what they say!</p>
        </div>
        <div class="testimonial_slider owl-carousel">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="media testimonial_item">
                    <img class="rounded-circle" src="uploads/<?php echo $row['image']; ?>" alt="Client Image">
                    <div class="media-body">
                        <p><?php echo $row['feedback']; ?></p>
                        <a href="#">
                            <h4 class="sec_h4"><?php echo $row['name']; ?></h4>
                        </a>
                        <div class="star">
                            <?php
                            for ($i = 1; $i <= $row['rating']; $i++) {
                                echo '<a href="#"><i class="fa fa-star"></i></a>';
                            }
                            for ($i = $row['rating'] + 1; $i <= 5; $i++) {
                                echo '<a href="#"><i class="fa fa-star-o"></i></a>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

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
<!--================ Testimonial Area =================-->