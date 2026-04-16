<?php include('../config/db.php'); ?>
<?php 
$page_title = "Labs";
include('../includes/header.php'); 
?>


<?php include('../includes/footer.php'); ?>
<!DOCTYPE html>
<html>
<head>
<title>Labs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Our Labs</h2>
<div class="row">
<?php $res=$conn->query("SELECT * FROM lab_360");
while($r=$res->fetch_assoc()): ?>
<div class="col-md-4">
<div class="card mb-4 shadow">
<img src="../<?= $r['image_path'] ?>" class="card-img-top">
<div class="card-body">
<h5><?= $r['lab_name'] ?></h5>
<a href="lab360-view.php?id=<?= $r['id'] ?>" class="btn btn-dark">View 360</a>
</div>
</div>
</div>
<?php endwhile; ?>
</div>
</div>
</body>
</html>