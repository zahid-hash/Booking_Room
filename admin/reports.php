<?php
include('header.php');
include('sidebar.php');
include('navbar.php');
include('../db.php');
// session_start();
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('Location: ../login.php'); exit; }

// Totals
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total_users FROM users"))['total_users'];
$total_rooms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total_rooms FROM rooms"))['total_rooms'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total_bookings FROM bookings"))['total_bookings'];

// Status counts
$status_res = mysqli_query($conn, "SELECT status, COUNT(*) AS cnt FROM bookings GROUP BY status");
$status_data = [];
while ($r = mysqli_fetch_assoc($status_res)) $status_data[$r['status']] = (int)$r['cnt'];

// Last 7 days bookings
$days_res = mysqli_query($conn, "SELECT DATE(booking_date) AS day, COUNT(*) AS cnt
    FROM bookings
    WHERE booking_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY day
    ORDER BY day");
$days = []; $counts = [];
$start = new DateTime(); $start->sub(new DateInterval('P6D'));
for ($d = clone $start; $d <= new DateTime(); $d->add(new DateInterval('P1D'))) {
    $days[] = $d->format('Y-m-d');
    $counts[$d->format('Y-m-d')] = 0;
}
while ($r = mysqli_fetch_assoc($days_res)) $counts[$r['day']] = (int)$r['cnt'];
$day_labels = array_keys($counts);
$day_values = array_values($counts);

// Monthly revenue
$rev_res = mysqli_query($conn, "SELECT DATE_FORMAT(b.booking_date, '%Y-%m') AS month, SUM(r.price) AS revenue
    FROM bookings b JOIN rooms r ON b.room_id=r.id
    GROUP BY month ORDER BY month DESC LIMIT 12");
$months = []; $revenues = [];
while ($r = mysqli_fetch_assoc($rev_res)) { $months[] = $r['month']; $revenues[] = (float)$r['revenue']; }
$months = array_reverse($months); $revenues = array_reverse($revenues);
?>
<div class="container my-5">
  <h2 class="mb-4 text-center">Admin Reports</h2>

  <div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card p-3 text-center shadow-sm">
      <h5>Total Users</h5><h3><?php echo $total_users; ?></h3></div></div>
    <div class="col-md-4"><div class="card p-3 text-center shadow-sm">
      <h5>Total Rooms</h5><h3><?php echo $total_rooms; ?></h3></div></div>
    <div class="col-md-4"><div class="card p-3 text-center shadow-sm">
      <h5>Total Bookings</h5><h3><?php echo $total_bookings; ?></h3></div></div>
  </div>

  <div class="card shadow-sm p-3 mb-4">
    <h5>Booking Status</h5>
    <div class="row">
      <?php foreach (['pending','confirmed','approved','canceled','booked'] as $s): 
        $cnt = $status_data[$s] ?? 0;
      ?>
        <div class="col-auto me-2">
          <div class="badge bg-secondary p-2"><?php echo ucfirst($s); ?>: <?php echo $cnt; ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="card p-3 shadow-sm mb-4">
        <h6>Bookings (last 7 days)</h6>
        <canvas id="chartDays"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3 shadow-sm mb-4">
        <h6>Monthly Revenue (last 12 months)</h6>
        <canvas id="chartRevenue"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const dayLabels = <?php echo json_encode($day_labels); ?>;
const dayData   = <?php echo json_encode($day_values); ?>;
const months    = <?php echo json_encode($months); ?>;
const revenue   = <?php echo json_encode($revenues); ?>;

new Chart(document.getElementById('chartDays'), {
  type: 'bar',
  data: { labels: dayLabels, datasets: [{ label: 'Bookings', data: dayData, tension:0.3 }] },
  options: { responsive:true, plugins:{ legend:{display:false} } }
});
new Chart(document.getElementById('chartRevenue'), {
  type: 'line',
  data: { labels: months, datasets: [{ label: 'Revenue', data: revenue, fill:true, tension:0.3 }] },
  options: { responsive:true, plugins:{ legend:{display:false} } }
});
</script>
<?php include('footer.php'); ?>
