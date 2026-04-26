<!--
    File Name: product.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 19/08/2025
    Last updated: 27/10/2025
    Description: The products page of a company "Silent Guardian"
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
    <title>Product page - Silent Guardian</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    <script src="scripts/enhancements.js"></script>
</head>

<body class="product_nav">
<?php include 'header.inc';?>

    <main class="product_page">
        <h1>Best Carbon Monoxide Detectors of 2025</h1>
        <!--product hero section-->
        <section class="product_hero">
            <div class="hero_left">
                <!--a bootstrap carousel component for product showcase-->
                <div id="carouselProducts" class="carousel slide" data-bs-ride="carousel" data-bs-wrap="true">
                    <!--carousel slides container-->
                    <div class="carousel-inner">
                        <!--product 1 slide-->
                        <section class="carousel-item active"><!--active by default-->
                            <img src="Images/product1.png" alt="INKBIRDPLUS CO Detector">
                            <div class="carousel-caption">
                                <h2>INKBIRDPLUS Portable Carbon Monoxide Detector</h2>
                                <h3>Product Overview</h3>
                                <p>
                                    When the CO concentration in your home reaches 50 ppm, the INKBIRDPLUS will repeatedly emit a loud beep.  
                                    If the CO levels in your home ever reach 200 ppm or above, the detector will sound, even if it's switched off.  
                                    You can also use it to measure your home's humidity and temperature levels. Simply hold the middle button on the side and the result will show on the screen.
                                    The INKBIRDPLUS is compact and portable, so you can use it in any caravan, Airbnb, or holiday home you visit.
                                </p>
                                <h3>Features</h3>
                                <ul>
                                    <li>Constant reminders if CO is over 50ppm</li>
                                    <li>Also detects temperature and humidity</li>
                                    <li>Wireless</li>
                                </ul>
                            </div>
                        </section>
                        <!--product 2 slide-->
                        <section class="carousel-item">
                            <img src="Images/product2.png" alt="Fire Pro Carbon Monoxide Alarm">
                            <div class="carousel-caption">
                                <h2>Fire Pro Carbon Monoxide Alarm</h2>
                                <h3>Product Overview</h3>
                                <p>
                                    The Fire Pro carbon monoxide alarm is an affordable device with one job—to keep you and your family safe from CO poisoning.
                                    And while this cheap carbon monoxide detector doesn't have any smart features, it does have a powerful 85 dB siren to warn everyone in your home.
                                    It's battery-powered, so you can stick it just about anywhere. Plus, it comes with a digital display for easy viewing of the current carbon monoxide level
                                    in your home. And for just under $30, you can afford to add more than one to your home. Place one in the kitchen, garage, or anywhere you burn fossil fuels.
                                    You could even keep it in your vehicle.
                                </p>
                                <h3>Features</h3>
                                <ul>
                                    <li>Under $30</li>
                                    <li>Batteries included</li>
                                    <li>Loud alarm</li>
                                </ul>
                            </div>
                        </section>
                        <!--product 3 slide-->
                        <section class="carousel-item">
                            <img src="Images/product3.png" alt="Quell Worry-Free Carbon Monoxide Alarm">
                            <div class="carousel-caption">
                                <h2>Quell Worry-Free Carbon Monoxide Alarm</h2>
                                <h3>Product Overview</h3>
                                <p>
                                    Though the INKBIRDPLUS is our top pick overall, there's no going past the exceptional value on offer by the Quell Worry-Free Carbon Monoxide Alarm.
                                    Like our budget pick above, this CO alarm is battery-powered, so it's portable and renter-friendly. But while other CO alarms are powered by
                                    AA batteries that need regular replacing, the Quell alarm comes with a 10-year lithium battery that won't require replacing at all in its lifetime.
                                    Like other carbon monoxide detectors, it comes with a test button and digital display to show the CO level in your home. But it also has a
                                    unique feature that remembers the peak CO level measured since the last reset.
                                </p>
                                <h3>Features</h3>
                                <ul>
                                    <li>includes 10-years battery</li>
                                    <li>Digital display</li>
                                    <li>Remembers peak CO levels</li>
                                </ul>
                            </div>
                        </section>
                    </div>
                    <!--left & right button of carousel control-->
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselProducts" data-bs-slide="prev" aria-label="Previous slide">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselProducts" data-bs-slide="next" aria-label="Next slide">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
            
            <!--aside-->
            <aside>
                <img src="Images/advertisement.PNG" alt="compact Carbon Alarm" width="180" height="160">
                <div class="aside_info"> <!--add for the layout change in mobile screen-->
                    <h3>Quick Specs</h3>
                    <ul>
                        <li>Power: Battery</li>
                        <li>Alarm: 85 dB</li>
                        <li>Display: Digital Carbon level</li>
                        <li>Price: Under $30</li>
                    </ul>
                    <h3>Setup in 3 Steps</h3>
                    <ol>
                        <li>Insert batteries and run self-test</li>
                        <li>Mount at eye level</li>
                        <li>Press "test" weekly</li>
                    </ol>
                    <h3>Resources</h3>
                    <ul>
                        <li><a href="#overview">Overview</a></li>
                        <li><a href="#features">Features</a></li>
                    </ul>
                </div>
            </aside>
        </section>
    </main>

<?php include 'footer.inc';?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
