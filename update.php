<?php
// Include the database connection file
include_once 'config/config.php';

$database = new Database();
$db = $database->getConnection();

$message = "";

// 1. Get the ID parameter from the URL
$id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: Record ID not found.');

// 2. Process form submission (UPDATE logic)
if($_POST){
    
    // SQL UPDATE query with named placeholders for all updatable fields
    $query = "UPDATE professionals
                SET first_name=:first_name, last_name=:last_name, gender=:gender, specialty=:specialty, 
                    experience=:experience, email=:email, date_of_birth=:date_of_birth
                WHERE id = :id";
    
    $stmt = $db->prepare($query);

    // Sanitize and bind the values
    $first_name = htmlspecialchars(strip_tags($_POST['first_name']));
    $last_name = htmlspecialchars(strip_tags($_POST['last_name']));
    $gender = htmlspecialchars(strip_tags($_POST['gender']));
    $specialty = htmlspecialchars(strip_tags($_POST['specialty']));
    $experience = htmlspecialchars(strip_tags($_POST['experience']));
    $email = htmlspecialchars(strip_tags($_POST['email']));
    $date_of_birth = htmlspecialchars(strip_tags($_POST['date_of_birth']));

    $stmt->bindParam(':first_name', $first_name);
    $stmt->bindParam(':last_name', $last_name);
    $stmt->bindParam(':gender', $gender);
    $stmt->bindParam(':specialty', $specialty);
    $stmt->bindParam(':experience', $experience);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':date_of_birth', $date_of_birth);
    $stmt->bindParam(':id', $id);

    // Execute the query
    if($stmt->execute()){
        // Success: Redirect back to the main registration page
        header('Location: regi-form.php?action=updated'); 
        exit;
    }else{
        $message = "<div style='color:red;'>Unable to update record.</div>";
    }
}

// 3. Fetch existing data for the form (READ logic)
try {
    // Select all fields including new ones
    $query = "SELECT first_name, last_name, gender, specialty, experience, email, date_of_birth 
              FROM professionals 
              WHERE id = ? LIMIT 0,1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if($row) {
        // Extract row values to variables
        $first_name = $row['first_name'];
        $last_name = $row['last_name'];
        $gender = $row['gender'];
        $specialty = $row['specialty'];
        $experience = $row['experience'];
        $email = $row['email'];
        $date_of_birth = $row['date_of_birth'];
    } else {
        die("ERROR: Record ID {$id} not found in database.");
    }
} catch (PDOException $e) {
    die("Database error on read: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Record #<?php echo $id; ?></title>
</head>
<body>
    <h1>Update Professional Record #<?php echo $id; ?></h1>
    <p><a href="regi-form.php">Back to Records List</a></p>
    <hr>
    <?php echo $message; // Displays error message if redirect fails ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . "?id={$id}");?>" method="post">
        <label for="first_name">First Name:</label><br>
        <input type="text" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>" required><br><br>

        <label for="last_name">Last Name:</label><br>
        <input type="text" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>" required><br><br>
        
        <label for="gender">Gender:</label><br>
        <select name="gender" required>
            <option value="Male" <?php echo ($gender == 'Male') ? 'selected' : ''; ?>>Male</option>
            <option value="Female" <?php echo ($gender == 'Female') ? 'selected' : ''; ?>>Female</option>
            <option value="Other" <?php echo ($gender == 'Other') ? 'selected' : ''; ?>>Other</option>
        </select><br><br>

        <label for="date_of_birth">Date of Birth:</label><br>
        <input type="date" name="date_of_birth" value="<?php echo htmlspecialchars($date_of_birth); ?>" required><br><br>

        <label for="specialty">Specialty:</label><br>
        <input type="text" name="specialty" value="<?php echo htmlspecialchars($specialty); ?>" required><br><br>
        
        <label for="experience">Years of Experience:</label><br>
        <input type="number" name="experience" value="<?php echo htmlspecialchars($experience); ?>" required><br><br>
        
        <label for="email">Email:</label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>

        <button type="submit">Save Changes</button>
    </form>
</body>
</html>