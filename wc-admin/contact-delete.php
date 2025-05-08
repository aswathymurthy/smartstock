<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();


$statement = $pdo->prepare("DELETE FROM tbl_contact WHERE id=?");
$statement->execute(array($_REQUEST['id']));

$_SESSION['status'] ="Data deleted successfully!";
$_SESSION['status_code'] ="success";
header('Location: contact');
?>