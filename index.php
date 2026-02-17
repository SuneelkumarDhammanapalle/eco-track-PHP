<?php 
include 'db.php'; 
include 'layout.php'; 
showHeader("Home"); 

$my_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$query = "SELECT items.*, users.location FROM items 
          JOIN users ON items.user_id = users.id 
          WHERE items.status != 'Lent' AND items.user_id != $my_id 
          AND (items.title LIKE '%$search%' OR items.category LIKE '%$search%') 
          ORDER BY items.id DESC";
$res = mysqli_query($conn, $query);
?>

<div class="row">
    <?php while($row = mysqli_fetch_assoc($res)): 
        $isPending = ($row['status'] == 'Pending');
        $amIBorrower = ($my_id > 0 && $my_id == $row['borrower_id']);
    ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body text-center d-flex flex-column">
                <h5 class="fw-bold text-dark"><?php echo $row['title']; ?></h5>
                <p class="mb-2"><span class="badge bg-info"><?php echo $row['category']; ?></span></p>
                <p class="text-muted small">📍 <?php echo $row['location']; ?></p>
                
                <div class="mt-auto pt-3 border-top">
                    <?php if($my_id > 0): ?>
                        <?php if($isPending && $amIBorrower): ?>
                            <button class="btn btn-secondary w-100 disabled">✅ Request Sent</button>
                        <?php elseif($isPending): ?>
                            <button class="btn btn-light w-100 disabled">⏳ Someone else requested</button>
                        <?php else: ?>
                            <a href="borrow.php?id=<?php echo $row['id']; ?>" class="btn btn-success w-100">Request to Borrow</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-primary w-100">Login to Borrow</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php showFooter(); ?>