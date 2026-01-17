<!--================Header Area =================-->
<header class="header_area">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <!-- Logo -->
            <a class="navbar-brand logo_h" href="index.php">
                <img src="./user/image/Logo.png" alt="Hotel Logo">
            </a>

            <!-- Mobile toggle -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" 
                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>

            <?php session_start(); ?>
            <div class="collapse navbar-collapse offset" id="navbarSupportedContent">
                <ul class="nav navbar-nav menu_nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="accomodation.php">Rooms</a></li>
                    <!-- <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li> -->
                    <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                    <!-- <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li> -->

                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <li class="nav-item"><a class="nav-link" href="my_bookings.php">My Bookings</a></li>
                        <li class="nav-item"><a class="nav-link">Welcome, <?php echo $_SESSION['user_name']; ?></a></li>
                        <li class="nav-item"><a class="nav-link btn btn-danger text-white" href="logout.php">Logout</a></li>
                    <?php } else { ?>
                        <li class="nav-item"><a class="nav-link btn btn-primary text-white mr-2" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-success text-white" href="register.php">Register</a></li>
                    <?php } ?>
                </ul>
            </div>
        </nav>
    </div>
</header>
<!--================Header Area =================-->
