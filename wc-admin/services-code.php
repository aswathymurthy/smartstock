<?php
include('inc/config.php'); // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = $_POST['category_id'] ?? '';
    $title = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';

    // Validate required fields
    if (empty($category_id) || empty($title) || empty($description)) {
        // Redirect or handle the error
        header("Location: services.php?error=Missing required fields");
        exit;
    }

    // Handle main image upload
    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image = $_FILES['image']['name'];
        $imageTmp = $_FILES['image']['tmp_name'];
        $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed_ext)) {
            $imageName = 'services-' . uniqid() . '.' . $ext;
            move_uploaded_file($imageTmp, '../media/services/image/' . $imageName);
        } else {
            header("Location: services.php?error=Invalid image format");
            exit;
        }
    } else {
        header("Location: services.php?error=Main image is required");
        exit;
    }

    // Insert into tbl_services
    $stmt = $pdo->prepare("INSERT INTO tbl_services (category_id, title, description, image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$category_id, $title, $description, $imageName]);

    $services_id = $pdo->lastInsertId();

    

    // Redirect on success
    header("Location: services.php?success=1");
    exit;
}
?>
