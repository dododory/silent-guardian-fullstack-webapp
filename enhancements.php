<!-- File Name: enhancements.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 19/08/2025
    Last updated: 27/10/2025
    Description: The HTML and CSS enhancements page of a company "Silent Guardian"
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
    <title>Enhancements page - Silent Guardian</title>
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    <script src="scripts/enhancements.js"></script>
    
</head>

<body>
<?php include 'header.inc';?>

    <main class="enhancement_page">
        <h1>Enhancements</h1>
        <!--the first enhancement for html and css-->
        <section id="enhancement1">
            <h2>Enhancement 1 - Carousel (HTML and CSS only, no JS)</h2>
            <ul>
                <li>Use a slideshow component for cycling through elements in images and slides of text.</li>
                <li class="code-img">
                    <img class="show" src="Images/carousel-html.jpeg" alt="carousel">
                    <img class="show" src="Images/carousel-html-button.jpeg" alt="carousel-button">
                    <img class="show" src="Images/carousel-css.jpeg" alt="carousel-css">
                </li>
                <!--references of enhancement1-->
                <li><a href="https://getbootstrap.com/docs/5.3/components/carousel/">Bootstrap Carousel (reference)</a></li>
                <li><a href="https://www.youtube.com/watch?v=1XXY_5k8Nok">Youtube Tutorial (reference)</a></li>
                <!--link to the display location of enhancement1-->
                <li><a href="product.php#carouselProducts">View on product.php - Carousel section</a></li>
            </ul>
        </section>
        <!--the second enhancement for html and css-->
        <section id="enhancement2">
            <h2>Enhancement 2 - Aside Sticky (Quick Specs)</h2>
            <ul>
                <li>The "Quick Specs" side bar uses <code>position: sticky</code> so it remains visible while scrolling, improving usability.</li>
                <li>
                    <img class="show" src="Images/aside-sticky-html.jpeg" alt="aside-sticky-html">
                    <img class="show" src="Images/aside-sticky-css.jpeg" alt="aside-sticky-css">
                </li>
                <!--reference of enhancement2-->
                <li><a href="https://dev.to/clairecodes/how-to-make-a-sticky-sidebar-with-two-lines-of-css-2ki7">Sticky Sidebar (reference)</a></li>
                <!--link to the display location of enhancement2-->
                <li>
                    <a href="product.php#quick-specs">View on product.php - Sticky aside</a>
                </li>
            </ul>
        </section>
    </main>

<?php include 'footer.inc';?>
</body>
</html>
