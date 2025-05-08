<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();

// Handle form submission
if (isset($_POST['form1'])) {
    $valid = 1;
    $path = $_FILES["photo"]['name'];
    $path_tmp = $_FILES["photo"]['tmp_name'];

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $_SESSION['status'] = "You must have to upload jpg, jpeg, gif or png file";
            $_SESSION['status_code'] = "warning";
            header('location: testimonial');
            exit;
        }
    }

    if ($valid == 1) {
       
        $statement = $pdo->prepare("INSERT INTO tbl_testimonial(photo,name,designation,comment) VALUES (?, ?, ?, ?)");
		// Replace with the actual title and description values from the form
		$statement->execute(array('',$_POST['name'],$_POST['designation'],$_POST['comment']));

		// getting auto increment id for photo renaming
		$ai_id = $pdo->lastInsertId();
		
		$final_name = 'testimonial-' . $ai_id . '.' . $ext;
		move_uploaded_file($path_tmp, '../media/testimonial/' . $final_name);

		$statement = $pdo->prepare("UPDATE tbl_testimonial SET photo = ? WHERE id = ?");
        $statement->execute(array($final_name, $ai_id));
        
        $_SESSION['status'] = "Testimonial added successfully";
        $_SESSION['status_code'] = "success";
        header('location: testimonial');
        exit;
    }
}
?>
