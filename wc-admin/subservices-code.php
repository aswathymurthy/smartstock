<?php
session_start();
include('inc/config.php'); // Your PDO database connection

if (isset($_POST['form1'])) {
    $valid = 1;

    // Get form data
    $title = $_POST['title'];
    $description = $_POST['description'];

    $path = $_FILES['image']['name'];
    $path_tmp = $_FILES['image']['tmp_name'];

    // Validate image
    if (!empty($path)) {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed_extensions)) {
            $valid = 0;
            $_SESSION['status'] = "Only jpg, jpeg, png, gif files are allowed.";
            $_SESSION['status_code'] = "warning";
        }
    } else {
        $valid = 0;
        $_SESSION['status'] = "Please select an image.";
        $_SESSION['status_code'] = "warning";
    }

    if ($valid == 1) {
        $newfilename = 'subservices-' . uniqid() . '.' . $ext;
        move_uploaded_file($path_tmp, '../media/subservices/' . $newfilename);

        // Insert subservice data into DB
        $stmt = $pdo->prepare("INSERT INTO tbl_subservices (title, description, image) VALUES (?, ?, ?)");
        $stmt->execute([
            $title,
            $description,
            $newfilename
        ]);

        $_SESSION['status'] = "Subservice added successfully!";
        $_SESSION['status_code'] = "success";
        header("Location: subservices.php");
        exit();
    } else {
        header("Location: subservices.php");
        exit();
    }
} else {
    $_SESSION['status'] = "Invalid Request!";
    $_SESSION['status_code'] = "error";
    header("Location: subservices.php");
    exit();
}
?>
