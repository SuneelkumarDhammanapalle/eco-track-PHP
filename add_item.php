<?php 
include 'db.php'; 
include 'layout.php'; 
showHeader("Add Item"); 

if(isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $uid = $_SESSION['user_id'];

    $sql = "INSERT INTO items (title, category, status, user_id) 
            VALUES ('$title', '$category', 'Available', '$uid')";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: dashboard.php?msg=added");
        exit();
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm p-4 border-0">
            <h3 class="fw-bold mb-4 text-success">List New Item</h3>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Item Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="Tools">Tools</option>
                        <option value="Garden">Garden</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Kitchen">Kitchen</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn btn-success w-100">Post Item</button>
            </form>
        </div>
    </div>
</div>
<?php showFooter(); ?>