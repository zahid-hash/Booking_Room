<?php
include('header.php');
include('sidebar.php');
include('navbar.php');
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Add New Blog</h2>

    <div class="card shadow-lg p-4">
        <form method="POST" enctype="multipart/form-data" action="save_blog.php">
            <div class="mb-3">
                <label class="form-label">Blog Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="5" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Blog Image</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Add Blog</button>
            <a href="manage_blogs.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include('footer.php'); ?>
