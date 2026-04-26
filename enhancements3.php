<!-- File Name: enhancements3.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 02/11/2025
    Last updated: 03/11/2025
    Description: Enhancement 3 - Manager Security System with Advanced SQL Reports
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="company_title" content="Silent Guardian">
    <meta name="description" content="Manager security system with authentication and advanced SQL reporting">
    <meta name="keywords" content="manager, security, authentication, SQL, reports, dashboard">
    <!--viewport responsive layout-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enhancements3 page - Silent Guardian</title>
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    <script src="scripts/enhancements.js"></script>
</head>

<body>
<?php include 'header.inc';?>

    <main class="enhancement_page">
        <h1>Enhancements3 (PHP & Advanced SQL)</h1>
        
        <!--enhancement3-1: Manager Authentication System-->
        <section id="enhancement1">
            <h2>Enhancement 1 - Manager Authentication System</h2>
            <ul>
                <li>This enhancement implements a secure manager registration and login system using PHP sessions and password hashing. 
                    The system includes automatic database table creation using CREATE TABLE IF NOT EXISTS to ensure the managers table exists before any operations. 
                    The table structure includes manager_id (AUTO_INCREMENT PRIMARY KEY), username (UNIQUE constraint), password_hash for secure password storage, and created_at timestamp.</li>
                <li>Security features include password hashing using SHA1 for PHP 5.x compatibility, explicit username uniqueness validation using SELECT COUNT(*) query before registration, 
                    session management with session regeneration on login for enhanced security, and prepared statements throughout to prevent SQL injection attacks. 
                    The system also validates password complexity requiring minimum 8 characters with at least one uppercase letter.</li>
                <li>Access control is implemented by checking session variables on protected pages, automatically redirecting unauthorized users who attempt direct URL access to the login page. 
                    Manager logout performs complete session destruction including cookie cleanup using session_destroy() and setcookie() functions.</li>
                <li>Files involved: manager_register.php for new manager account creation with username uniqueness validation, manager_login.php for secure login with password verification, 
                    manager_logout.php for complete session destruction and logout, and manager.php as the protected dashboard requiring authentication.</li>
                
                <li><a href="https://www.php.net/manual/en/function.password-hash.php">PHP Manual - password_hash() (reference)</a></li>
                <li><a href="https://www.php.net/manual/en/function.session-start.php">PHP Manual - Session Handling (reference)</a></li>
                <li><a href="manager_register.php">Try it: Register as Manager</a></li>
                <li><a href="manager_login.php">Try it: Manager Login</a></li>
            </ul>
        </section>

        <!--enhancement3-2: Advanced SQL Compound Queries-->
        <section id="enhancement2">
            <h2>Enhancement 2 - Advanced SQL Compound Queries for Business Reports</h2>
            <ul>
                <li>This enhancement implements three advanced SQL reports using compound queries with aggregate functions, grouping, and date operations to provide valuable business insights from the orders database.</li>
                <li>The Most Popular Products report uses GROUP BY to aggregate orders by product type, combining COUNT() to calculate total orders per product and AVG() to compute average cost. 
                    Results are sorted using ORDER BY to show the most popular products first.</li>

                <li>The Recent Orders report demonstrates advanced date functions including DATE(), BETWEEN, DATE_SUB(), and NOW() to filter orders from the last 30 days. 
                    It groups results by date using DATE(order_time) and calculates daily statistics with COUNT() for order volume and SUM() for daily revenue. 
                    This provides trend analysis for recent business activity.</li>
                <li>The Order Status Overview report aggregates all orders by their status (PENDING, FULFILLED, PAID, ARCHIVED) using GROUP BY with COUNT() to show the distribution of orders across different stages. 
                    It also calculates AVG() cost for each status category, helping managers understand order processing patterns and identify potential bottlenecks.</li>
                <li><a href="https://dev.mysql.com/doc/refman/8.0/en/aggregate-functions.html">MySQL Aggregate Functions Documentation (reference)</a></li>
                <li><a href="https://dev.mysql.com/doc/refman/8.0/en/date-and-time-functions.html">MySQL Date and Time Functions (reference)</a></li>
                <li><a href="manager.php">View on manager.php - Advanced Reports Section (requires login)</a></li>
            </ul>
        </section>

        <!--enhancement3-3: Order Management Features-->
        <section id="enhancement3">
            <h2>Enhancement 3 - Dynamic Order Management System </h2>
            <ul>
                <li>This enhancement provides interactive order management with comprehensive search, filter, and status update capabilities through the manager dashboard.</li>
                <li>The search and filter system allows managers to search orders by customer name, product type, cost, or order status using dynamic SQL query building. 
                    The system uses the LIKE operator for flexible text matching on customer names and products, while providing exact matching for cost and status fields. 
                    Results can be sorted by date, customer name, product, cost, or status to help managers quickly find specific orders.</li>
                <li>Order status management enables real-time updates through dropdown menus offering four status options: PENDING, FULFILLED, PAID, and ARCHIVED. 
                    The cancel order feature includes JavaScript confirmation dialogs for safety and performs DELETE operations only on PENDING orders as per assignment requirements. 
                    All database operations use prepared statements with mysqli_prepare() and parameter binding to prevent SQL injection.</li>
                <li>Security measures include input validation to ensure only valid status values are accepted, integer validation for order IDs using intval(), and sanitization of all search inputs using mysqli_real_escape_string(). 
                    Success and error messages provide clear user feedback after each operation.</li>
                <li><a href="manager.php">View on manager.php - Order Management Section (requires login)</a></li>
            </ul>
        </section>
    </main>

<?php include 'footer.inc';?>
</body>
</html>
