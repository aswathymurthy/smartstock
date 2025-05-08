<?php
include('includes/header.php');
?>

<?php
include('includes/navbar.php');
?>

<?php
include('includes/sidebar.php');
?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_contact ORDER by id DESC");
$statement->execute();
$total_contacts = $statement->rowCount();
?>
<?php if($total_contacts >= 1): ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-md-12">
            <h1>Messages</h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->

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
                    $statement = $pdo->prepare("SELECT * FROM tbl_contact ORDER by id DESC");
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
                              <div class="col-md-12">
                                <h5></h5>
                                <h5>Name: <?php echo $row['name'] ?></h5>
                                <h5>Email: <?php echo $row['email'] ?></h5>
                                <h5>Phone Number: <?php echo $row['phone'] ?></h5>
                                <h5>Message: <?php echo $row['message'] ?></h5>
                                <h5>Subject: <?php echo $row['subject'] ?></h5>
                              </div>
                            </div>
                            </div>
                            <div class="card-footer">
                            <div class="text-right">
                                <a href="contact-delete?id=<?php echo $row['id'] ?>" class="btn btn-danger"><i class="fas fa-trash"></i></a>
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
  <!-- /.content-wrapper -->

  <?php else: ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper bg-white">
      <!-- Main content -->
      <section class="content">
      <!-- Default box -->
      <div class="card-solid text-center">
          <img src="dist/img/28457-feedback-persuasion-animation.gif" alt="" class="img-fluid" style="width: 500px;">
      </div>
      <p class="text-center">Oop! no messages yet</p>
      <!-- /.card -->
      </section>
      <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php endif; ?>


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
