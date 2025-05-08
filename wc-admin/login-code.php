<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();
$error_message='';


if(isset($_POST['form1'])) {
        
    if(empty($_POST['email']) || empty($_POST['password'])) {
        $error_message = 'Email and/or Password can not be empty<br>';
    } else {
		
		$email = strip_tags($_POST['email']);
		$password = strip_tags($_POST['password']);

    	$statement = $pdo->prepare("SELECT * FROM tbl_users WHERE email=? AND status=?");
    	$statement->execute(array($email,'Active'));
    	$total = $statement->rowCount();    
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);    
        if($total==0) {
            $_SESSION['status'] ="Email Address does not match";
            $_SESSION['status_code'] ="warning";
            header('Location: login');
        } else {       
            foreach($result as $row) { 
                $row_password = $row['password'];
            }
        
            if( $row_password != md5($password) ) {
                $_SESSION['status'] ="Password does not match";
                $_SESSION['status_code'] ="warning";
                header('Location: login');
            } else {       
                setcookie("user", $email, time()+(60 * 60 * 24 * 60), "/", NULL);
                header("location: index");
            }
        }
    }

    
}
?>