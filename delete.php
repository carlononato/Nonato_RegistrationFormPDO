<?php
// Include the database connection file
include_once 'config/config.php';

$database = new Database();
$db = $database->getConnection();

// Get the ID parameter from the URL
$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: Record ID not found.');

// Prepare the DELETE query
$query = "DELETE FROM professionals WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $id);

// Execute the query
if($stmt->execute()){
    // Success: Redirect back to the main registration page
    header('Location: regi-form.php?action=deleted');
    exit;
} else {
    // Failure: Display error message
    $message = "<div style='color:red;'>Unable to delete record.</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Delete Record</title>
        </head>
<body>
    <h1>Delete Professional Record</h1>
        <p><a href="regi-form.php">Back to Records List</a></p>
    <hr>
    <?php echo $message; // Displays error message if deletion fails ?>
</body>
</html>