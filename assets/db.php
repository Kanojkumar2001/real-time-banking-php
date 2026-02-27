<?php
session_start(); // Start the session

$con = new mysqli('localhost', 'root', '', 'mybank');
define('bankName', 'MCB Bank'); // Removed the third argument

if (isset($_SESSION['userId'])) {
    $userId = $_SESSION['userId'];
    $ar = $con->query("SELECT * FROM userAccounts, branch WHERE id = '$userId' AND userAccounts.branch = branch.branchId");
    if ($ar) {
        $userData = $ar->fetch_assoc();
    } else {
        // Handle query error
        echo "Error executing query: " . $con->error;
        $userData = null;
    }
} else {
    // Handle the case where userId is not set
    // echo "User ID is not set in the session. Please log in.";
    // Optionally, redirect to the login page
    // header("Location: login.php");
    // exit();
}
?>

<script type="text/javascript">
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>