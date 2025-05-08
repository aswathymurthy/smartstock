<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();
 

// Getting the photo ID to unlink from the folder (main service)
$statement = $pdo->prepare("SELECT * FROM tbl_services_categories WHERE id=?");
$statement->execute(array($_REQUEST['id']));
$service = $statement->fetch(PDO::FETCH_ASSOC);

    $image = $category['image'];
    if (!empty($image)) {
        $file_path = realpath('../media/category/' . $image);
        if (strpos($file_path, realpath('../media/category/')) === 0 && file_exists($file_path)) {
            unlink($file_path);
        }
    }

// Finally, delete the main service record
$statement_service = $pdo->prepare("DELETE FROM tbl_services_categories WHERE id=?");
$statement_service->execute([$_REQUEST['id']]);

$_SESSION['status'] = "Data deleted successfully!";
$_SESSION['status_code'] = "success";
header('Location:category');
exit;
?>
