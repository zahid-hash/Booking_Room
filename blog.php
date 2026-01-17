<?php
include('header.php');
// include('navbar.php');
include('db.php');

// Blogs ka data DB se laao
$sql = "SELECT * FROM blogs ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!--================ Latest Blog Area  =================-->
<section class="latest_blog_area section_gap">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Latest Posts from Blog</h2>
            <p>Stay updated with our latest news and updates.</p>
        </div>
        <div class="row mb_30">
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="single-recent-blog-post">
                            <div class="thumb">
                                <img class="img-fluid" src="uploads/blogs/<?php echo $row['image']; ?>" alt="post">
                            </div>
                            <div class="details">
                                <a href="#">
                                    <h4 class="sec_h4"><?php echo $row['title']; ?></h4>
                                </a>
                                <p><?php echo substr($row['description'], 0, 100); ?>...</p>
                                <h6 class="date title_color">
                                    <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                                </h6>
                            </div>	
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p class="text-center">No blogs available yet.</p>
            <?php } ?>
        </div>
    </div>
</section>
<!--================ Recent Area  =================-->

