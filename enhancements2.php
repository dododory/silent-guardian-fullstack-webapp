<!-- File Name: enhancements2.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 19/08/2025
    Last updated: 27/10/2025
    Description: The JavaScript enhancements page of a company "Silent Guardian"
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="company_title" content="Silent Guardian">
    <meta name="description" content="smart carbon monoxide detector">
    <meta name="keywords" content="smart carbon monoxide, detector, safety, alarm">
    <!--viewport responsive layout-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enhancements2 page - Silent Guardian</title>
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    <script src="scripts/part2.js"></script>
    <script src="scripts/enhancements.js"></script>
</head>

<body>
<?php include 'header.inc';?>

    <main class="enhancement_page">
        <h1>Enhancements2 (JavaScript)</h1>
        <!--the first enhancement for javascript-->
        <section id="enhancement1">
            <h2>Enhancement 1 - Responsive Hamburger Menu with Window Resize Detection</h2>
            <ul>
                <li>This JavaScript navigation menu automatically adapts to different screen sizes. On mobile devices (with a width of 767 pixels or less), it collapses into a hamburger-style menu for a compact and user-friendly layout. On desktop screens wider than 767 pixels, it expands into a traditional horizontal navigation bar. 
                    The implementation leverages the `window.matchMedia()` API to detect screen size changes in real time, ensuring the menu dynamically adjusts its display and behavior as the user resizes the browser window.</li>
                <li class="code-img">
                    <img class="show" src="Images/hamburger.png" alt="hamburger">
                </li>
                <!--references of enhancements2-1-->
                <li><a href="https://www.youtube.com/watch?v=PesL6yP7-jo">YouTube Tutorial - Astro Crash Course 2024 Part 4: Enhance Your Mobile Navigation with JavaScript (reference)</a></li>
                <!--link to the display location of enhancements2-1-->
                <li><a href="index.php">View on all pages hamburger menu - Resize browser to mobile view</a></li>
            </ul>
        </section>

        <!--enhancements2-2-->
        <section id="enhancement2">
            <h2>Enhancement 2 - Browser Notification for Payment Success</h2>
            <ul>
                <li>Displays a native browser notification when a payment is successfully completed. It requests notification permission when the page loads and shows the notification after the form is submitted. 
                    If browser notifications are not supported, it falls back to a standard alert message.</li>
                <li class="code-img">
                    <img class="show1" src="Images/success-pay-notification.png" alt="success-pay-notification">
                    <img class="show2" src="Images/success-pay-notification-1.jpeg" alt="success-pay-notification-1">
                </li>
                <!--references of enhancements2-2-->
                <li><a href="https://openjavascript.info/2023/01/20/show-desktop-notifications-with-javascript-in-the-browser/">OpenJavaScript.info - Show Desktop Notifications with JavaScript in the Browser (reference)</a></li>
                <!--Link to implementation-->
                <li><a href="payment.php">View on payment.php - Complete a payment to see notification</a></li>
            </ul>
        </section>
    </main>

<?php include 'footer.inc';?>
</body>
</html>
