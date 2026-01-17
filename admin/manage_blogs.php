<?php
include('header.php');
include('sidebar.php');
include('navbar.php');
include('../db.php');

// Blog data fetch
$sql = "SELECT * FROM blogs ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Manage Blogs</h2>

    <div class="mb-3 text-end">
        <a href="add_blog.php" class="btn btn-primary">+ Add New Blog</a>
    </div>

    <div class="card shadow-lg p-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['title']; ?></td>
                            <td><img src="../uploads/blogs/<?php echo $row['image']; ?>" width="80"></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td>
                                <a href="edit_blog.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="delete_blog.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this blog?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
