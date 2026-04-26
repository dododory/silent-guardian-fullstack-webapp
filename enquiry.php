<?php
/*
    File Name: enquiry.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 19/08/2025
    Last updated: 03/11/2025
    Description: The enquiry page of a company "Silent Guardian"
*/

// Initialize form data storage
$form_data = array();

// Check if form is submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitise all input data from the form submission
    $form_data['first_name'] = trim(isset($_POST['first_name']) ? $_POST['first_name'] : '');
    $form_data['last_name'] = trim(isset($_POST['last_name']) ? $_POST['last_name'] : '');
    $form_data['phone'] = trim(isset($_POST['phone']) ? $_POST['phone'] : '');
    $form_data['email'] = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $form_data['address'] = trim(isset($_POST['address']) ? $_POST['address'] : '');
    $form_data['suburb'] = trim(isset($_POST['suburb']) ? $_POST['suburb'] : '');
    $form_data['state'] = trim(isset($_POST['state']) ? $_POST['state'] : '');
    $form_data['postcode'] = trim(isset($_POST['postcode']) ? $_POST['postcode'] : '');
    $form_data['contact'] = trim(isset($_POST['contact']) ? $_POST['contact'] : '');
    $form_data['comment'] = trim(isset($_POST['comment']) ? $_POST['comment'] : '');
    $form_data['product_range'] = trim(isset($_POST['product_range']) ? $_POST['product_range'] : '');
    $form_data['quantity'] = trim(isset($_POST['quantity']) ? $_POST['quantity'] : '');
    
    // Store form data in session and redirect to payment page (no validation here)
    session_start();
    $_SESSION['enquiry_data'] = $form_data;
    
    // Handle features
    $features = array();
    if (isset($_POST['product1_features'])) {
        $features['product1_features'] = $_POST['product1_features'];
    }
    if (isset($_POST['product2_features'])) {
        $features['product2_features'] = $_POST['product2_features'];
    }
    if (isset($_POST['product3_features'])) {
        $features['product3_features'] = $_POST['product3_features'];
    }
    $_SESSION['features_data'] = $features;
    
    // Redirect to payment page for validation
    header("Location: payment.php");
    exit();
}

// Function to retain form values (for user experience)
function retainValue($field) {
    global $form_data;
    if (isset($form_data[$field])) {
        echo htmlspecialchars($form_data[$field]);
    }
}

// Function to retain checkbox state
function retainChecked($field, $value) {
    if (isset($_POST[$field]) && in_array($value, (array)$_POST[$field])) {
        echo 'checked';
    }
}

// Function to retain radio button state
function retainRadio($field, $value) {
    global $form_data;
    if (isset($form_data[$field]) && $form_data[$field] === $value) {
        echo 'checked';
    }
}

// Function to retain select option state
function retainSelected($field, $value) {
    global $form_data;
    if (isset($form_data[$field]) && $form_data[$field] === $value) {
        echo 'selected';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="company_title" content="Silent Guardian">
    <meta name="description" content="smart carbon monoxide detector enquiry">
    <meta name="keywords" content="smart carbon monoxide, detector, safety, alarm">
    <!--viewport responsive layout-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enquiry page - Silent Guardian</title>
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
</head>

<body class="enquiry_page">
    <?php include 'header.inc'; ?>

    <main class="enquiry_page">
        <form id="enquiryForm" method="post" action="enquiry.php" novalidate>
            <!--enquiry product form-->
            <fieldset class="form_main">
                <legend><h1>Enquire about your product</h1></legend>
                <p>
                    <label for="first_name">First Name</label>
                    <input type="text" name="first_name" id="first_name" value="<?php retainValue('first_name'); ?>">
                </p>
                <p>
                    <label for="last_name">Last Name</label>
                    <input type="text" name="last_name" id="last_name" value="<?php retainValue('last_name'); ?>">
                </p>
                <p>
                    <label for="phone">Phone Number</label>
                    <input type="text" name="phone" id="phone" placeholder="04xxxxxxxx" value="<?php retainValue('phone'); ?>">
                </p>
                <p>
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?php retainValue('email'); ?>">
                </p>
                
                <!--address form-->
                <fieldset class="form_address">
                    <legend>Address</legend>
                    <p>
                        <label for="address">Street address</label>
                        <input type="text" name="address" id="address" value="<?php retainValue('address'); ?>">
                    </p>
                    <p>
                        <label for="suburb">Suburb/town</label>
                        <input type="text" name="suburb" id="suburb" value="<?php retainValue('suburb'); ?>">
                    </p>
                    <p>
                        <label for="state">State</label>
                        <select name="state" id="state">
                            <option value="">Please Select</option>
                            <option value="VIC" <?php retainSelected('state', 'VIC'); ?>>VIC</option>
                            <option value="NSW" <?php retainSelected('state', 'NSW'); ?>>NSW</option>
                            <option value="QLD" <?php retainSelected('state', 'QLD'); ?>>QLD</option>
                            <option value="NT" <?php retainSelected('state', 'NT'); ?>>NT</option>
                            <option value="WA" <?php retainSelected('state', 'WA'); ?>>WA</option>
                            <option value="SA" <?php retainSelected('state', 'SA'); ?>>SA</option>
                            <option value="TAS" <?php retainSelected('state', 'TAS'); ?>>TAS</option>
                            <option value="ACT" <?php retainSelected('state', 'ACT'); ?>>ACT</option>
                        </select>
                    </p>
                    <p>
                        <label for="postcode">Postcode</label>
                        <input type="text" name="postcode" id="postcode" value="<?php retainValue('postcode'); ?>">
                    </p>
                </fieldset>

                <!--preferred contact radio form-->
                <div class="form_radio">
                    <h3>Preferred Contact</h3>
                    <label><input type="radio" name="contact" value="email" <?php retainRadio('contact', 'email'); ?>> Email</label>
                    <label><input type="radio" name="contact" value="post" <?php retainRadio('contact', 'post'); ?>> Post</label>
                    <label><input type="radio" name="contact" value="phone" <?php retainRadio('contact', 'phone'); ?>> Phone</label>
                </div>

                <!--comment textarea-->
                <div class="comment_area">
                    <label for="comment">Comment :</label>
                    <textarea name="comment" id="comment" placeholder="Please specify any particular aspects you are interested in..."><?php retainValue('comment'); ?></textarea>
                </div>

            </fieldset>

            <!--select product & services-->
            <fieldset class="product_services">
                <legend><h1>Product Information</h1></legend>
                
                <!--product selection-->
                <div class="form_section">
                    <label for="product_range"><strong>Product Selection:</strong></label>
                    <select name="product_range" id="product_range">
                        <option value="">Select a product</option>
                        <option value="product1" <?php retainSelected('product_range', 'product1'); ?>>INKBIRDPLUS Portable Carbon Monoxide Detector - $79</option>
                        <option value="product2" <?php retainSelected('product_range', 'product2'); ?>>Fire Pro Carbon Monoxide Alarm - $29</option>
                        <option value="product3" <?php retainSelected('product_range', 'product3'); ?>>Quell Worry-Free Carbon Monoxide Alarm - $54</option>
                    </select>
                
                    <!--quantity input-->
                    <div class="quantity">
                        <label for="quantity"><strong>Quantity:</strong></label>
                        <input type="text" name="quantity" id="quantity" placeholder="Enter quantity" value="<?php retainValue('quantity'); ?>">
                    </div>
                
                    <!--product features-->
                    <div class="select_features">
                        <p><strong>Product Features (Optional):</strong></p>
                        <div class="features">
                            <label><input type="checkbox" name="product1_features[]" value="co" <?php retainChecked('product1_features', 'co'); ?>> Constant CO reminders (+$19)</label>
                            <label><input type="checkbox" name="product2_features[]" value="battery" <?php retainChecked('product2_features', 'battery'); ?>> 10-year battery with digital display (+$15)</label>
                            <label><input type="checkbox" name="product3_features[]" value="detection" <?php retainChecked('product3_features', 'detection'); ?>> Temperature and humidity detection (+$49)</label>
                        </div>
                    </div>
                </div>
            </fieldset>

            <!--pay now button-->
            <div class="submit">
                <input type="submit" value="Pay Now">
            </div>
        </form>
    </main>

    <?php include 'footer.inc'; ?>

    <script src="scripts/enhancements.js"></script>
</body>
</html>