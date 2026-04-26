<!--
    File: manager_register.php
    Author: Pei-Yao Liu
    Student ID: 105685208
    Created: 02/11/2025
    Last updated: 02/11/2025
    Description: Manager registration page with password hashing
-->
<?php

require_once('settings.php');

// Initialize message variables for user feedback
$errMsg = "";
$message = "";

// Connect to database using standard connection method
$conn = mysqli_connect($host, $user, $pwd, $sql_db);

// Check if connection is successful
if (!$conn) {
    die("<p>Database connection failure</p>");
}

// Create managers table if it doesn't exist
$create_table_query = "CREATE TABLE IF NOT EXISTS managers (
    manager_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(40) NOT NULL UNIQUE,
    password_hash VARCHAR(40) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $create_table_query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize all registration input data using trim function
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim(isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '');
    
    // Validate username using explicit comparison
    if ($username == "") {
        $errMsg = $errMsg . "<p>Please enter a username.</p>";
    } elseif (strlen($username) < 3) {
        $errMsg = $errMsg . "<p>Username must be at least 3 characters long.</p>";
    } elseif (strlen($username) > 40) {
        $errMsg = $errMsg . "<p>Username must be less than 40 characters.</p>";
    }
    
    // Validate password using explicit comparison and complexity rules
    if ($password == "") {
        $errMsg = $errMsg . "<p>Please enter a password.</p>";
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password)) {
        $errMsg = $errMsg . "<p>Password must be at least 8 characters and contain an uppercase letter.</p>";
    }
    
    // Validate password confirmation
    if ($confirm_password == "") {
        $errMsg = $errMsg . "<p>Please confirm your password.</p>";
    } elseif ($password !== $confirm_password) {
        $errMsg = $errMsg . "<p>Password confirmation does not match.</p>";
    }
    
    // Process registration if validation passes
    if ($errMsg == "") {
        // Check if username already exists before inserting
        $check_query = "SELECT COUNT(*) as count FROM managers WHERE username = ?";
        $check_stmt = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($check_stmt, "s", $username);
        mysqli_stmt_execute($check_stmt);
        $result = mysqli_stmt_get_result($check_stmt);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($check_stmt);
        
        if ($row['count'] > 0) {
            $errMsg = $errMsg . "<p>Username already exists. Please choose a different username.</p>";
        } else {
            // Hash password for secure storage and use SHA1 for compatibility with older PHP versions
            $password_hash = sha1($password);
            
            // Use prepared statement for secure database insertion
            $query = "INSERT INTO managers (username, password_hash) VALUES (?, ?)";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ss", $username, $password_hash);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Manager registered successfully.";
            } else {
                $errMsg = $errMsg . "<p>Registration failed. Please try again.</p>";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manager Registration - Silent Guardian</title>
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    <script src="scripts/enhancements.js"></script>
</head>
<body>
    <?php include 'header.inc'; ?>
    
    <main class="auth_page">
        <div class="auth_container">
            <div class="container">
                <h1>Manager Registration</h1>
            
            <?php if ($message != ""): ?>
                <div class="success">
                    <p><?php echo htmlspecialchars($message); ?></p>
                    <p><a href="manager_login.php">Click here to login</a></p>
                </div>
            <?php endif; ?>
            
            <?php if ($errMsg != ""): ?>
                <div class="error">
                    <?php echo $errMsg; ?>
                </div>
            <?php endif; ?>
            
            <form method="post" action="manager_register.php">
                <fieldset>
                    <legend>Registration Details</legend>
                    
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               value="<?php echo htmlspecialchars(isset($_POST['username']) ? $_POST['username'] : ''); ?>"
                               required>
                        <small>3-40 characters, letters, numbers, and underscores only</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required>
                        <small>At least 8 characters and must contain an uppercase letter</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password:</label>
                        <input type="password" 
                               id="confirm_password" 
                               name="confirm_password" 
                               required>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn">Register</button>
                        <a href="manager_login.php" class="btn-secondary">Already have an account? Login</a>
                    </div>
                </fieldset>
            </form>
        </div>
    </main>
    
    <?php include 'footer.inc'; ?>
</body>
</html>
