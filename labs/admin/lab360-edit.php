<?php include('../config/db.php'); 
$id=intval($_GET['id']);
$data=$conn->query("SELECT * FROM lab_360 WHERE id=$id")->fetch_assoc();
if($_POST){
$name=$_POST['lab_name'];
if($_FILES['image']['name']){
$file=$_FILES['image'];
$fname=time()."_".$file['name'];
move_uploaded_file($file['tmp_name'],"../uploads/360/".$fname);
$path="uploads/360/".$fname;
$stmt=$conn->prepare("UPDATE lab_360 SET lab_name=?,image_path=? WHERE id=?");
$stmt->bind_param("ssi",$name,$path,$id);
}else{
$stmt=$conn->prepare("UPDATE lab_360 SET lab_name=? WHERE id=?");
$stmt->bind_param("si",$name,$id);
}
$stmt->execute();
header("Location: lab360-list.php");
}
?>
<?php 
$page_title = "Labs";
include('../includes/header.php'); 
?>

<h3>Our Labs</h3>

<form method="POST" enctype="multipart/form-data">
<input class="form-control mb-2" name="lab_name" value="<?= $data['lab_name'] ?>">
<img src="../<?= $data['image_path'] ?>" width="200" class="mb-2">
<input class="form-control mb-2" type="file" name="image">
<button class="btn btn-primary">Update</button>
</form>

<?php include('../includes/footer.php'); ?>