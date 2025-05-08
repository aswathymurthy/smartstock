<?php
include('includes/header.php');
include('includes/navbar.php');
include('includes/sidebar.php');
include('inc/config.php'); // Your PDO connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch the subservices from the database
    $statement = $pdo->prepare("SELECT * FROM tbl_subservices WHERE id = ?");
    $statement->execute([$id]);
    $subservices = $statement->fetch(PDO::FETCH_ASSOC);

    if ($subservices) {
        // Delete the subservices thumbnail from the media folder if it exists
        if (!empty($subservices['thumbnail']) && file_exists('../media/subservices/' . $subservices['thumbnail'])) {
            unlink('../media/subservices/' . $subservices['thumbnail']);
        }

        // Delete the subservices from the database
        $deleteStmt = $pdo->prepare("DELETE FROM tbl_subservices WHERE id = ?");
        $deleteStmt->execute([$id]);

        $_SESSION['status'] = "subservices deleted successfully!";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "subservices not found!";
        $_SESSION['status_code'] = "error";
    }

    // Redirect back to subservices list page
    header('location: subservices.php');
    exit();
}
?>

<?php
include('includes/footer.php');
?>




