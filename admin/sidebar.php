<!-- Sidebar Start -->
<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">
        <a href="index.php" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary"><i class="fa fa-hotel me-2"></i>Hotel Admin</h3>
        </a>
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <img class="rounded-circle" src="../uploads/admin.png" alt="" style="width: 40px; height: 40px;">
                <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
            </div>
            <div class="ms-3">
                <h6 class="mb-0"><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></h6>
                <span><?php echo $_SESSION['role'] ?? 'Role'; ?></span>
            </div>
        </div>

        <div class="navbar-nav w-100">
            <a href="index.php" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>

            <!-- Rooms -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fa fa-bed me-2"></i>Rooms
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="all_rooms.php" class="dropdown-item">All Rooms</a>
                    <a href="rooms.php" class="dropdown-item">Add New Room</a>
                </div>

            </div>

            <!-- Bookings -->
            <a href="all_bookings.php" class="nav-item nav-link"><i class="fa fa-book me-2"></i>Bookings</a>

            <!-- Users -->
            <div class="nav-item">
                <a href="users.php" class="nav-link">
                    <i class="fa fa-users me-2"></i>Users
                </a>
            </div>

            <!-- Blogs -->
            <a href="manage_blogs.php" class="nav-item nav-link">
                <i class="fa fa-blog me-2"></i>Blogs
            </a>

            <!-- Clients Feedback -->
            <a href="manage_feedbacks.php" class="nav-item nav-link">
                <i class="fa fa-users me-2"></i>Cli_Feedback
            </a>
            


            <!-- Reports -->
            <a href="reports.php" class="nav-item nav-link"><i class="fa fa-chart-line me-2"></i>Reports</a>

            <!-- Settings -->
            <a href="settings.php" class="nav-item nav-link"><i class="fa fa-cog me-2"></i>Settings</a>

            <!-- Logout -->
            <a href="logout.php" class="nav-item nav-link text-danger"><i class="fa fa-sign-out-alt me-2"></i>Logout</a>
        </div>
    </nav>
</div>
<!-- Sidebar End -->