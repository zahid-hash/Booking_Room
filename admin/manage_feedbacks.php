<?php
include('header.php');
include('sidebar.php');
include('navbar.php');
include('../db.php'); // Admin folder me DB

// Fetch all feedbacks
$sql = "SELECT f.id, f.feedback, f.rating, f.created_at, 
               u.name AS customer_name, r.room_name
        FROM feedbacks f
        JOIN users u ON f.user_id = u.id
        JOIN rooms r ON f.room_id = r.id
        ORDER BY f.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container my-5">
    <h2 class="text-center mb-4">All Feedbacks</h2>
    <div class="card shadow-lg p-3">
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Room</th>
                    <th>Feedback</th>
                    <th>Rating</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['customer_name']; ?></td>
                        <td><?php echo $row['room_name']; ?></td>
                        <td><?php echo $row['feedback']; ?></td>
                        <td>
                            <?php 
                            for($i=1; $i<=$row['rating']; $i++) echo "⭐";
                            ?>
                        </td>
                        <td><?php echo $row['created_at']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include('footer.php');
?>
