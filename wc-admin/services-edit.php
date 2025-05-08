<?php
include('includes/header.php');
include('includes/navbar.php');
include('includes/sidebar.php');
include('inc/config.php');

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch service
    $statement = $pdo->prepare("SELECT * FROM tbl_services WHERE id = ?");
    $statement->execute([$id]);
    $services = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$services) {
        $_SESSION['status'] = "Service not found!";
        $_SESSION['status_code'] = "error";
        header('location: services.php');
        exit();
    }
}

if (isset($_POST['form1'])) {
    $valid = 1;
    $path = $_FILES['image']['name'];
    $path_tmp = $_FILES['image']['tmp_name'];

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array(strtolower($ext), $allowed_extensions)) {
            $valid = 0;
            $_SESSION['status'] = "Invalid image format.";
            $_SESSION['status_code'] = "warning";
        }
    }

    if ($valid == 1) {
        // Handle new image upload
        if ($path != '') {
            $newfilename = 'services-' . round(microtime(true)) . '.' . $ext;
            move_uploaded_file($path_tmp, '../media/services/services_images/' . $newfilename);

            // Delete old image
            if (!empty($services['image']) && file_exists('../media/services/services_images/' . $services['image'])) {
                unlink('../media/services/services_images/' . $services['image']);
            }

            $image = $newfilename;
        } else {
            $image = $services['image'];
        }

        // Update service
        $stmt = $pdo->prepare("UPDATE tbl_services SET category_id = ?, title = ?, description = ?, image = ? WHERE id = ?");
        $stmt->execute([$_POST['category_id'], $_POST['title'], $_POST['description'], $image, $id]);

        // Handle multiple gallery images upload
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['name'] as $key => $img_name) {
                $img_tmp = $_FILES['images']['tmp_name'][$key];
                $img_ext = pathinfo($img_name, PATHINFO_EXTENSION);
                $img_new = 'servicesimg-' . round(microtime(true)) . '-' . $key . '.' . $img_ext;

               
            }
        }

        $_SESSION['status'] = "Service updated successfully!";
        $_SESSION['status_code'] = "success";
        header('location: services.php');
        exit();
    }
}

$categories = $pdo->query("SELECT * FROM tbl_services_categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- HTML FORM -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Edit Service</h1>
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
                                        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $services['category_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Service Name</label>
                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($services['title']) ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" required><?= htmlspecialchars($services['description']) ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Primary Image</label><br>
                                <?php if (!empty($services['image'])): ?>
                                    <img src="../media/services/services_images/<?= htmlspecialchars($services['image']) ?>" width="200">
                                <?php else: ?>
                                    <p>No image found.</p>
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control mt-2">
                            </div>

                            <div class="form-group">
                              
                  

                            

                        </div>

                        <div class="card-footer">
                            <button type="submit" name="form1" class="btn btn-primary float-right">Update Service</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('includes/footer.php'); ?>
