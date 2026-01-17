<?php
session_start();
// include('header.php');
// include('navbar.php');

// Admin info
$admin_name = $_SESSION['admin_name'] ?? 'Admin Name';
$admin_email = $_SESSION['admin_email'] ?? 'admin@example.com';
?>

<style>
.welcome-box {
    background: url('uploads/admin-bg.jpg') no-repeat center center/cover;
    background-size: fixe;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    text-align: center;
}
.welcome-box-inner {
    background: rgba(0,0,0,0.7);
    padding: 50px;
    border-radius: 15px;
    max-width: 600px;
    width: 100%;
}
.welcome-box-inner h1 {
    font-size: 3rem;
    margin-bottom: 15px;
}
.welcome-box-inner p {
    font-size: 1.2rem;
    margin-bottom: 10px;
}
.btn-custom {
    background-color: #ffb400;
    color: #000;
    font-weight: bold;
    padding: 10px 25px;
    border-radius: 30px;
    text-decoration: none;
    transition: 0.3s;
}
.btn-custom:hover {
    background-color: #ffa500;
    color: #fff;
}
</style>

<div class="content">
    <div class="container-xxl py-4">
        <div class="row">
            <!-- Main content area -->
            <div class="col-12">
                <div class="welcome-box">
                    <div class="welcome-box-inner">
                        <h1>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</h1>
                        <p>Email: <?php echo htmlspecialchars($admin_email); ?></p>
                        <p>Manage your hotel booking system from here.</p>
                        <a href="../login.php" class="btn btn-custom">Go to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

