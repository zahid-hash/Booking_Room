<?php
include('header.php');
include('sidebar.php');
include('navbar.php');
include('../db.php');

$id = $_GET['id'];

// Fetch blog
$sql = "SELECT * FROM blogs WHERE id=$id";
$result = mysqli_query($conn, $sql);
$blog = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Agar nayi image upload hui
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../uploads/blogs/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        $update = "UPDATE blogs SET title='$title', description='$description', image='$image' WHERE id=$id";
    } else {
        $update = "UPDATE blogs SET title='$title', description='$description' WHERE id=$id";
    }

    if (mysqli_query($conn, $update)) {
        header("Location: manage_blogs.php?msg=Blog Updated Successfully");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="container my-5">
    <h2>Edit Blog</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="<?php echo $blog['title']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="5" required><?php echo $blog['description']; ?></textarea>
        </div>

        <div class="mb-3">
            <label>Current Image</label><br>
            <img src="../uploads/blogs/<?php echo $blog['image']; ?>" width="120">
        </div>

        <div class="mb-3">
            <label>Change Image (optional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Blog</button>
        <a href="manage_blogs.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
