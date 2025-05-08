<?php
ob_start();
session_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();

error_reporting(E_ALL); // Report all PHP errors
ini_set('display_errors', 1); // Display errors
ini_set('display_startup_errors', 1);

if (isset($_POST['form1'])) {
    $valid = 1;

    // Get and sanitize form data
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $company_email = filter_var(trim($_POST['company_email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $organization = htmlspecialchars(trim($_POST['organization'] ?? ''));
    $your_message = htmlspecialchars(trim($_POST['your_message'] ?? ''));

    // Validate required fields
    if (empty($name) || empty($company_email) || empty($phone)) {
        $valid = 0;
        $_SESSION['status'] = "Please fill in all required fields.";
        $_SESSION['status_code'] = "warning";
        header('Location: consult.php'); // Redirect back to the form page
        exit();
    }

    if ($valid == 1) {
        // Get current date for submission timestamp
        $date = date("Y-m-d H:i:s");

        // Insert the form data into the database
        try {
            // Insert data without image
            $statement = $pdo->prepare("INSERT INTO tbl_book_consult (name, company_email, phone, organization, your_message) VALUES (?, ?, ?, ?, ?)");
            $statement->execute(array($name, $company_email, $phone, $organization, $your_message));

            // Set success message and redirect
            $_SESSION['status'] = "Consultation request submitted successfully!";
            $_SESSION['status_code'] = "success";
            header('Location: consult.php');
            exit();

        } catch (PDOException $e) {
            // Handle error and set session status
            $_SESSION['status'] = "Database error: " . $e->getMessage();
            $_SESSION['status_code'] = "error";
            header('Location: consult.php');
            exit();
        }
    } else {
        // Handle invalid form submission
        $_SESSION['status'] = "There was an error with your submission.";
        $_SESSION['status_code'] = "error";
        header('Location: consult.php');
        exit();
    }
} else {
    // If the form was not submitted via POST
    $_SESSION['status'] = "Invalid request method.";
    $_SESSION['status_code'] = "error";
    header('Location: consult.php');
    exit();
}
?>
