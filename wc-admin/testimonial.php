<?php
include('includes/header.php');
?>

<?php
include('includes/navbar.php');
?>

<?php
include('includes/sidebar.php');
?>

    <!-- modal -->
    <div class="modal fade" id="add-testimonial">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h4 class="modal-title">New Testimonial</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
            <form action="testimonial-code" method="post" enctype="multipart/form-data">
                <?php $csrf->echoInputField(); ?>
                <div class="card-body">
                <div class="form-group">
                    <label>Name</label>
                    <input type="link" class="form-control" name="name" placeholder="Enter name" required>
                </div>
                <div class="form-group">
                    <label>Designation</label>
                    <input type="link" class="form-control" name="designation" placeholder="Enter Designation" required>
                </div>
                <div class="form-group">
                    <label>Comment</label>
                    <textarea class="form-control" name="comment" cols="10" rows="10" required></textarea>
                </div>
                <div class="form-group">
                    <label class="col-sm-12 control-label">Upload Photo</label>
                    <div class="col-sm-4" style="padding-top:6px;">
                        <input type="file" name="photo">
                    </div>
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

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-md-12">
                    <h1>Testimonial
                    <a class="btn btn-success float-right" href="#" data-toggle="modal" data-target="#add-testimonial">Add New</a></h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- /.row -->
                <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body pb-0">
                            <div class="row d-flex align-items-stretch">

                            <?php
                            $statement = $pdo->prepare("SELECT * FROM tbl_testimonial ORDER BY id DESC");
                            $statement->execute();
                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($result as $row) {
                            ?>
                            <div class="col-12 col-sm-4 col-md-4 d-flex align-items-stretch">
                                <div class="card bg-light">
                                    <div class="card-header text-muted border-bottom-0">
                                    </div>
                                    <div class="card-body pt-0">
                                    <div class="row">
                                        <div class="col-7">
                                        <h2 class="lead"><b><?php echo $row['name']; ?></b></h2>
                                        <p class="text-muted text-sm"><?php echo $row['designation']; ?></p>
                                        <p><?php echo $row['comment']; ?></p>
                                        </div>
                                        <div class="col-5 text-center">
                                            <img src="../media/testimonial/<?php echo $row['photo']; ?>" alt="" class="img-fluid">
                                        </div>
                                    </div>
                                    </div>
                                    <div class="card-footer">
                                    <div class="text-right">
                                        <a href="testimonial-delete?id=<?php echo $row['id']; ?>" class="btn btn-danger"><i class="fas fa-trash"></i></a>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                            }
                            ?> 

                            </div>
                        </div>
                        <!-- /.card-body -->   
                    </div>
                    <!-- /.card -->
                </div>
                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->

    </div>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<?php
include('includes/footer.php');
?>
