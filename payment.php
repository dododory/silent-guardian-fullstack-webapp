<!-- File Name: payment.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 29/08/2025
    Last updated: 02/11/2025
    Description: The payment page of a company "Silent Guardian"
-->

<?php
session_start();

// Check if enquiry data exists in session
if (!isset($_SESSION['enquiry_data'])) {
    // Back to enquiry page if accessed directly without form data
    header("Location: enquiry.php");
    exit();
}

// Get validated enquiry data and optional features from session
$enquiry_data = $_SESSION['enquiry_data'];
$features_data = isset($_SESSION['features_data']) ? $_SESSION['features_data'] : array();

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

// Calculate subtotal
$product_price = isset($product_prices[$enquiry_data['product_range']]) ? $product_prices[$enquiry_data['product_range']] : 0;
$quantity = intval($enquiry_data['quantity']);
$subtotal = $product_price * $quantity;

$features_cost = 0;
$selected_features = array();

// Calculate features cost
foreach ($features_data as $product_key => $features) {
    if (is_array($features)) {
        foreach ($features as $feature) {
            if (isset($feature_prices[$feature])) {
                $features_cost =  $features_cost + $feature_prices[$feature];
                $selected_features[] = array(
                    'name' => $feature,
                    'price' => $feature_prices[$feature]
                );
            }
        }
    }
}

$tax = ($subtotal + $features_cost) * 0.1; // 10% tax
$total = $subtotal + $features_cost + $tax;

// Get product name for display
$product_names = array(
    'product1' => 'INKBIRDPLUS Portable Carbon Monoxide Detector',
    'product2' => 'Fire Pro Carbon Monoxide Alarm',
    'product3' => 'Quell Worry-Free Carbon Monoxide Alarm'
);
$product_name = isset($product_names[$enquiry_data['product_range']]) ? $product_names[$enquiry_data['product_range']] : 'Unknown Product';

// Error message string for overall validation status
$errMsg = "";
// Sanitized payment form data storage
$payment_data = array(
    'card_type' => '',
    'card_name' => '',
    'card_number' => '',
    'card_expiry' => '',
    'card_cvv' => ''
);

// Check if form is submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // First name - required field, max 25 characters, alpha only
    if ($enquiry_data['first_name'] == "") {
        $errMsg = $errMsg . "<p>Please enter your first name.</p>";
    } elseif (strlen($enquiry_data['first_name']) > 25) {
        $errMsg = $errMsg . "<p>First name must be less than 25 characters.</p>";
    } elseif (!preg_match("/^[a-zA-Z\s\-]+$/", $enquiry_data['first_name'])) {
        $errMsg = $errMsg . "<p>First name must only contain alpha characters, spaces or hyphens.</p>";
    }
    
    // Last name - required field, max 25 characters, alpha only
    if ($enquiry_data['last_name'] == "") {
        $errMsg = $errMsg . "<p>Please enter your last name.</p>";
    } elseif (strlen($enquiry_data['last_name']) > 25) {
        $errMsg = $errMsg . "<p>Last name must be less than 25 characters.</p>";
    } elseif (!preg_match("/^[a-zA-Z\s\-]+$/", $enquiry_data['last_name'])) {
        $errMsg = $errMsg . "<p>Last name must only contain alpha characters, spaces or hyphens.</p>";
    }
    
    // Phone number - required field, exactly 10 digits starting with 04
    if ($enquiry_data['phone'] == "") {
        $errMsg = $errMsg . "<p>Please enter your phone number.</p>";
    } elseif (!preg_match("/^04[0-9]{8}$/", $enquiry_data['phone'])) {
        $errMsg = $errMsg . "<p>Phone number must be 10 digits (starting with 04).</p>";
    }
    
    // Email address - required field, valid email format
    if ($enquiry_data['email'] == "") {
        $errMsg = $errMsg . "<p>Please enter your email address.</p>";
    } elseif (!filter_var($enquiry_data['email'], FILTER_VALIDATE_EMAIL)) {
        $errMsg = $errMsg . "<p>Please enter a valid email address.</p>";
    }
    
    // Aaddress - required field, max 40 characters
    if ($enquiry_data['address'] == "") {
        $errMsg = $errMsg . "<p>Please enter your street address.</p>";
    } elseif (strlen($enquiry_data['address']) > 40) {
        $errMsg = $errMsg . "<p>Street address must be less than 40 characters.</p>";
    }
    
    // Suburb - required field, max 20 characters
    if ($enquiry_data['suburb'] == "") {
        $errMsg = $errMsg . "<p>Please enter your suburb.</p>";
    } elseif (strlen($enquiry_data['suburb']) > 20) {
        $errMsg = $errMsg . "<p>Suburb must be less than 20 characters.</p>";
    }
    
    // State - required field, valid state code
    $valid_states = array('VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT');
    if ($enquiry_data['state'] == "") {
        $errMsg = $errMsg . "<p>Please select your state.</p>";
    } elseif (!in_array($enquiry_data['state'], $valid_states)) {
        $errMsg = $errMsg . "<p>Please select a valid Australian state.</p>";
    }
    
    // Postcode - required field, exactly 4 digits
    if ($enquiry_data['postcode'] == "") {
        $errMsg = $errMsg . "<p>Please enter your postcode.</p>";
    } elseif (!preg_match("/^[0-9]{4}$/", $enquiry_data['postcode'])) {
        $errMsg = $errMsg . "<p>Postcode must be exactly 4 digits.</p>";
    } else {
        // Postcode must match state - only validate if state is valid
        if (in_array($enquiry_data['state'], $valid_states)) {
            $state_postcode_map = [
                'VIC' => ['3','8'],
                'NSW' => ['1','2'],
                'QLD' => ['4','9'],
                'SA'  => ['5'],
                'WA'  => ['6'],
                'TAS' => ['7'],
                'NT'  => ['0'],
                'ACT' => ['0','2']
            ];
            $pc_first = substr($enquiry_data['postcode'], 0, 1);
            if (!in_array($pc_first, $state_postcode_map[$enquiry_data['state']])) {
                $errMsg = $errMsg . "<p>Postcode does not match the selected state.</p>";
            }
        }
    }

    // Product selection - required field
    if ($enquiry_data['product_range'] == "") {
        $errMsg = $errMsg . "<p>Please select a product.</p>";
    }
    
    // Quantity - required field, positive integer between 1-100
    if ($enquiry_data['quantity'] == "") {
        $errMsg = $errMsg . "<p>Please enter product quantity.</p>";
    } elseif (!ctype_digit($enquiry_data['quantity'])) {
        $errMsg = $errMsg . "<p>Product quantity must be a positive integer.</p>";
    } elseif (intval($enquiry_data['quantity']) < 1) {
        $errMsg = $errMsg . "<p>Product quantity must be at least 1.</p>";
    } elseif (intval($enquiry_data['quantity']) > 100) {
        $errMsg = $errMsg . "<p>Quantity must be less than 100.</p>";
    }
    
    // Validate payment data
    $payment_data['card_type'] = trim(isset($_POST['card_type']) ? $_POST['card_type'] : '');
    $payment_data['card_name'] = trim(isset($_POST['card_name']) ? $_POST['card_name'] : '');
    $payment_data['card_number'] = trim(isset($_POST['card_number']) ? $_POST['card_number'] : '');
    $payment_data['card_expiry'] = trim(isset($_POST['card_expiry']) ? $_POST['card_expiry'] : '');
    $payment_data['card_cvv'] = trim(isset($_POST['card_cvv']) ? $_POST['card_cvv'] : '');
    
    // Card type selection - required field
    if ($payment_data['card_type'] == "") {
        $errMsg = $errMsg . "<p>Please select a card type.</p>";
    }
    
    // Cardholder name - required, max 40 characters, alpha and spaces only
    if ($payment_data['card_name'] == "") {
        $errMsg = $errMsg . "<p>Please enter the name on the card.</p>";
    } elseif (strlen($payment_data['card_name']) > 40) {
        $errMsg = $errMsg . "<p>Name on card must be less than 40 characters.</p>";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $payment_data['card_name'])) {
        $errMsg = $errMsg . "<p>Name on card must only contain alpha characters and spaces.</p>";
    }
    
    // Card number - required, 15-16 digits, must match selected card type
    if ($payment_data['card_number'] == "") {
        $errMsg = $errMsg . "<p>Please enter your card number.</p>";
    } elseif (!preg_match("/^[0-9]{15,16}$/", $payment_data['card_number'])) {
        $errMsg = $errMsg . "<p>Card number must be 15 or 16 digits.</p>";
    } else {
        // Vverify card number length matches selected card type
        $card_length = strlen($payment_data['card_number']);
        $card_type = $payment_data['card_type'];
        
        if ($card_type == 'Amex' && $card_length !== 15) {
            $errMsg = $errMsg . "<p>American Express cards must have exactly 15 digits.</p>";
        } elseif (($card_type == 'Visa' || $card_type == 'Mastercard') && $card_length !== 16) {
            $errMsg = $errMsg . "<p>Visa and Mastercard must have exactly 16 digits.</p>";
        }
    }
    
    // Expiry date - required, MM-YY format, must be future date
    if ($payment_data['card_expiry'] == "") {
        $errMsg = $errMsg . "<p>Please enter your card's expiry date.</p>";
    } elseif (!preg_match("/^(0[1-9]|1[0-2])-[0-9]{2}$/", $payment_data['card_expiry'])) {
        $errMsg = $errMsg . "<p>Expiry date must be in MM-YY format.</p>";
    } else {
        // Verify expiry date is in the future
        list($month, $year) = explode('-', $payment_data['card_expiry']);
        $expiry_date = new DateTime("20" . $year . "-" . $month . "-01");
        $current_date = new DateTime();
        if ($expiry_date < $current_date) {
            $errMsg = $errMsg . "<p>Your credit card has expired.</p>";
        }
    }
    
    // CVV - required field, exactly 3 digits
    if ($payment_data['card_cvv'] == "") {
        $errMsg = $errMsg . "<p>Please enter your card's CVV.</p>";
    } elseif (!preg_match("/^[0-9]{3}$/", $payment_data['card_cvv'])) {
        $errMsg = $errMsg . "<p>CVV must be exactly 3 digits.</p>";
    }
    
    // Validation results message
    if ($errMsg == "") {
        // Upon successful validation, store payment data in session
        $_SESSION['payment_data'] = $payment_data;
        $_SESSION['order_total'] = $total;
        
        // Redirect to order processing page
        header("Location: process_order.php");
        exit();
    }
}

// Function to retain payment values
function retainPaymentValue($field) {
    global $payment_data;
    if (isset($payment_data[$field])) {
        echo htmlspecialchars($payment_data[$field]);
    }
}

// Function to retain payment select option
function retainPaymentSelected($field, $value) {
    global $payment_data;
    if (isset($payment_data[$field]) && $payment_data[$field] === $value) {
        echo 'selected';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="company_title" content="Silent Guardian">
    <meta name="description" content="smart carbon monoxide detector">
    <meta name="keywords" content="smart carbon monoxide, detector, safety, alarm">
    <!--viewport responsive layout-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment page - Silent Guardian</title>
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    <script src="scripts/enhancements.js"></script>
</head>

<body class="payment">
<?php include 'header.inc';?>

    <main class="payment">
        <!--form submition to the server-side script-->
        <form id="paymentForm" action="payment.php" method="post" novalidate>
            <!--order summary-->
            <fieldset class="order_summary">
                <legend><h2>Order Summary</h2></legend>
                <!--shipping info-->
                <div class="shipping_info">
                    <h3>Customer Information</h3>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($enquiry_data['first_name'] . ' ' . $enquiry_data['last_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($enquiry_data['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($enquiry_data['phone']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($enquiry_data['address'] . ', ' . $enquiry_data['suburb'] . ' ' . $enquiry_data['state'] . ' ' . $enquiry_data['postcode']); ?></p>
                    <p><strong>Preferred Contact:</strong> <?php echo htmlspecialchars(ucfirst($enquiry_data['contact'])); ?></p>
                </div>
                
                <!--comment section-->
                <?php if (!empty($enquiry_data['comment'])): ?>
                <div class="comment_section">
                    <h3>Customer Comment</h3>
                    <p class="comment_text"><?php echo htmlspecialchars($enquiry_data['comment']); ?></p>
                </div>
                <?php endif; ?>
                
                <!--product details-->
                <h3>Product Details</h3>
                <table class="product_table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo htmlspecialchars($product_name); ?></td>
                            <td><?php echo htmlspecialchars($quantity); ?></td>
                            <td>$<?php echo number_format($product_price, 2); ?></td>
                        </tr>
                    </tbody>
                </table>
                
                <!--feature details-->
                <?php if (!empty($selected_features)): ?>
                <div class="feature_details">
                    <h4>Selected Features</h4>
                    <?php foreach ($selected_features as $feature): ?>
                        <?php
                        $feature_names = array(
                            'co' => 'Constant CO reminders',
                            'battery' => '10-year battery with digital display',
                            'detection' => 'Temperature and humidity detection'
                        );
                        $feature_display_name = isset($feature_names[$feature['name']]) ? $feature_names[$feature['name']] : $feature['name'];
                        ?>
                        <p><?php echo htmlspecialchars($feature_display_name); ?>: +$<?php echo number_format($feature['price'], 2); ?></p>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <!--price summary-->
                <h3>Price Summary</h3>
                <div class="price_summary">
                    <p>Subtotal: <span>$<?php echo number_format($subtotal, 2); ?></span></p>
                    <p>Product Features: <span>$<?php echo number_format($features_cost, 2); ?></span></p>
                    <p>Shipping: <span>$0.00</span></p>
                    <p>Tax (10%): <span>$<?php echo number_format($tax, 2); ?></span></p>
                    <p class="total_price"><strong>Total: <span>$<?php echo number_format($total, 2); ?></span></strong></p>
                </div>
            </fieldset>
            <!--payment form-->
            <div class="payment_info">
                <?php 
                // Display overall validation error messages if any exist
                if ($errMsg != "") {
                    echo '<div class="error_messages">' . $errMsg . '</div>';
                }
                ?>
                <fieldset>
                    <legend>Payment Information</legend>
                    <label for="card_type">Credit Card Type:</label>
                    <select name="card_type" id="card_type">
                        <option value="" <?php if ($payment_data['card_type'] == "") echo 'selected'; ?>>Please select credit card type</option>
                        <option value="Visa" <?php retainPaymentSelected('card_type', 'Visa'); ?>>Visa</option>
                        <option value="Mastercard" <?php retainPaymentSelected('card_type', 'Mastercard'); ?>>Mastercard</option>
                        <option value="Amex" <?php retainPaymentSelected('card_type', 'Amex'); ?>>American Express</option>
                    </select>
                    
                    <label for="card_name">Name on Card:</label>
                    <input type="text" id="card_name" name="card_name" value="<?php retainPaymentValue('card_name'); ?>">
                    
                    <label for="card_number">Card Number:</label>
                    <input type="text" id="card_number" name="card_number" value="<?php retainPaymentValue('card_number'); ?>">
                    
                    <label for="card_expiry">Expiry Date (MM-YY):</label>
                    <input type="text" id="card_expiry" name="card_expiry" placeholder="MM-YY" value="<?php retainPaymentValue('card_expiry'); ?>">
                    
                    <label for="card_cvv">CVV:</label>
                    <input type="text" id="card_cvv" name="card_cvv" value="<?php retainPaymentValue('card_cvv'); ?>">
                </fieldset>

                <!--check out & cancel button-->
                <div class="button_group">
                    <button type="submit">Check Out</button>
                    <a href="enquiry.php" class="btn_cancel">Cancel Order</a>
                </div>
            </div>
        </form>
    </main>

<?php include 'footer.inc';?>

</body>
</html>
