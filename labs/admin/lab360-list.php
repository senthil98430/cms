<?php include('../config/db.php');  ?>
<?php 
$page_title = "Labs";
include('../includes/header.php'); 
?>

<h3>Our Labs</h3>
<h3 class="mb-3">Lab 360</h3>
<a href="lab360-add.php" class="btn btn-primary mb-3">Add Lab</a>
<table class="table table-bordered">
<tr><th>ID</th><th>Name</th><th>Preview</th><th>Action</th></tr>
<?php $res=$conn->query("SELECT * FROM lab_360");
while($r=$res->fetch_assoc()): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= htmlspecialchars($r['lab_name']) ?></td>
<td><img src="../<?= $r['image_path'] ?>" width="120"></td>
<td>
<a href="lab360-edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="lab360-delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>


<?php include('../includes/footer.php'); ?>