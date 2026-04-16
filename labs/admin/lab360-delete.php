<?php include('../config/db.php');
$id=intval($_GET['id']);
$conn->query("DELETE FROM lab_360 WHERE id=$id");
header("Location: lab360-list.php"); ?>