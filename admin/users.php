<?php
include('header.php');
include('sidebar.php');
include('navbar.php');
include('../db.php');

// Users ka data nikalna
$sql = "SELECT id, name, email, role, created_at FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container my-5">
    <h2 class="text-center mb-4">All Registered Users</h2>

    <div class="card shadow-lg p-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered Date</th>
                    </tr>

                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td>
                                <form method="POST" action="update_role.php">
                                    <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                                    <select name="role" onchange="this.form.submit()">
                                        <option value="customer" <?php if ($row['role'] == "customer") echo "selected"; ?>>Customer</option>
                                        <option value="admin" <?php if ($row['role'] == "admin") echo "selected"; ?>>Admin</option>
                                    </select>
                                </form>
                            </td>

                            <td><?php echo $row['created_at']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include('footer.php');
?>