<?php
include('includes/header.php');
include('includes/navbar.php');
include('includes/sidebar.php');
include('inc/config.php'); // Your PDO connection

// Get current page from URL, default is 1
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Set how many results per page
$limit = 5;

// Calculate the offset
$offset = ($page - 1) * $limit;

// Count total number of services
$totalStmt = $pdo->query("SELECT COUNT(*) FROM tbl_services");
$totalRows = $totalStmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// Fetch the services for the current page
$statement = $pdo->prepare("SELECT * FROM tbl_services ORDER BY id DESC LIMIT :limit OFFSET :offset");
$statement->bindValue(':limit', $limit, PDO::PARAM_INT);
$statement->bindValue(':offset', $offset, PDO::PARAM_INT);
$statement->execute();
$services = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-md-12">
                <h1>Services
                    <a class="btn btn-success float-right" href="services-add.php">Add New Service</a>
                </h1>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2">
            <div class="card bg-light p-1">
                <h5>Sidebar</h5>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">
            <div class="card">
                <div class="card-body">
                    <div class="box box-info">
                        <div class="box-body table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Image</th>
                                        <th>Edit</th>
                                        <th>Delete</th>
                                        
                                
                                    </tr>
                                </thead>
                                <tbody>
        <?php if (count($services) > 0): ?>
            <?php foreach ($services as $row): ?>
                <?php
                // Fetch category name using category_id
                $catStmt = $pdo->prepare("SELECT * FROM tbl_services_categories WHERE id = ?");
                $catStmt->execute([$row['category_id']]);
                $category = $catStmt->fetch(PDO::FETCH_ASSOC);
                ?>
                <tr>
                    <td><?= htmlspecialchars($category['name'] ?? 'No Category') ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>
                        <?php if (!empty($row['image'])): ?>
                            <img src="../media/services/services_images/<?= htmlspecialchars($row['image']) ?>" width="100">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="services-edit.php?id=<?= $row['id'] ?>" class="btn btn-info">Edit</a>
                    </td>
                    <td>
                        <a href="services-delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger">Delete</a>
                    </td>
                  <td>
                  <a href="services.php?id=<?= $row['id'] ?>" data-toggle="modal" data-target="#addNew"   class="btn btn-danger">add new</a>
                  </td>
    

                
                    <td>
                    

    <!-- modal -->
    
            </div>
        </div><!-- /.container-fluid -->
    </section>

                </td>                 
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center">No services found.</td></tr>
        <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="pagination" style="display: flex; justify-content: flex-end; align-items: flex-end;">
                    <ul class="pagination justify-content-end">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page - 1; ?>">Previous</a>
                            </li>
                        <?php endif; ?>

                        <?php
                        $range = 3;
                        $start = max(1, $page - $range);
                        $end = min($totalPages, $page + $range);

                        for ($i = $start; $i <= $end; $i++): ?>
                            <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page + 1; ?>">Next</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>
</section>
<!--
    

<?php include('sub-add.php')?>
<?php include('includes/footer.php'); ?>
