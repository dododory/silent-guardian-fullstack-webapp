<!--
    File Name: process_order.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 29/08/2025
    Last updated: 02/11/2025
    Description: validation and order processing for product enquiry and payment
-->

<?php
session_start();

// Security check: verify required session data exists
if (!isset($_SESSION['enquiry_data']) || !isset($_SESSION['payment_data'])) {
    // Redirect to enquiry page if accessed directly
    header("Location: enquiry.php");
    exit();
}

// Include database connection settings
require_once('settings.php');

// Get validated data from session storage
$enquiry_data = $_SESSION['enquiry_data'];
$payment_data = $_SESSION['payment_data'];
$features_data = isset($_SESSION['features_data']) ? $_SESSION['features_data'] : array();

// Extract and sanitize enquiry data for database insertion
$first_name = trim($enquiry_data['first_name']);
$last_name = trim($enquiry_data['last_name']);
$email = trim($enquiry_data['email']);
$phone = trim($enquiry_data['phone']);
$address = trim($enquiry_data['address']);
$suburb = trim($enquiry_data['suburb']);
$state = trim($enquiry_data['state']);
$postcode = trim($enquiry_data['postcode']);
$contact = trim($enquiry_data['contact']);
$comment = trim($enquiry_data['comment']);
$product_range = trim($enquiry_data['product_range']);
$quantity = intval($enquiry_data['quantity']);

// Extract and sanitize payment data for database insertion
$card_type = trim($payment_data['card_type']);
$card_name = trim($payment_data['card_name']);
$card_number = trim($payment_data['card_number']);
$card_expiry = trim($payment_data['card_expiry']);
$card_cvv = trim($payment_data['card_cvv']);

// Process features data
$features_string = '';
if ($features_data != "") {
    $feature_items = array();
    foreach ($features_data as $product_key => $features) {
        if (is_array($features)) {
            foreach ($features as $feature) {
                $feature_names = array(
                    'co' => 'Constant CO reminders',
                    'battery' => '10-year battery with digital display',
                    'detection' => 'Temperature and humidity detection'
                );
                if (isset($feature_names[$feature])) {
                    $feature_items[] = $feature_names[$feature];
                }
            }
        }
    }
    $features_string = implode(', ', $feature_items);
}

$product_prices = array(
    'product1' => 79.00,
    'product2' => 29.00,
    'product3' => 54.00
);

$feature_prices = array(
    'co' => 19.00,
    'battery' => 15.00,
    'detection' => 49.00
);

$product_price = isset($product_prices[$product_range]) ? $product_prices[$product_range] : 0;
$subtotal = $product_price * $quantity;

$features_cost = 0;
foreach ($features_data as $product_key => $features) {
    if (is_array($features)) {
        foreach ($features as $feature) {
            if (isset($feature_prices[$feature])) {
                $features_cost += $feature_prices[$feature];
            }
        }
    }
}

$tax = ($subtotal + $features_cost) * 0.1;
$total_cost = $subtotal + $features_cost + $tax;

// Product names mapping
$product_names = array(
    'product1' => 'INKBIRDPLUS Portable Carbon Monoxide Detector',
    'product2' => 'Fire Pro Carbon Monoxide Alarm',
    'product3' => 'Quell Worry-Free Carbon Monoxide Alarm'
);

// Double check validation
$errMsg = "";

// First name
if ($first_name == "") {
    $errMsg = $errMsg . "<p>Please enter your first name.</p>";
} elseif (strlen($first_name) > 25) {
    $errMsg = $errMsg . "<p>First name must be less than 25 characters.</p>";
} elseif (!preg_match("/^[a-zA-Z\s]+$/", $first_name)) {
    $errMsg = $errMsg . "<p>First name must only contain alpha characters or hyphens.</p>";
}

// Last name
if ($last_name == "") {
    $errMsg = $errMsg . "<p>Please enter your last name.</p>";
} elseif (strlen($last_name) > 25) {
    $errMsg = $errMsg . "<p>Last name must be less than 25 characters.</p>";
} elseif (!preg_match("/^[a-zA-Z\s]+$/", $last_name)) {
    $errMsg = $errMsg . "<p>Last name must only contain alpha characters or hyphens.</p>";
}

// Phone number
if ($phone == "") {
    $errMsg = $errMsg . "<p>Please enter your phone number.</p>";
} elseif (!preg_match("/^04[0-9]{8}$/", $phone)) {
    $errMsg = $errMsg . "<p>Phone number must be 10 digits (starting with 04).</p>";
}

// Email
if ($email == "") {
    $errMsg = $errMsg . "<p>Please enter your email address.</p>";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errMsg = $errMsg . "<p>Please enter a valid email address.</p>";
}

// Address
if ($address == "") {
    $errMsg = $errMsg . "<p>Please enter your street address.</p>";
} elseif (strlen($address) > 40) {
    $errMsg = $errMsg . "<p>Street address must be less than 40 characters.</p>";
} elseif (!preg_match("/^[a-zA-Z0-9\s]+$/", $address)) {
    $errMsg = $errMsg . "<p>Street address must only contain letters, numbers, and spaces.</p>";
}

// Suburb
if ($suburb == "") {
    $errMsg = $errMsg . "<p>Please enter your suburb/town.</p>";
} elseif (strlen($suburb) > 20) {
    $errMsg = $errMsg . "<p>Suburb/town must be less than 20 characters.</p>";
} elseif (!preg_match("/^[a-zA-Z0-9\s]+$/", $suburb)) {
    $errMsg = $errMsg . "<p>Suburb/town must only contain letters, numbers, and spaces.</p>";
}

// State
if ($state == "") {
    $errMsg = $errMsg . "<p>Please enter your state.</p>";
}

// Postcode
if ($postcode == "") {
    $errMsg = $errMsg . "<p>Please enter your postcode.</p>";
} elseif (!preg_match("/^[0-9]{4}$/", $postcode)) {
    $errMsg = $errMsg . "<p>Postcode must be 4 digits.</p>";
} else {
    // Validate state and postcode matching
    $state_postcode_rules = array(
        'VIC' => array(3000, 3999, 8000, 8999),
        'NSW' => array(1000, 2999, 9000, 9999),
        'QLD' => array(4000, 4999, 9000, 9999),
        'NT' => array(800, 999),
        'WA' => array(6000, 6999),
        'SA' => array(5000, 5999),
        'TAS' => array(7000, 7999),
        'ACT' => array(200, 299, 2600, 2699)
    );
    
    $postcode_int = intval($postcode);
    $valid_postcode = false;
    
    if (isset($state_postcode_rules[$state])) {
        $ranges = $state_postcode_rules[$state];
        for ($i = 0; $i < count($ranges); $i += 2) {
            if ($postcode_int >= $ranges[$i] && $postcode_int <= $ranges[$i + 1]) {
                $valid_postcode = true;
                break;
            }
        }
    }
    
    if (!$valid_postcode) {
        $errMsg = $errMsg . "<p>Postcode does not match the selected state.</p>";
    }
}

// Validate contact method
if ($contact == "") {
    $errMsg = $errMsg . "<p>Please select your preferred contact.</p>";
}

// Validate product selection
if ($product_range == "") {
    $errMsg = $errMsg . "<p>Please select a product.</p>";
}

// Validate quantity
if ($quantity <= 0) {
    $errMsg = $errMsg . "<p>Product Quantity must be Positive integer and more than zero.</p>";
} elseif ($quantity > 100) {
    $errMsg = $errMsg . "<p>Product Quantity must be Positive integer and less than 100.</p>";
}

// Validate payment information
if ($card_type == "") {
    $errMsg = $errMsg . "<p>Please select the credit card type.</p>";
}

if ($card_name == "") {
    $errMsg = $errMsg . "<p>Please enter the name on the card.</p>";
} elseif (strlen($card_name) > 40) {
    $errMsg = $errMsg . "<p>Name on card must be less than 40 characters.</p>";
} elseif (!preg_match("/^[a-zA-Z\s]+$/", $card_name)) {
    $errMsg = $errMsg . "<p>Name on card must only contain alpha characters and spaces.</p>";
}

if ($card_number == "") {
    $errMsg = $errMsg . "<p>Please enter the card number.</p>";
} elseif (!preg_match("/^[0-9]{15,16}$/", $card_number)) {
    $errMsg = $errMsg . "<p>Card number must be 15 or 16 digits.</p>";
} else {
    // Validate card number length matches card type
    $card_length = strlen($card_number);
    if ($card_type === 'Amex' && $card_length !== 15) {
        $errMsg = $errMsg . "<p>American Express cards must be 15 digits.</p>";
    } elseif (($card_type === 'Visa' || $card_type === 'Mastercard') && $card_length !== 16) {
        $errMsg = $errMsg . "<p>Visa and Mastercard must be 16 digits.</p>";
    }
}

if ($card_expiry == "") {
    $errMsg = $errMsg . "<p>Please enter the expiry date.</p>";
} elseif (!preg_match("/^(0[1-9]|1[0-2])-[0-9]{2}$/", $card_expiry)) {
    $errMsg = $errMsg . "<p>Expiry date must be in MM-YY format.</p>";
}

if ($card_cvv == "") {
    $errMsg = $errMsg . "<p>Please enter the CVV.</p>";
} elseif (!preg_match("/^[0-9]{3}$/", $card_cvv)) {
    $errMsg = $errMsg . "<p>CVV must be 3 digits.</p>";
}

// Check if there are any validation errors
if ($errMsg != "") {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Order processing - Silent Guardian</title>
        <link rel="stylesheet" href="Styles/style.css">
        <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    </head>
    <body>
        <?php include 'header.inc';?>
        
        <main class="error_main">
            <div class="error_container">
                <h1>Order Validation Errors</h1>
                <p>Please correct the following errors:</p>
                <div class="error_list">
                    <?php echo $errMsg; ?>
                </div>
                <div class="error_actions">
                    <a href="payment.php" class="error_button">Back to Payment ></a>
                    <a href="enquiry.php" class="error_button_secondary">Back to Enquiry ></a>
                </div>
            </div>
        </main>
        
        <?php include 'footer.inc';?>
    </body>
    </html>
    <?php
    exit();
}

// Show validation results message
if ($errMsg == "") {

    // Upon successful validation, proceed with database insertion
    $conn = @mysqli_connect($host, $user, $pwd, $sql_db);

    // Checks if connection is successful
    if (!$conn) {
        // Displays an error message, avoid using die() or exit() as this terminates execution
        echo "<p>Database connection failure</p>";  // Would not show in a production script
        exit();
    } else {
        
        // Create orders table if it doesn't exist
        $create_table_query = "CREATE TABLE IF NOT EXISTS orders (
            order_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(25) NOT NULL,
            last_name VARCHAR(25) NOT NULL,
            phone VARCHAR(10) NOT NULL,
            email VARCHAR(50) NOT NULL,
            address VARCHAR(40) NOT NULL,
            suburb VARCHAR(20) NOT NULL,
            state VARCHAR(3) NOT NULL,
            postcode CHAR(4) NOT NULL,
            contact VARCHAR(10) NOT NULL,
            comment TEXT,
            product VARCHAR(100) NOT NULL,
            quantity INT NOT NULL,
            features VARCHAR(100),
            card_type VARCHAR(20) NOT NULL,
            card_name VARCHAR(40) NOT NULL,
            card_number VARCHAR(16) NOT NULL,
            card_expiry VARCHAR(5) NOT NULL,
            order_cost DECIMAL(10, 2) NOT NULL,
            order_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            order_status enum('PENDING', 'FULFILLED', 'PAID', 'ARCHIVED') NOT NULL DEFAULT 'PENDING'
        )";
        
        // Execute table creation query
        if (!mysqli_query($conn, $create_table_query)) {
            echo "<p class=\"wrong\">Failed to create table: " . mysqli_error($conn) . "</p>";
            exit();
        }
        
        // Set up the SQL table name for orders
        $sql_table = "orders";
        
        // Set up the SQL command to add the data into the table using prepared statements
        $sql = "INSERT INTO " . $sql_table . " (
            first_name, last_name, phone, email, address, suburb, state, postcode, 
            contact, comment, product, quantity, features, 
            card_type, card_name, card_number, card_expiry, 
            order_cost, order_status, order_time
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'PENDING', NOW())";

        // Prepare the statement
        $stmt = @mysqli_prepare($conn, $sql);

        // Check if the preparation was successful
        if (!$stmt) {
            echo "<p class=\"wrong\">Failed to prepare statement: " . mysqli_error($conn) . "</p>";
            exit();
        } else {
            // Bind parameters for single product structure
            // s=string, i=integer, d=double
            mysqli_stmt_bind_param($stmt, "sssssssssssisssssd", 
                $first_name, $last_name, $phone, $email, $address, $suburb, $state, $postcode,
                $contact, $comment, $product_range, $quantity, $features_string,
                $card_type, $card_name, $card_number, $card_expiry,
                $total_cost
            );

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            $order_id = mysqli_insert_id($conn);
            
            // Store order details in session for receipt page
            $_SESSION['order_id'] = $order_id;
            $_SESSION['receipt_data'] = [
                'order_id' => $order_id,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'phone' => $phone,
                'email' => $email,
                'address' => $address,
                'suburb' => $suburb,
                'state' => $state,
                'postcode' => $postcode,
                'contact' => $contact,
                'comment' => $comment,
                'product_range' => $product_range,
                'product_name' => $product_names[$product_range],
                'quantity' => $quantity,
                'features' => $features_string,
                'card_type' => $card_type,
                'card_name' => $card_name,
                'subtotal' => $subtotal,
                'features_cost' => $features_cost,
                'tax' => $tax,
                'total_cost' => $total_cost,
                'order_status' => 'PENDING',
                'order_time' => date('Y-m-d H:i:s')
            ];
            
            // Clear the enquiry and payment session data
            unset($_SESSION['enquiry_data']);
            unset($_SESSION['payment_data']);
            unset($_SESSION['features_data']);
            
            // Close the statement
            mysqli_stmt_close($stmt);
            
            // Close the database connection
            mysqli_close($conn);
            
            // Redirect to receipt page
            header("Location: receipt.php");
            exit();
        } else {
            // If execution failed, display error message
            echo "<p class=\"wrong\">Error inserting order: " . mysqli_error($conn) . "</p>";
            
            // Free resources even on failure
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            exit();
        }
    }
    }
}
?>
