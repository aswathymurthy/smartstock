<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();


if(isset($_POST['form1'])) {
    $valid = 1;

    if($valid == 1) {

        // updating the database
        $statement = $pdo->prepare("UPDATE tbl_details SET name=?,address=?,email=?,phone=?,phone2=?,whatsapp=?,map=? WHERE id=1");
        $statement->execute(array($_POST['name'],$_POST['address'],$_POST['email'],$_POST['phone'],$_POST['phone2'],$_POST['whatsapp'],$_POST['map']));

        $_SESSION['status'] ="Updated successfully";
        $_SESSION['status_code'] ="success";
        header('Location: settings');
        
    }
}

?>