<!--
    File Name: receipt.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 29/08/2025
    Last updated: 02/11/2025
    Description: Display order receipt after successful processing
-->

<?php
session_start();

// Check if receipt data exists in session
if (!isset($_SESSION['order_id']) || !isset($_SESSION['receipt_data'])) {
    // Redirect to home if accessed directly
    header("Location: index.php");
    exit();
}

// Get order data from session
$order_id = $_SESSION['order_id'];
$order = $_SESSION['receipt_data'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Order confirmation receipt for Silent Guardian home security products">
    <meta name="keywords" content="security, home security, silent guardian, order confirmation">
    <meta name="author" content="Silent Guardian">
    <title>Order Receipt - Silent Guardian</title>
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    <script src="scripts/enhancements.js"></script>
</head>
<body class="receipt_page">
<?php include 'header.inc';?>

    <main class="receipt_main">
        <div class="receipt_container">
            <div class="receipt_header">
                <h1>Order Confirmed</h1>
                <p>Thank you for your purchase!</p>
            </div>

            <div class="receipt_section">
                <h2>Order Details</h2>
                <table class="receipt_table">
                    <tr>
                        <td>Order ID:</td>
                        <!-- display order id -->
                        <td>#<?php echo htmlspecialchars($order_id); ?></td>
                    </tr>
                    <tr>
                        <td>Order Status:</td>
                        <!-- display order status -->
                        <td><span class="order_status_badge"><?php echo htmlspecialchars($order['order_status']); ?></span></td>
                    </tr>
                    <tr>
                        <td>Total Amount:</td>
                        <!-- display order total cost -->
                        <td class="order_total">$<?php echo number_format($order['total_cost'], 2); ?></td>
                    </tr>
                </table>
            </div>

            <div class="receipt_section">
                <h2>Customer Information</h2>
                <table class="receipt_table">
                    <tr>
                        <td>Name:</td>
                        <!-- display customer name -->
                        <td><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></td>
                    </tr>
                    <tr>
                        <td>Email:</td>
                        <!-- display customer email -->
                        <td><?php echo htmlspecialchars($order['email']); ?></td>
                    </tr>
                    <tr>
                        <td>Phone:</td>
                        <!-- display customer phone -->
                        <td><?php echo htmlspecialchars($order['phone']); ?></td>
                    </tr>
                    <tr>
                        <td>Delivery Address:</td>
                        <td>
                            <!-- display customer address -->
                            <?php 
                            echo htmlspecialchars($order['address']) . '<br>';
                            echo htmlspecialchars($order['suburb']) . ', ' . htmlspecialchars($order['state']) . ' ' . htmlspecialchars($order['postcode']);
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Preferred Contact:</td>
                        <!-- display preferred contact -->
                        <td><?php echo htmlspecialchars(ucfirst($order['contact'])); ?></td>
                    </tr>
                    <!-- display customer comments if any -->
                    <?php if (!empty($order['comment'])): ?>
                    <tr>
                        <td>Comments:</td>
                        <!-- display customer comments -->
                        <td><?php echo nl2br(htmlspecialchars($order['comment'])); ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>

            <div class="receipt_section">
                <h2>Products Ordered</h2>
                <table class="receipt_table">
                    <tr>
                        <td>Product:</td>
                        <!-- display product name -->
                        <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                    </tr>
                    <tr>
                        <td>Quantity:</td>
                        <!-- display product quantity -->
                        <td><?php echo htmlspecialchars($order['quantity']); ?></td>
                    </tr>
                    <tr>
                        <td>Subtotal:</td>
                        <!-- display product subtotal -->
                        <td>$<?php echo number_format($order['subtotal'], 2); ?></td>
                    </tr>
                    <!-- display product features if any -->
                    <?php if (!empty($order['features'])): ?>
                    <tr>
                        <td>Additional Features:</td>
                        <!-- display product features -->
                        <td><?php echo htmlspecialchars($order['features']); ?></td>
                    </tr>
                    <tr>
                        <td>Features Cost:</td>
                        <!-- display features cost -->
                        <td>$<?php echo number_format($order['features_cost'], 2); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td>Tax (10%):</td>
                        <!-- display tax -->
                        <td>$<?php echo number_format($order['tax'], 2); ?></td>
                    </tr>
                </table>
            </div>

            <div class="receipt_section">
                <h2>Payment Information</h2>
                <table class="receipt_table">
                    <tr>
                        <td>Card Type:</td>
                        <!-- display card type -->
                        <td><?php echo htmlspecialchars($order['card_type']); ?></td>
                    </tr>
                </table>
            </div>

            <div class="receipt_actions">
                <a href="index.php" class="receipt_button">Return to Home</a>
            </div>
        </div>
    </main>

<?php include 'footer.inc';?>
</body>
</html>
