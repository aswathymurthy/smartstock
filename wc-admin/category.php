
<?php
include('includes/header.php');
?>

<?php
include('includes/navbar.php');
?>

<?php
include('includes/sidebar.php');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- modal -->
    <div class="modal fade" id="addNewCategory">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="category-code.php" method="post" enctype="multipart/form-data">
                        <?php $csrf->echoInputField(); ?>
                        <div class="card-body">
                            
                            <div class="form-group">
                                <label>Categoryname <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Description <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" id="summernote" rows="3" required></textarea>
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
                    <h1>category
                    <a class="btn btn-success float-right" href="#" data-toggle="modal" data-target="#addNewCategory">Add New category</a></h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
<?php

    $statement = $pdo->prepare("SELECT * FROM tbl_services_categories");
    $statement->execute();
   

    $page = isset($_GET['page']) ? $_GET['page'] : 1; // Get the current page from the URL
    $recordsPerPage = 10; // Number of records to display per page
    $totalPages = ceil(  $recordsPerPage); // Calculate the total number of pages

    $startFrom = ($page - 1) * $recordsPerPage; // Calculate the starting index of records for the current page
    $isDelete = 0; 
    $statement = $pdo->prepare("SELECT * FROM tbl_services_categories ORDER BY id DESC LIMIT ?, ?");  // Binding the `is_delete` value
    $statement->bindValue(1, $startFrom, PDO::PARAM_INT);  // Binding the start from value for pagination
    $statement->bindValue(2, $recordsPerPage, PDO::PARAM_INT);  // Binding the number of records per page
    $statement->execute();
    
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="content">
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="box box-info">
                        <div class="box-body table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Image</th>
                                        <th>Edit</th>
                                        <th>Delete</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    foreach ($result as $row) {
                                    $i++;
                                    ?>
                                    <tr class="bg-g">
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['description']; ?></td>
                                        <td>
                                            <img src="../media/category/<?php echo $row['image']; ?>" width="140">
                                        </td>
                                        <td>
                                            <a href="category-edit?id=<?php echo $row['id']; ?>" class="btn btn-info">Edit</a>
                                        </td>
                                        <td>
                                            <a href="category-delete?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
            <div class="pagination" style="display: flex;justify-content: flex-end;align-items: flex-end;">
                <ul class="pagination justify-content-end">
                    <?php if ($page > 1) : ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                    </li>
                    <?php endif; ?>

                    <?php
                    $range = 3; // Number of pages to show before and after the current page
                    $start = max(1, $page - $range);
                    $end = min($page + $range, $totalPages);

                    for ($i = $start; $i <= $end; $i++) :
                    ?>
                    <li class="page-item disabled<?php echo ($page == $i) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages) : ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
</div>
<!-- /.container-fluid -->
</section>
<!-- /.content -->
</div>

<?php
include('includes/footer.php');
?>