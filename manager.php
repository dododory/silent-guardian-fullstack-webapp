<!--
    File Name: manager.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 28/10/2025
    Last updated: 02/11/2025
    Description: Manager Dashboard with Authentication and Advanced Reports (Enhancements3)
-->
<?php
session_start();

// Authentication check - redirect if not logged in
if (!isset($_SESSION['manager_id'])) {
    header('Location: manager_login.php');
    exit();
}

// CSRF Protection - Generate token if not exists
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf'];

require_once('settings.php');

// Initialize variables
$errMsg = "";
$message = "";

// Handle order status updates
if (isset($_POST['update_status'])) {
    // CSRF token validation
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        die('Invalid CSRF token');
    }
    
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['new_status'];
    
    $valid_statuses = array('PENDING', 'FULFILLED', 'PAID', 'ARCHIVED');
    if (in_array($new_status, $valid_statuses)) {
        $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
        if ($conn) {
            $stmt = mysqli_prepare($conn, "UPDATE orders SET order_status = ? WHERE order_id = ?");
            mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
            if (mysqli_stmt_execute($stmt)) {
                $message = "Order #$order_id status updated to $new_status successfully!";
            } else {
                $errMsg = $errMsg . "Error updating order status.";
            }
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
        } else {
            $errMsg = $errMsg . "Database connection error.";
        }
    }
}

// Handle order cancellation
if (isset($_POST['cancel_order'])) {
    // CSRF token validation
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        die('Invalid CSRF token');
    }
    
    $order_id = intval($_POST['order_id']);
    $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
    if ($conn) {
        // Only delete PENDING orders
        $stmt = mysqli_prepare($conn, "DELETE FROM orders WHERE order_id = ? AND order_status = 'PENDING'");
        mysqli_stmt_bind_param($stmt, "i", $order_id);
        mysqli_stmt_execute($stmt);
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $message = "Order #$order_id has been cancelled (deleted).";
        } else {
            $errMsg = $errMsg . "<p>Only PENDING orders can be cancelled.</p>";
        }
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    } else {
        $errMsg = $errMsg . "<p>Database connection error.</p>";
    }
}

// Get search and filter parameters
$search_type = isset($_GET['search_type']) ? $_GET['search_type'] : 'all';
$search_value = isset($_GET['search_value']) ? trim($_GET['search_value']) : '';
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'order_time';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manager Dashboard - Silent Guardian</title>
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    <script src="scripts/enhancements.js"></script>
</head>
<body class="manager_page">
    <?php include 'header.inc'; ?>
    
    <main class="manager_page">
        <div class="manager_container">
            <div class="manager_header">
                <h1>Manager Dashboard</h1>
                <div class="manager-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['manager_username']); ?>!</span>
                    <a href="manager_logout.php" class="btn btn_secondary">Logout</a>
                </div>
            </div>
            
            <?php if ($message != ""): ?>
                <div class="success">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($errMsg != ""): ?>
                <div class="error">
                    <?php echo $errMsg; ?>
                </div>
            <?php endif; ?>

            <!-- Advanced Reports Section -->
            <section class="reports-section">
                <h2>Advanced Business Reports</h2>
                
                <?php
                $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
                if ($conn) {
                    // Most Popular Products
                    echo "<div class='report-card'>";
                    echo "<h3>Most Popular Products</h3>";
                    $query = "SELECT product, COUNT(*) as order_count, AVG(order_cost) as avg_cost FROM orders GROUP BY product ORDER BY order_count DESC";
                    $result = mysqli_query($conn, $query);
                    if ($result && mysqli_num_rows($result) > 0) {
                        echo "<table class='report-table'>";
                        echo "<tr><th>Product</th><th>Orders</th><th>Avg Cost</th></tr>";
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['product']) . "</td>";
                            echo "<td>" . $row['order_count'] . "</td>";
                            echo "<td>$" . number_format($row['avg_cost'], 2) . "</td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<p>No product data available.</p>";
                    }
                    echo "</div>";
                    
                    // Recent Orders
                    echo "<div class='report-card'>";
                    echo "<h3>Recent Orders (Last 30 Days)</h3>";
                    $query = "SELECT DATE(order_time) as order_date, COUNT(*) as daily_orders, SUM(order_cost) as daily_revenue FROM orders WHERE order_time >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY DATE(order_time) ORDER BY order_date DESC";
                    $result = mysqli_query($conn, $query);
                    if ($result && mysqli_num_rows($result) > 0) {
                        echo "<table class='report-table'>";
                        echo "<tr><th>Date</th><th>Orders</th><th>Revenue</th></tr>";
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['order_date'] . "</td>";
                            echo "<td>" . $row['daily_orders'] . "</td>";
                            echo "<td>$" . number_format($row['daily_revenue'], 2) . "</td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<p>No orders in the last 30 days.</p>";
                    }
                    echo "</div>";

                    // Order Status Summary
                    echo "<div class='report-card'>";
                    echo "<h3>Order Status Overview</h3>";
                    $query = "SELECT order_status, COUNT(*) as status_count, AVG(order_cost) as avg_cost FROM orders GROUP BY order_status ORDER BY status_count DESC";
                    $result = mysqli_query($conn, $query);
                    if ($result && mysqli_num_rows($result) > 0) {
                        echo "<table class='report-table'>";
                        echo "<tr><th>Status</th><th>Count</th><th>Avg Cost</th></tr>";
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['order_status']) . "</td>";
                            echo "<td>" . $row['status_count'] . "</td>";
                            echo "<td>$" . number_format($row['avg_cost'], 2) . "</td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "<p>No order status data available.</p>";
                    }
                        echo "</table>";
                    }
                    echo "</div>";
                }
                ?>
            </section>

            <!-- Order Management Section -->
            <section class="order-management">
                <h2>Order Management</h2>
                
                <!-- Search and Filter Form -->
                <form method="get" action="manager.php" class="search-form">
                    <fieldset>
                        <legend>Search Orders</legend>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="search_type">Search By:</label>
                                <select id="search_type" name="search_type">
                                    <option value="all" <?php echo ($search_type == 'all') ? 'selected' : ''; ?>>All Orders</option>
                                    <option value="customer" <?php echo ($search_type == 'customer') ? 'selected' : ''; ?>>Customer Name</option>
                                    <option value="product" <?php echo ($search_type == 'product') ? 'selected' : ''; ?>>Product</option>
                                    <option value="cost" <?php echo ($search_type == 'cost') ? 'selected' : ''; ?>>Cost</option>
                                    <option value="status" <?php echo ($search_type == 'status') ? 'selected' : ''; ?>>Status</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="search_value">Search Value:</label>
                                <input type="text" 
                                       id="search_value" 
                                       name="search_value" 
                                       value="<?php echo htmlspecialchars($search_value); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="sort_by">Sort By:</label>
                                <select id="sort_by" name="sort_by">
                                    <option value="order_time" <?php echo ($sort_by == 'order_time') ? 'selected' : ''; ?>>Order Time</option>
                                    <option value="customer" <?php echo ($sort_by == 'customer') ? 'selected' : ''; ?>>Customer</option>
                                    <option value="product" <?php echo ($sort_by == 'product') ? 'selected' : ''; ?>>Product</option>
                                    <option value="cost" <?php echo ($sort_by == 'cost') ? 'selected' : ''; ?>>Cost</option>
                                    <option value="status" <?php echo ($sort_by == 'status') ? 'selected' : ''; ?>>Status</option>
                                </select>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn_primary">Search</button>
                                <a href="manager.php" class="btn btn_secondary">Reset</a>
                            </div>
                        </div>
                    </fieldset>
                </form>

                <!-- Orders Table -->
                <div class="orders-table-container">
                    <?php
                    if ($conn) {
                        // Build query with search and sort
                        $query = "SELECT * FROM orders";
                        $where_conditions = array();
                        
                        if ($search_type != 'all' && $search_value != "") {
                            $search_value_escaped = mysqli_real_escape_string($conn, $search_value);
                            switch($search_type) {
                                case 'customer':
                                    $where_conditions[] = "(first_name LIKE '%$search_value_escaped%' OR last_name LIKE '%$search_value_escaped%')";
                                    break;
                                case 'product':
                                    $where_conditions[] = "product LIKE '%$search_value_escaped%'";
                                    break;
                                case 'cost':
                                    if (is_numeric($search_value)) {
                                        $where_conditions[] = "order_cost = $search_value";
                                    }
                                    break;
                                case 'status':
                                    $where_conditions[] = "order_status = '$search_value_escaped'";
                                    break;
                            }
                        }
                        
                        if (!empty($where_conditions)) {
                            $query = $query . " WHERE " . implode(" AND ", $where_conditions);
                        }
                        
                        // Add sorting
                        switch($sort_by) {
                            case 'customer':
                                $query = $query . " ORDER BY last_name, first_name";
                                break;
                            case 'product':
                                $query = $query . " ORDER BY product";
                                break;
                            case 'cost':
                                $query = $query . " ORDER BY order_cost DESC";
                                break;
                            case 'status':
                                $query = $query . " ORDER BY order_status";
                                break;
                            default:
                                $query = $query . " ORDER BY order_time DESC";
                        }
                        
                        $result = mysqli_query($conn, $query);
                        
                        if ($result && mysqli_num_rows($result) > 0) {
                            echo "<table class='orders_table'>";
                            echo "<thead>";
                            echo "<tr>";
                            echo "<th>Order ID</th>";
                            echo "<th>Customer</th>";
                            echo "<th>Email</th>";
                            echo "<th>Product</th>";
                            echo "<th>Quantity</th>";
                            echo "<th>Cost</th>";
                            echo "<th>Status</th>";
                            echo "<th>Order Time</th>";
                            echo "<th>Actions</th>";
                            echo "</tr>";
                            echo "</thead>";
                            echo "<tbody>";
                            
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['order_id'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['product']) . "</td>";
                                echo "<td>" . $row['quantity'] . "</td>";
                                echo "<td>$" . number_format($row['order_cost'], 2) . "</td>";
                                echo "<td>" . htmlspecialchars($row['order_status']) . "</td>";
                                echo "<td>" . date('Y-m-d H:i', strtotime($row['order_time'])) . "</td>";
                                echo "<td class='action_buttons'>";
                                
                                // Status update dropdown
                                echo "<form method='post' class='inline_form'>";
                                echo "<input type='hidden' name='order_id' value='" . $row['order_id'] . "'>";
                                echo "<select name='new_status' class='btn_small'>";
                                echo "<option value='PENDING'" . ($row['order_status'] == 'PENDING' ? ' selected' : '') . ">PENDING</option>";
                                echo "<option value='FULFILLED'" . ($row['order_status'] == 'FULFILLED' ? ' selected' : '') . ">FULFILLED</option>";
                                echo "<option value='PAID'" . ($row['order_status'] == 'PAID' ? ' selected' : '') . ">PAID</option>";
                                echo "<option value='ARCHIVED'" . ($row['order_status'] == 'ARCHIVED' ? ' selected' : '') . ">ARCHIVED</option>";
                                echo "</select>";
                                echo "</form>";
                                
                                // Update and Cancel buttons on second row
                                echo "<div class='button_row'>";
                                echo "<form method='post' class='inline_form'>";
                                echo "<input type='hidden' name='csrf' value='" . htmlspecialchars($csrf) . "'>";
                                echo "<input type='hidden' name='order_id' value='" . $row['order_id'] . "'>";
                                echo "<input type='hidden' name='new_status' value='" . $row['order_status'] . "'>";
                                echo "<button type='submit' name='update_status' class='btn_small btn_update'>Update</button>";
                                echo "</form>";
                                
                                // Cancel order form
                                if ($row['order_status'] != 'ARCHIVED') {
                                    echo "<form method='post' class='inline_form_spacing'>";
                                    echo "<input type='hidden' name='csrf' value='" . htmlspecialchars($csrf) . "'>";
                                    echo "<input type='hidden' name='order_id' value='" . $row['order_id'] . "'>";
                                    echo "<button type='submit' name='cancel_order' class='btn_small btn_delete' onclick='return confirm(\"Cancel this order?\")'>Cancel</button>";
                                    echo "</form>";
                                }
                                echo "</div>";
                                
                                echo "</td>";
                                echo "</tr>";
                            }
                            
                            echo "</tbody>";
                            echo "</table>";
                        } else {
                            echo "<p>No orders found.</p>";
                        }
                        
                        mysqli_close($conn);
                    } else {
                        echo "<p>Database connection error.</p>";
                    }
                    ?>
                </div>
            </section>
        </div>
    </main>
    
    <?php include 'footer.inc'; ?>
</body>
</html>
