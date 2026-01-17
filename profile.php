<?php
include('header.php');
include('navbar.php');
?>

<style>
  .welcome-section {
    background: url('uploads/hotel-bg.jpg') no-repeat center center/cover;
    min-height: 80vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    text-align: center;
  }
  .welcome-box {
    background: rgba(0, 0, 0, 0.6);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.5);
  }
  .welcome-box h1 {
    font-size: 3rem;
    font-weight: bold;
  }
  .welcome-box p {
    font-size: 1.2rem;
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

<section class="welcome-section">
  <div class="welcome-box">
    <h1>Welcome to HotelBooking</h1>
    <p>Experience comfort and luxury like never before.</p>
    <a href="login.php" class="btn btn-custom">Go to Home</a>
  </div>
</section>

<?php
include('footer.php');
?>
