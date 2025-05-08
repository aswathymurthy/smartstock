<?php
include('includes/header.php');
include('includes/navbar.php');
include('includes/sidebar.php');

if(isset($_POST['form1'])) {
    $valid = 1;

    // File upload handling
    $path = $_FILES['image']['name'];
    $path_tmp = $_FILES['image']['tmp_name'];

    if($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');

        // Check if the file extension is valid
        if(!in_array($ext, $allowed_extensions)) {
            $valid = 0;
            $_SESSION['status'] = "You must upload a file with a jpg, jpeg, gif, or png extension.";
            $_SESSION['status_code'] = "warning";
        }
    }

    if($valid == 1) {
        $id = $_REQUEST['id'];
        $newfilename = 'service-' . round(microtime(true)) . '-' . $id . '.' . $ext;

        if($path != '') {
            // Remove previous image
            if($_POST['previous_image'] != '') {
                unlink('../media/subservices/' . $_POST['previous_image']);
            }

            // Move uploaded file to destination
            move_uploaded_file($path_tmp, '../media/subservices/' . $newfilename);
        } else {
            $newfilename = $_POST['previous_image']; // Keep the existing image
        }

        // Update database record
        $statement = $pdo->prepare("UPDATE tbl_subservices SET  title=?, description=?, image=? WHERE id=?");
        $statement->execute(array($_POST['title'],$_POST['description'], $newfilename, $id));

        $_SESSION['status'] = "Data updated successfully!";
        $_SESSION['status_code'] = "success";
        header('location:subservices');
        exit();
    }
}

// Fetch existing data for editing
$statement = $pdo->prepare("SELECT * FROM tbl_subservices WHERE id=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetch(PDO::FETCH_ASSOC);
    $title = $result['title'];
    $description = $result['description'];
    $image = $result['image'];
?>

<!-- HTML Content -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit category</h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form class="form-horizontal" action="" method="POST" enctype="multipart/form-data">
                        <?php $csrf->echoInputField(); ?>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" name="title" placeholder="Enter your Name"
                                    required value="<?php echo $title; ?>">
                            </div>  
                            <div class="form-group">
                                <label>Description</label>
                                <textarea class="form-control" name="description" cols="10" rows="10"
                                    required><?php echo $description; ?></textarea>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-12 control-label">Image</label>
                                <div class="col-sm-6" style="padding-top:6px;">
                                    <?php
                                    if($image == '') {
                                        echo 'No image found';
                                    } else {
                                        echo '<img src="../media/subservices/'.$image.'" class="existing-photo" style="width:200px;">';
                                    }   
                                    ?>
                                    <input type="hidden" name="previous_image" value="<?php echo $image; ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                
                                <div class="custom-file">
                                    <input type="file" name="image">
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary float-right" name="form1">Update</button>
                        </div>
                    </form>
                </div>
                <!-- /.card -->
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php
include('includes/footer.php');
?>