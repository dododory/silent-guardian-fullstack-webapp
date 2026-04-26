<!--
    File Name: manager_login.php
    Author: Pei-Yao Liu
    Student ID: 105685208
    Created: 01/11/2025
    Last updated: 03/11/2025
    Description: Manager login page - authenticates managers and creates sessions
-->
<?php
session_start();

// Include database connection settings
require_once('settings.php');

// Initialize error message variable
$errMsg = "";

// Check if user was redirected after logout
if (isset($_GET['msg']) && $_GET['msg'] == 'logged_out') {
    $message = "You have been successfully logged out.";
}

// Connect to database
$conn = @mysqli_connect($host, $user, $pwd, $sql_db);

// Check database connection
if (!$conn) {
    $errMsg .= "<p>Database connection failed.</p>";
}

// Process login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize user inputs
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Validate username
    if (empty($username)) {
        $errMsg .= "<p>Please enter your username.</p>";
    }
    
    // Validate password
    if (empty($password)) {
        $errMsg .= "<p>Please enter your password.</p>";
    }
    
    // If no validation errors and database connected, proceed with authentication
    if ($errMsg == "" && $conn) {

        // Prepare SQL query to find manager by username
        $query = "SELECT * FROM managers WHERE username = ?";
        $stmt = mysqli_prepare($conn, $query);
        
        if ($stmt) {
            // Bind username parameter and execute query
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            // Check if manager account exists
            if ($row = mysqli_fetch_assoc($result)) {
                // Verify password using SHA1
                if (sha1($password) === $row['password_hash']) {
                    // Get manager ID
                    $manager_id = isset($row['id']) ? $row['id'] : (isset($row['manager_id']) ? $row['manager_id'] : null);
                    
                    if ($manager_id) {
                        // Regenerate session ID for security
                        session_regenerate_id(true);
                        
                        // Store manager information in session
                        $_SESSION['manager_id'] = $manager_id;
                        $_SESSION['manager_username'] = $username;
                        
                        // Redirect to manager dashboard
                        header("Location: manager.php");
                        exit();
                    } else {
                        $errMsg .= "<p>System error. Please contact administrator.</p>";
                    }
                } else {
                    $errMsg .= "<p>Invalid username or password.</p>";
                }
            } else {
                $errMsg .= "<p>Invalid username or password.</p>";
            }
            mysqli_stmt_close($stmt);
        } else {
            $errMsg .= "<p>Database error.</p>";
        }
    }
}

// Close database connection
if ($conn) {
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manager Login - Silent Guardian</title>
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    <script src="scripts/enhancements.js"></script>
</head>
<body>
    <?php include 'header.inc'; ?>
    
    <main class="auth_page">
        <div class="auth_container">
            <div class="container">
                <h1>Manager Login</h1>
                
                <?php if (isset($message)): ?>
                    <div class="success">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($errMsg != ""): ?>
                    <div class="error">
                        <?php echo $errMsg; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="manager_login.php">
                    <fieldset>
                        <legend>Login Manager Account</legend>
                        
                        <div class="form-group">
                            <label for="username">Username:</label>
                            <input type="text" id="username" name="username">
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password">
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn">LOGIN</button>
                            <a href="manager_register.php" class="btn-secondary">Don't have an account? Register</a>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </main>
    
    <?php include 'footer.inc'; ?>
</body>
</html>
