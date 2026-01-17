<?php
include('header.php');
include('sidebar.php');
include('navbar.php');
include('../db.php');

$msg = '';
// load current
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1 LIMIT 1"));
if (!$row) {
  mysqli_query($conn, "INSERT INTO settings (id) VALUES (1)");
  $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1 LIMIT 1"));
}

// handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $site_name = mysqli_real_escape_string($conn, $_POST['site_name']);
  $contact_email = mysqli_real_escape_string($conn, $_POST['contact_email']);
  $contact_phone = mysqli_real_escape_string($conn, $_POST['contact_phone']);
  $currency = mysqli_real_escape_string($conn, $_POST['currency']);
  $timezone = mysqli_real_escape_string($conn, $_POST['timezone']);
  $allow_reg = isset($_POST['allow_registration']) ? 1 : 0;

  // logo upload (optional)
  if (!empty($_FILES['logo']['name'])) {
    $allowed = ['image/png','image/jpeg','image/jpg','image/webp'];
    if (in_array($_FILES['logo']['type'],$allowed) && $_FILES['logo']['size'] < 2*1024*1024) {
      $target = '../uploads/site_logo_'.time().basename($_FILES['logo']['name']);
      if (move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
        $logo_db = basename($target);
        // delete old if exists
        if (!empty($row['logo']) && file_exists('../uploads/'.$row['logo'])) unlink('../uploads/'.$row['logo']);
        mysqli_query($conn, "UPDATE settings SET logo='".mysqli_real_escape_string($conn,$logo_db)."' WHERE id=1");
      }
    } else {
      $msg = "Invalid logo file (jpeg/png/webp and <2MB).";
    }
  }

  // update settings
  $update = "UPDATE settings SET site_name='$site_name', contact_email='$contact_email', contact_phone='$contact_phone', currency='$currency', timezone='$timezone', allow_registration=$allow_reg WHERE id=1";
  if (mysqli_query($conn, $update)) {
    $msg = "Settings updated.";
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM settings WHERE id=1"));
  } else { $msg = "DB error: ".mysqli_error($conn); }
}
?>

<div class="container my-5">
  <h2 class="text-center mb-4">Site Settings</h2>
  <?php if($msg) echo "<div class='alert alert-info'>$msg</div>"; ?>
  <div class="card p-3 shadow-sm">
    <form method="POST" enctype="multipart/form-data">
      <div class="row">
        <div class="col-md-6 mb-3"><label>Site Name</label>
          <input name="site_name" class="form-control" value="<?php echo htmlspecialchars($row['site_name'] ?? ''); ?>"></div>
        <div class="col-md-6 mb-3"><label>Contact Email</label>
          <input name="contact_email" class="form-control" value="<?php echo htmlspecialchars($row['contact_email'] ?? ''); ?>"></div>
        <div class="col-md-4 mb-3"><label>Contact Phone</label>
          <input name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($row['contact_phone'] ?? ''); ?>"></div>
        <div class="col-md-4 mb-3"><label>Currency</label>
          <input name="currency" class="form-control" value="<?php echo htmlspecialchars($row['currency'] ?? '$'); ?>"></div>
        <div class="col-md-4 mb-3"><label>Timezone</label>
          <input name="timezone" class="form-control" value="<?php echo htmlspecialchars($row['timezone'] ?? 'Asia/Karachi'); ?>"></div>

        <div class="col-md-6 mb-3">
          <label>Website Logo (optional)</label>
          <?php if(!empty($row['logo'])): ?>
            <div class="mb-2"><img src="../uploads/<?php echo $row['logo']; ?>" style="height:60px;"></div>
          <?php endif; ?>
          <input type="file" name="logo" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
          <label>Allow Registration</label><br>
          <input type="checkbox" name="allow_registration" value="1" <?php if(!empty($row['allow_registration'])) echo 'checked'; ?>>
        </div>

      </div>
      <button class="btn btn-primary">Save Settings</button>
    </form>
  </div>

  <div class="card p-3 mt-4">
    <h5>Admin Password (Change)</h5>
    <form method="POST" action="change_password.php">
      <div class="row">
        <div class="col-md-4"><input type="password" name="current_password" class="form-control" placeholder="Current password" required></div>
        <div class="col-md-4"><input type="password" name="new_password" class="form-control" placeholder="New password" required></div>
        <div class="col-md-4"><input type="password" name="confirm_password" class="form-control" placeholder="Confirm new" required></div>
      </div>
      <button class="btn btn-warning mt-3">Change Password</button>
    </form>
  </div>
</div>

<?php include('footer.php'); ?>
