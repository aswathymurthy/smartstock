<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();

error_reporting(E_ALL); // Report all PHP errors
ini_set('display_errors', 1); // Display errors
ini_set('display_startup_errors', 1);


if(isset($_POST['form1'])) {
    $valid = 1;
    
    $path = $_FILES['image']['name'];
    $path_tmp = $_FILES['image']['tmp_name'];

    

    
    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if (!in_array($ext, ['jpg', 'png', 'jpeg', 'gif', 'jfif'])) {
            $valid = 0;
            $_SESSION['status'] = "You must upload a jpg, jpeg, gif, or png file";
            $_SESSION['status_code'] = "warning";
            header('Location: blog');
            exit();
        }
    } else {
    	$valid = 0;
        $_SESSION['status'] ="You must have to select a photo";
        $_SESSION['status_code'] ="warning";
        header('location:category');   
    }

    if($valid == 1) {

        // getting auto increment id
		
        $date = date("Y-m-d H:i:s");

        if ($path != '') {  
            $statement = $pdo->prepare("INSERT INTO tbl_services_categories (name, description, image) VALUES (?, ?, ?)");
            $statement->execute(array($_POST['name'], $_POST['description'], ''));

            $ai_id = $pdo->lastInsertId();
	
		    // Rename the file with the new ID
            $final_name = 'BLOG-' . $ai_id . '.' . $ext;
            move_uploaded_file($path_tmp, '../media/category/' . $final_name);
        
            // Update the image column with the correct filename
            $statement = $pdo->prepare("UPDATE tbl_services_categories SET image = ? WHERE id = ?");
            $statement->execute(array($final_name, $ai_id));
        } 
        else {  
                // When no photo will be selected
                $statement = $pdo->prepare("INSERT INTO tbl_services_categories (name, description,image) VALUES (?,?,?,?)");
                $statement->execute(array($_POST['name'], $_POST['description'],''));
        }

        $_SESSION['status'] = "Data added successfully!";
        $_SESSION['status_code'] = "success";
        header('Location: category');
        exit();
    }
}
?>

      