<?php
include('includes/header.php');
include('includes/navbar.php');
include('includes/sidebar.php');
include('inc/config.php'); // Ensure PDO connection is set

if (isset($_POST['form1'])) {
    $valid = 1;

    $path = $_FILES['image']['name'];
    $path_tmp = $_FILES['image']['tmp_name'];

    if (!empty($path)) {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed_extensions)) {
            $valid = 0;
            $_SESSION['status'] = "Upload only jpg, jpeg, png, or gif files for the image.";
            $_SESSION['status_code'] = "warning";
        }
    } else {
        $valid = 0;
        $_SESSION['status'] = "Please upload a main image.";
        $_SESSION['status_code'] = "warning";
    }

    if ($valid == 1) {
        $newfilename = 'services-' . uniqid() . '.' . $ext;
        move_uploaded_file($path_tmp, '../media/services/services_images/' . $newfilename);

        // Insert into tbl_services
        $stmt = $pdo->prepare("INSERT INTO tbl_services (category_id, title, description, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_POST['category_id'],
            $_POST['title'],
            $_POST['description'],
            $newfilename
        ]);

        $services_id = $pdo->lastInsertId();

        // Handle multiple service images (optional)
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['name'] as $key => $image_name) {
                $image_tmp = $_FILES['images']['tmp_name'][$key];

                if (!empty($image_name)) {
                    $img_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
                    if (in_array($img_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                        $final_image_name = 'servicesimg-' . uniqid() . '.' . $img_ext;
                        move_uploaded_file($image_tmp, "../media/services/services_images/" . $final_image_name);

                    }
                }
            }
        }

        $_SESSION['status'] = "Service added successfully!";
        $_SESSION['status_code'] = "success";
        header("Location: services.php");
        exit();
    }
}

// Fetch categories
$categories = $pdo->query("SELECT * FROM tbl_services_categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- HTML Content -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Add New Service</h1>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="card-body">

                            <div class="form-group">
                                <label>Category</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= htmlspecialchars($cat['id']) ?>">
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Service Name</label>
                                <input type="text" class="form-control" name="title" placeholder="Enter Service Name" required>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" name="description" rows="5" required></textarea>
                            </div>

                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="image" accept="image/*" class="form-control" required>
                            </div>

                          

                        </div>

                        <div class="card-footer">
                            <button type="submit" name="form1" class="btn btn-primary float-right">Add Service</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('includes/footer.php'); ?>
