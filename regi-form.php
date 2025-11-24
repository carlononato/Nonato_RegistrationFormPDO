<?php
include_once 'config/config.php';

$database = new Database();
$db = $database->getConnection();
$message = "";

// ===================================
// PART 1: HANDLE CREATE OPERATION
// ===================================
if($_POST){
    
    // SQL INSERT query with placeholders (?) for 7 fields
    $query = "INSERT INTO professionals 
                (first_name, last_name, gender, specialty, experience, email, date_of_birth) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $db->prepare($query);

    // Sanitize and bind the values from the form
    $first_name = htmlspecialchars(strip_tags($_POST['first_name']));
    $last_name = htmlspecialchars(strip_tags($_POST['last_name']));
    $gender = htmlspecialchars(strip_tags($_POST['gender'])); // New Field
    $specialty = htmlspecialchars(strip_tags($_POST['specialty']));
    $experience = htmlspecialchars(strip_tags($_POST['experience']));
    $email = htmlspecialchars(strip_tags($_POST['email']));
    $date_of_birth = htmlspecialchars(strip_tags($_POST['date_of_birth'])); // New Field

    // Execute the query
    try {
        if($stmt->execute([$first_name, $last_name, $gender, $specialty, $experience, $email, $date_of_birth])){
            $message = "<div style='color:green; padding:10px; border:1px solid green;'>Record was successfully created.</div>";
            $_POST = array(); 
        }else{
            $message = "<div style='color:red; padding:10px; border:1px solid red;'>Unable to create record.</div>";
        }
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            $message = "<div style='color:red; padding:10px; border:1px solid red;'>Error: The email address already exists.</div>";
        } else {
            $message = "<div style='color:red; padding:10px; border:1px solid red;'>Database Error: " . $e->getMessage() . "</div>";
        }
    }
}

// ===================================
// PART 2: HANDLE READ/DISPLAY OPERATION
// ===================================
// Retrieve all fields including new ones
$query = "SELECT id, first_name, last_name, gender, specialty, experience, email, date_of_birth, reg_date 
          FROM professionals 
          ORDER BY id DESC";

$stmt = $db->prepare($query);
$stmt->execute();
$num = $stmt->rowCount();

$action_message = '';
if(isset($_GET['action'])){
    if($_GET['action'] == 'deleted'){
        $action_message = "<div style='color:orange; padding:10px; border:1px solid orange;'>Record was successfully deleted.</div>";
    } elseif($_GET['action'] == 'updated'){
        $action_message = "<div style='color:green; padding:10px; border:1px solid green;'>Record was successfully updated.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Professional Registration CRUD System</title>
    <style>
        /* Styles remain the same for basic look */
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 0 auto; padding: 20px; }
        form { border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; }
        input[type="text"], input[type="number"], input[type="email"], input[type="date"] { width: 98%; padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; }
        select { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { text-align: left; padding: 8px; border: 1px solid #ddd; font-size: 0.9em; }
        th { background-color: #f2f2f2; }
        .action-links a { margin-right: 10px; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Professional Registration Form (CRUD)</h1>
    <?php echo $message; echo $action_message; ?>
    <hr>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        <h2>Input your details here to register</h2>
        <label for="first_name">First Name:</label>
        <input type="text" name="first_name" required value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">

        <label for="last_name">Last Name:</label>
        <input type="text" name="last_name" required value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
        
        <label for="gender">Gender:</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
            <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
            <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
        </select>

        <label for="date_of_birth">Date of Birth:</label>
        <input type="date" name="date_of_birth" required value="<?php echo isset($_POST['date_of_birth']) ? htmlspecialchars($_POST['date_of_birth']) : ''; ?>">

        <label for="specialty">Specialty:</label>
        <input type="text" name="specialty" required value="<?php echo isset($_POST['specialty']) ? htmlspecialchars($_POST['specialty']) : ''; ?>">
        
        <label for="experience">Years of Experience:</label>
        <input type="number" name="experience" required value="<?php echo isset($_POST['experience']) ? htmlspecialchars($_POST['experience']) : ''; ?>">
        
        <label for="email">Email:</label>
        <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">

        <button type="submit">Submit and Register</button>
    </form>
    
    <hr>
    
    <h2>Registered Professionals</h2>
    <?php if($num > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Specialty</th>
                    <th>Exp.</th>
                    <th>Email</th> <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['gender']); ?></td>
                    <td><?php echo htmlspecialchars($row['date_of_birth']); ?></td>
                    <td><?php echo htmlspecialchars($row['specialty']); ?></td>
                    <td><?php echo htmlspecialchars($row['experience']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td> <td class="action-links">
                        <a href="update.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                        <a href="delete.php?id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Delete record ID <?php echo $row['id']; ?>?');"
                           style="color:red;">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No records found. Use the form above to add a professional.</p>
    <?php endif; ?>
</body>
</html>