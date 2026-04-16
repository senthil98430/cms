<?php include('../config/db.php'); 
if($_POST){
$name=$_POST['lab_name'];
$dir="../uploads/360/";
if(!is_dir($dir)){ mkdir($dir,0777,true); }
$file=$_FILES['image'];
$fname=time()."_".$file['name'];
$target=$dir.$fname;
move_uploaded_file($file['tmp_name'],$target);
$path="uploads/360/".$fname;
$stmt=$conn->prepare("INSERT INTO lab_360(lab_name,image_path) VALUES(?,?)");
$stmt->bind_param("ss",$name,$path);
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
<input class="form-control mb-2" name="lab_name" placeholder="Lab Name" required>
<input class="form-control mb-2" type="file" name="image" required>
<button class="btn btn-success">Save</button>
</form>

<?php include('../includes/footer.php'); ?>