<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();
// Check if the user is logged in or not

// Getting photo ID to unlink from folder
$statement = $pdo->prepare("SELECT * FROM tbl_testimonial WHERE id=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);							
foreach ($result as $row) {
	$image = $row['image'];
}

// Unlink the photo
if($image!='') {
	unlink('../media/testimonial/'.$image);	
}

$statement = $pdo->prepare("DELETE FROM tbl_testimonial WHERE id=?");
$statement->execute(array($_REQUEST['id']));

$_SESSION['status'] ="Data deleted successfully!";
$_SESSION['status_code'] ="success";
header('Location: testimonial');
?>