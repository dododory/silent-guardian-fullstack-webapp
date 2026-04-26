<!-- File Name: about.php
    Author: Pei-Yao Liu
    ID: 105685208
    Created: 19/08/2025
    Last updated: 27/10/2025
    Description: The about page of a company "Silent Guardian"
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
    <title>About page - Silent Guardian</title>
    <link rel="stylesheet" href="Styles/style.css">
    <link rel="stylesheet" href="Styles/mobile.css" media="screen and (max-width: 767px), screen and (max-width: 992px)">
    <script src="scripts/enhancements.js"></script>
</head>

<body>
<?php include 'header.inc';?>

    <main class="about_page">
        <div class="about_container">
            <h1>About me</h1>
            <div class="about">
                <!-- about img -->
                <figure class="about_image">
                    <img src="Images/Dory.jpg" alt="myphoto" width="300" height="200">
                    <figcaption>My Photo</figcaption>
                </figure>
                <!-- about info -->
                <div class="about_info">
                    <div class="info_grid">
                        <dl>
                            <dt>Name</dt>
                            <dd>Pei-Yao Liu</dd>
                            <dt>Student ID</dt>
                            <dd>105685208</dd>
                            <dt>Tutor's name</dt>
                            <dd>Bo Li</dd>
                            <dt>Class</dt>
                            <dd>COS60004 Creating Web Applications</dd>
                            <dt>Email</dt>
                            <!-- a link enables direct email -->
                            <dd><a href="mailto:105685208@student.swin.edu.au">105685208@student.swin.edu.au</a></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <!-- timetable -->
            <div class="timetable">
                <h2>Timetable</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Monday</th>
                            <th>Tuesday</th>
                            <th>Wednesday</th>
                            <th>Thursday</th>
                            <th>Friday</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>10:30 - 12:30</td>
                            <td>COS60004</td>
                            <td>COS60010</td>
                            <td></td>
                            <td>COS60009</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>12:30 - 14:30</td>
                            <td></td>
                            <td>COS60004</td>
                            <td>COS60009</td>
                            <td>COS80025</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>14:30 - 16:30</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>COS60010</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>16:30 - 18:30</td>
                            <td></td>
                            <td>COS80025</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

<?php include 'footer.inc';?>

</body>
</html>
