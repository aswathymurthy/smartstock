<?php
include('includes/header.php');
include('includes/navbar.php');
include('includes/sidebar.php');
include('inc/config.php'); // Your PDO connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch the services from the database
    $statement = $pdo->prepare("SELECT * FROM tbl_services WHERE id = ?");
    $statement->execute([$id]);
    $services = $statement->fetch(PDO::FETCH_ASSOC);

    if ($services) {
        // Delete the services image from the media folder if it exists
        if (!empty($services['image']) && file_exists('../media/services/' . $services['image'])) {
            unlink('../media/services/' . $services['image']);
        }

        // Delete the services from the database
        $deleteStmt = $pdo->prepare("DELETE FROM tbl_services WHERE id = ?");
        $deleteStmt->execute([$id]);

        $_SESSION['status'] = "services deleted successfully!";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "services not found!";
        $_SESSION['status_code'] = "error";
    }

    // Redirect back to services list page
    header('location: services.php');
    exit();
}
?>

<?php
include('includes/footer.php');
?>




