<?php
$servername = "localhost";   // agar hosting par ho to host ka naam aayega
$username   = "root";        // default local server user
$password   = "";            // XAMPP/WAMP me mostly khali hota hai
$dbname     = "hotel_db";    // jo database tumne banaya tha

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
