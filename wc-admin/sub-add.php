
<?php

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
      move_uploaded_file($path_tmp, '../media/subservices/' . $newfilename);

      // Insert into tbl_services
      $stmt = $pdo->prepare("INSERT INTO tbl_subservices (services_id, title, description, image) VALUES (?, ?, ?, ?)");
      $stmt->execute([
          $_POST['services_id'],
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
                      move_uploaded_file($image_tmp, "../media/subservices/" . $final_image_name);

                  }
              }
          }
      }

      $_SESSION['status'] = "Service added successfully!";
      $_SESSION['status_code'] = "success";
      header("Location: subservices.php");
      exit();
  }
}


?>
<div class="content-wrapper">
    <!-- modal -->
    <div class="modal fade" id="addNew">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="subservices-code" method="post" enctype="multipart/form-data">
                        <?php $csrf->echoInputField(); ?>
                        <div class="card  -body">
                        <div class="card-body">
                        <input type="hidden" name="services_id" value="<?= $_GET['id'] ?? 1 ?>">
                    
                        <div class="form-group">
                            <label>title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control"  rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Image <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control-file" required>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" name="form1">Submit</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-md-12">
                
                <a class="btn btn-success float-right" href="#" data-toggle="modal" data-target="#addNew">Add New category</a></h1>
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>



