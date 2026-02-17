<?php 
include 'db.php'; 
include 'layout.php'; 
showHeader("Dashboard");

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$uid = $_SESSION['user_id'];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">My Items</h3>
    <a href="add_item.php" class="btn btn-success btn-sm">+ Add New</a>
</div>

<div class="card shadow-sm border-0">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th class="ps-3">Item</th>
                <th>Status</th>
                <th class="text-end pe-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM items WHERE user_id=$uid ORDER BY id DESC");
            
            if(mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    $status = $row['status'];
                    $badge = ($status == 'Available') ? 'bg-success' : 'bg-warning text-dark';
                    if($status == 'Lent') $badge = 'bg-danger';
                    
                    echo "<tr>
                        <td class='fw-bold ps-3'>{$row['title']}</td>
                        <td><span class='badge $badge'>$status</span></td>
                        <td class='text-end pe-3'>";
                            
                            if($status == 'Pending') {
                                // BOTH BUTTONS HERE
                                echo "<a href='accept_request.php?id={$row['id']}' class='btn btn-sm btn-primary me-1'>Accept</a>";
                                echo "<a href='deny_request.php?id={$row['id']}' class='btn btn-sm btn-outline-danger me-2' onclick='return confirm(\"Deny this request?\")'>Deny</a>";
                            } elseif($status == 'Lent') {
                                echo "<a href='return_item.php?id={$row['id']}' class='btn btn-sm btn-outline-success me-2'>Mark Returned</a>";
                            }

                            echo "<a href='dashboard.php?delete={$row['id']}' class='btn btn-sm btn-link text-muted text-decoration-none' onclick='return confirm(\"Delete item?\")'>Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='3' class='text-center py-4 text-muted'>You haven't added any items yet.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php showFooter(); ?>