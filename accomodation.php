<?php
include('db.php');
include('header.php');
// include('navbar.php');

// Fetch all available rooms
$sql = "SELECT * FROM rooms WHERE status='available'";
$result = mysqli_query($conn, $sql);
?>

<!--================ Accomodation Area  =================-->
<section class="accomodation_area section_gap">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Hotel Accommodation</h2>
            <p>Choose the best rooms according to your need.</p>
        </div>
        <div class="row mb_30">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-lg-3 col-sm-6 mb-4">
                    <div class="accomodation_item text-center">
                        <div class="hotel_img">
                            <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['room_name']; ?>" style="height:200px; width:100%; object-fit:cover;">
                            <a href="book_room.php?id=<?php echo $row['id']; ?>" class="btn theme_btn button_hover">Book Now</a>
                        </div>
                        <a href="#">
                            <h4 class="sec_h4"><?php echo $row['room_name']; ?></h4>
                        </a>
                        <h5>$<?php echo $row['price']; ?><small>/night</small></h5>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
