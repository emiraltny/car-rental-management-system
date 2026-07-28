<?php
session_start();
include('includes/config.php');

$sql = "SELECT CampaignName, DiscountRate FROM tblcampaigns WHERE IsActive = 1";
$stmt = $dbh->prepare($sql);
$stmt->execute();
$campaign = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE HTML>
<html lang="en">

<head>

    <title>RentToGo | Help</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--Bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="assets/css/style.css" type="text/css">
    <link rel="stylesheet" href="assets/css/owl.carousel.css" type="text/css">
    <link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css">
    <link href="assets/css/slick.css" rel="stylesheet">
    <link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">
    <link href="assets/css/font-awesome.min.css" rel="stylesheet">
    <style>
        .section {
            margin-left: 15%;
            max-width: 900px;
            background: #f9f9f9;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 7rem 3rem;
        }

        h1,
        h2,
        h3 {
            color: #444;
            font-size: xx-large;
            margin-bottom: 3rem;
        }

        ul {
            padding-left: 20px;
        }

        #introduction {
            margin-top: 5rem;
        }

        #contact {
            margin-bottom: 10rem;
        }

        img {
            height: 100%;
            width: 100%;
            object-fit: contain;
        }
    </style>
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon-icon/favicon.png">
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet">
</head>


<body>
    <!--Header-->
    <?php include('includes/header.php'); ?>

    <!--introduction-->
    <section id="introduction" class="section">
        <h2>Introduction</h2>
        <p>The RentToGo Website User Manual offers a complete step-by-step guide that will make it easy for you to understand the platform and operate it effectively. No matter if you are searching for a new car, booking a car, making a payment, or needing help, this guide will help you get all the information you need to use every feature on the site easily.</p>
        <p>RentToGo emphasizes a user-friendly environment with detailed step-by-step instructions for all areas, including account creation and booking flow to car rating and customer communication. By following these steps, you can safely own and drive any luxury car you want and have a smooth ride from the beginning to the end.</p>
        <p>If you are encountering difficulties or need help, the Contact Us area is always accessible to help you connect with RentToGo’s expert customer support team. Thank you for choosing RentToGo—your trusted partner for car rentals!</p>
    </section>

    <!--header-->
    <section id="header" class="section">
        <h2>Header (Top Section of the Website)</h2>
        <ul>
            <li><strong>Click the Logo:</strong> Clicking the RentToGo logo will take you back to the homepage.</li>
            <img src="assets/images/1.png" alt="Click the Logo">
            <br><br><br><br>
            <li><strong>Use the Support Mail:</strong> Click on the Support Mail to open your email application and send an inquiry.</li>
            <img src="assets/images/2.png" alt="Use the Support Mail">
            <br><br><br><br>
            <li><strong>Call Customer Service:</strong> Use the displayed phone number to contact customer support directly.</li>
            <img src="assets/images/2,2.png" alt="Call Customer Service">
            <br><br><br><br>
            <li><strong>Login/Register:</strong> Click the “LOGIN/REGISTER” button to access your account or create a new one.</li>
            <img src="assets/images/3.png" alt="Call Customer Service">
            <br><br><strong>Steps to Register:</strong><br><br>
            <ol>
                <li>Click on Register: If you don't have an account, click the "Login/Register" button, then on “Sign up” link.</li>
                <li>Fill in Your Details: Enter your Full Name, Phone Number, Email Address, and create a secure Password.</li>
                <li>Agree to Terms and Conditions: Check the box to agree with the website’s Terms and Conditions (clicking on the link will display the terms).</li>
                <li>Complete Registration: Click the "Sign Up" button to finish creating your account.</li>
            </ol>
            <img style="height: 30rem;" src="assets/images/4.png" alt="Register">
            <br><br><br><strong>Steps to Log In:</strong><br><br>
            <ol>
                <li>Click on Login: If you already have an account, click the "Login/Register" button.</li>
                <li>Enter Your Credentials: Type your Email Address and Password.</li>
                <li>Login: Click the "Login" button to access your account.</li>
            </ol>
            <img style="height: 30rem;" src="assets/images/5.png" alt="Login">
            <br><br><br><br>
            <li><strong>Password Recovery:</strong></li>
            <ol>
                <li>Access the Password Recovery Page: Click the "Forgot Password" link on the login page.</li>
                <li>Enter Required Information: Provide your Email Address and Registered Mobile Number for verification.</li>
                <li>Set a New Password: Create a secure New Password and re-enter it in the Confirm Password field.</li>
                <li>Reset Your Password: Click the "Reset My Password" button.</li>
                <li>Return to Login: Click the "Back to Login" link if you wish to log in directly.</li>
            </ol>
            <img style="height: 30rem;" src="assets/images/6.png" alt="Password Recovery">
            <br><br><br><br>
            <li><strong>Navigate Using the Menu:</strong> Use the navigation bar to visit these sections:
                <ol><br>
                    <li>HOME: Go to the main page.</li>
                    <li>CAR LISTING: Browse available cars for rent.</li>
                    <li>ABOUT US: Learn more about the company.</li>
                    <li>CONTACT US: Reach out for support or inquiries.</li>
                </ol>
                <img src="assets/images/7.png" alt="Navigate Using the Menu">
                <br><br><br>
            <li><strong>Currency Selector:</strong> Select your preferred currency (Dollar, Euro, Turkish Lira) from the dropdown.</li>
            <img src="assets/images/8.png" alt="Currency Selector">
            <br><br><br><br>
            <li><strong>Search Bar:</strong> Look for specific cars by typing brands or models and pressing Enter.</li>
            <img src="assets/images/9.png" alt="Search Bar">
            <br><br><br><br>
            <li><strong>User Dropdown Menu:</strong> Once you log in, a dropdown menu will appear with the following options:</li>
            <ul>
                <li>[USER NAME]: Shows the logged-in user's name.</li>
                <li>PROFILE SETTINGS: Update your personal details.</li>
                <li>UPDATE PASSWORD: Change your account password.</li>
                <li>MY BOOKINGS: View a list of your car rental bookings.</li>
                <li>POST A TESTIMONIAL: Submit your feedback.</li>
                <li>MY TESTIMONIALS: Review the testimonials you've submitted.</li>
                <li>SIGN OUT: Securely log out of your account.</li>
            </ul>
            <img style="height: 30rem;" src="assets/images/10.png" alt="User Dropdown Menu">
        </ul>
    </section>

    <!--footer-->
    <section id="footer" class="section">
        <h2>Footer (Bottom Section of the Website)</h2>
        <ul>
            <li><strong>Quick Links:</strong> At the bottom of the page, you'll find quick links that provide easy access to important sections of the website:
                <ol>
                    <li>Contact Us</li>
                    <li>About Us</li>
                    <li>Privacy Policy</li>
                    <li>Terms and Conditions</li>
                    <li>Help Facility</li>
                </ol>
                <img style="height: 30rem;" src="assets/images/11.png" alt="Quick Links">
            </li>
            <br><br><br><br>
            <li><strong>Join Our Newsletter:</strong>
                <ol>
                    <li>Enter your email address in the provided field.</li>
                    <li>Click "Subscribe" button</li>
                </ol>
                <img style="height: 25rem;" src="assets/images/12.png" alt="Join Our Newsletter">
            </li>
            <br><br><br><br>
            <li><strong>Connect with Us:</strong> Scroll to the bottom of the page where you'll find the Connect with Us section.
                <ol><br>
                    <li><strong>Choose a Social Media Platform:</strong> You will see icons for Facebook, Instagram, and Twitter.</li>
                    <li><strong>Click on an Icon:</strong> Click on the social media icon of your choice to follow us and stay updated on the latest news and promotions.</li>
                </ol>
                <img style="height: 10rem;" src="assets/images/13.png" alt="Connect with Us">
            </li>
            <br><br><br><br>
            <li><strong>Scroll to Top Button:</strong>
                <ol><br>
                    <li><strong>Locate the Scroll to Top Button:</strong> As you scroll down the page, you’ll notice a "Scroll to Top" button that appears in the bottom-right corner of the screen.</li>
                    <li><strong>Click the Button: </strong> Click on the button to quickly return to the top of the page. </li>
                </ol>
                <img style="height: 10rem;" src="assets/images/14.png" alt="Scroll to Top Button">
            </li>
        </ul>
    </section>

    <!--home-->
    <section id="home" class="section">
        <h2>Home Page</h2>
        <img style="height: 10rem;" src="assets/images/15.png" alt="home">
        <ul><br><br><br>
            <li><strong>Our Car Rental Options:</strong></li>
            <ol>
                <li><strong>Browse Available Cars:</strong> Scroll through the car options displayed with basic details such as the car model, fuel type, and price per day, and location.</li>
                <li><strong>Click on a Car:</strong> To view more information about a specific car, click on its image or name.</li>
                <li><strong>Check Car Details:</strong> On the car details page, you can see additional information such as the car's availability and full specifications.</li>
                <li><strong>Book the Car:</strong> If the car is available, follow the instructions on the page to proceed with your booking.</li>
            </ol>
            <img style="height: 30rem;" src="assets/images/16.png" alt="Our Car Rental Options">
        </ul>
        <ul><br><br><br>
            <li><strong>Our Experience and Commitment:</strong> In this section, you can view key information about our company, including:</li>
            <ol>
                <li>Years in Business</li>
                <li>Total Rental Transactions</li>
                <li>Satisfied Customers</li>
                <li>Customer Support Availability</li>
            </ol>
            <img style="height: 20rem;" src="assets/images/17.png" alt="Our Car Rental Options">
        </ul>
        <ul><br><br><br>
            <li><strong>Customer Testimonials:</strong> This section features feedback from satisfied customers, highlighting their positive experiences with our services.</li>
            <img style="height: 25rem;" src="assets/images/18.png" alt="Customer Testimonials">
        </ul>
    </section>

    <!--car listing-->
    <section id="car-listing" class="section">
        <h2>Car Listing Page</h2>
        <img style="height: 10rem;" src="assets/images/19.png" alt="Car Listing">
        <ul><br><br><br>
            <li><strong>Use the "Find Your Car" Filter</strong></li>
            <br><strong>What It Does:</strong> On the left side of the page, there are dropdown menus to filter your car search.<br>
            <br><strong>How to Use:</strong>
            <ol>
                <li>Select the desired options from the dropdown menus.</li>
                <li>Click the “Search Car” button to display filtered results.</li>
            </ol>
            <img style="height: 30rem;" src="assets/images/20.png" alt="Use the Find Your Car Filter">
        </ul>
        <ul>
            <br><br>
            <li><strong>View Car Listings</strong></li>
            <strong>What It Does:</strong> Each car listing displays:<br>
            <br>
            <ol>
                <li><strong>Car Name:</strong> The make and model of the car.</li>
                <li><strong>Rating:</strong> User ratings for the car.</li>
                <li><strong>Price:</strong> The rental cost per day.</li>
                <li><strong>Fuel Type:</strong> Type of fuel.</li>
                <li><strong>Year:</strong> The car's manufacturing year.</li>
                <li><strong>Seats:</strong> Number of seats in the car.</li>
            </ol>
            <br><strong>How to Use:</strong> Browse the listed cars to find one that meets your requirements.
            <img style="height: 30rem;" src="assets/images/21.png" alt="View Car Listings">
        </ul>
        <ul><br><br>
            <li><strong>Total Listings</strong></li>
            <strong>What It Does:</strong> At the top, you can see the total number of listings.<br>
            <br><strong>How to Use:</strong> Use this information to know how many cars match your search criteria.
            <img style="height: 30rem;" src="assets/images/22.png" alt="Total Listings">
        </ul>
        <ul><br><br>
            <li><strong>View More Details</strong></li>
            <strong>What It Does:</strong> Each listing has a "View Details" button.<br>
            <br><strong>How to Use:</strong> Click the “View Details” button to see more information about the car, including images, specifications, and rental options.
            <img style="height: 30rem;" src="assets/images/23.png" alt="View More Details">
        </ul>
    </section>

    <!--car details-->
    <section id="car-details" class="section">
        <h2>Car Details Page</h2>
        <ul>
            <li><strong>Browse Car Images</strong></li>
            <strong>What It Does:</strong> Displays a carousel with 5 images of the car at the top.<br>
            <br><strong>How to Use:</strong> Use the “Prev” and “Next” buttons to navigate through the images and view the car from different angles.
            <br><br><img style="height: 20rem;" src="assets/images/24.png" alt="Browse Car Images">
        </ul>
        <ul><br><br><br>
            <li><strong>View Car Information</strong></li>
            <strong>What It Does:</strong> Provides key details about the car, such as the name, year, fuel type, number of seats, and daily rental price.<br>
            <br><strong>How to Use:</strong> Review this information to understand the car's specifications.
            <br><br><img style="height: 25rem;" src="assets/images/25.png" alt="View Car Information">
        </ul>
        <ul><br><br><br>
            <li><strong>Read the Vehicle Overview</strong></li>
            <strong>What It Does:</strong> Provides a detailed description of the car's features, design, and performance.<br>
            <br><strong>How to Use:</strong> Click on the “Vehicle Overview” tab to read the full details.
            <br><br><img style="height: 30rem;" src="assets/images/26.png" alt="Read the Vehicle Overview">
        </ul>
        <ul><br><br><br>
            <li><strong>Explore Accessories</strong></li>
            <strong>What It Does:</strong> Lists all the accessories and features available or unavailable for the car.<br>
            <br><strong>How to Use:</strong> Click on the “Accessories” tab to view the table of features.
            <br><br><img style="height: 30rem;" src="assets/images/27.png" alt="Explore Accessories">
        </ul>
        <ul><br><br><br>
            <li><strong>Share the Car Link</strong></li>
            <strong>What It Does:</strong> Allows you to share the car’s details via email.<br>
            <br><strong>How to Use:</strong>
            <ol>
                <li>Click on the “Share” button near the car details.</li>
                <li>Enter the recipient's email address.</li>
                <li>Send the email.</li>
            </ol>
            <img style="height: 5rem;" src="assets/images/28.png" alte="Share the Car Link">
        </ul>
    </section>

    <!--car booking-->
    <section id="car-booking" class="section">
        <h2>Car Booking Page</h2>
        <ul><br>
            <li><strong>Before Logging In</strong></li>
            <strong>What It Does:</strong> Displays a "Book Now" section prompting the user to log in.<br>
            <br><strong>How to Use:</strong>
            <ol>
                <li>Click the “LOGIN TO BOOK” button.</li>
                <li>Enter your credentials to log in or create an account if you don't have one.</li>
            </ol>
            <img style="height: 15rem;" src="assets/images/29.png" alte="Before Logging In">
        </ul>
        <br>
        <ul><br><br>
            <li><strong>After Logging In</strong></li>
            <strong>What It Does:</strong> Displays the booking form for selecting rental details.<br>
            <br><strong>How to Use:</strong>
            <ol>
                <li><strong>From (Date):</strong> Click on the date picker and choose your desired start date.</li>
                <li><strong>To (Date):</strong> Click on the date picker and select the return date.</li>
                <li><strong>Pick-Up Location:</strong> Select your desired location from the dropdown menu.</li>
                <li><strong>Insurance:</strong> Choose an insurance option from the dropdown menu.</li>
                <li><strong>Choose Payment</strong> Select your preferred payment method from the dropdown menu.</li>
                <li><strong>Confirm Booking: </strong> Click the “Book” button to move to: payment page if you choose “pay by card” and to “booking details” page if you choose “pay at pick-up”.</li>
            </ol>
            <img style="height: 40rem;" src="assets/images/30.png" alte="After Logging In">
        </ul>
    </section>

    <!--payment-->
    <section id="payment" class="section">
        <h2>Payment Page</h2>
        <ul><br>
            <li><strong>Review Booking Details</strong></li>
            <strong>What It Does:</strong> Displays the invoice for the car rental.<br>
            <br><strong>How to Use:</strong> Double check the following details:
            <ol><br>
                <li><strong>Car Name:</strong> Verify the car selected for booking.</li>
                <li><strong>From Date and To Date:</strong> Check the rental period.</li>
                <li><strong>Total Days:</strong> Ensure the duration is correct.</li>
                <li><strong>Rent Price/Day:</strong> Review the daily rental price, including insurance costs.</li>
                <li><strong>Total Payment Amount:</strong> Confirm the final amount to be paid.</li>
                <li><strong>Pick-Up Location: </strong> Verify the selected location.</li>
            </ol>
            <img style="height: 20rem;" src="assets/images/31.png" alte="Review Booking Details">
        </ul>
        <ul><br><br><br>
            <li><strong>Enter Payment Information</strong></li>
            <strong>What It Does:</strong> Allows you to securely provide payment details.<br>
            <br><strong>How to Use:</strong>
            <ol><br>
                <li><strong>Cardholder Name:</strong> Enter the name and surname as it appears on the credit/debit card.</li>
                <li><strong>Card Number:</strong> Enter the full card number without spaces.</li>
                <li><strong>Expiration Date:</strong> Select the month and year of card expiration.</li>
                <li><strong>CVV/CVV2:</strong> Enter the 3-digit security code from the back of your card.</li>
            </ol>
            <img style="height: 25rem;" src="assets/images/32.png" alte="Enter Payment Information">
        </ul>
        <br>
        <ul><br><br><br>
            <li><strong>Complete Payment</strong></li>
            <strong>What It Does:</strong> Finalizes the booking by processing your payment.<br>
            <br><strong>How to Use:</strong>
            <ol>
                <li>Click the “Pay Now” button.</li>
                <li>Wait for the confirmation message.</li>
                <li>Upon successful payment, you will be redirected to a confirmation page.</li>
            </ol>
            <img style="height: 10rem;" src="assets/images/33.png" alte="Complete Payment">
        </ul>
    </section>

    <!--booking confirmation-->
    <section id="booking-confirmation" class="section">
        <h2>Booking Confirmation Page</h2>
        <ul><br>
            <li><strong>Check Booking Status</strong></li>
            <strong>What It Does:</strong> Displays the current status of your booking.<br>
            <br><strong>How to Use:</strong>
            <ol>
                <li>Look for the status message near the booking details.</li>
                <li>If the status is "Not Confirmed Yet", your booking is still pending approval.</li>
                <li>If the status changes to "Confirmed", your booking is approved and ready.</li>
            </ol>
            <img style="height: 20rem;" src="assets/images/34.png" alte="Check Booking Status">
        </ul>
        <ul><br><br><br>
            <li><strong>Cancel Booking</strong></li>
            <strong>What It Does:</strong> Allows you to cancel your booking if necessary.<br>
            <br><strong>How to Use:</strong>
            <ol>
                <li>Click the Cancel button next to the booking details.</li>
                <li>You will be automatically redirected to the Contact Us page.</li>
                <li>Use the provided options on the Contact Us page to get in touch with customer service to request a cancellation.</li>
            </ol>
            <img style="height: 20rem;" src="assets/images/35.png" alte="Cancel Booking">
        </ul>
        <ul><br><br><br>
            <li><strong>Car Rating</strong></li>
            <strong>What It Does:</strong> Lets you select a star rating for the car.<br>
            <br><strong>How to Use:</strong>
            <ol>
                <li>Click on the stars to rate the car (1 to 5 stars, with 5 being the best).</li>
                <li>Click the “Rate” button below the stars.</li>
            </ol>
            <img style="height: 15rem;" src="assets/images/36.png" alte="Car Rating">
        </ul>
    </section>

    <!--about-->
    <section id="about" class="section">
        <h2>About Us Page</h2>
        <img style="height: 10rem;" src="assets/images/37.png" alte="About Us Page">
        <br><br>The About Us page introduces you to RentToGo and provides key information about our company and services:
        <ul><br>
            <li>About RentToGo</li>
            <li>Our Mission</li>
            <li>Customer Satisfaction</li>
            <li>Our Vision</li>
        </ul>
    </section>

    <!--contact-->
    <section id="contact" class="section">
        <h2>Contact Us Page</h2>
        <img style="height: 10rem;" src="assets/images/38.png" alte="Contact Us Page">
        <br><br>The Contact Us page allows you to reach out to RentToGo for any inquiries or support. To contact us:
        <ul><br>
            <li><strong>Enter Your Full Name:</strong> Provide your name in the designated field.</li>
            <li><strong>Enter Your Email Address:</strong> Input your email address for us to reply.</li>
            <li><strong>Enter Your Phone Number:</strong> Include your phone number for quicker communication.</li>
            <li><strong>Write Your Message:</strong> Type your inquiry or message in the message field.</li>
            <li><strong>Send Message:</strong> Click “Send Message” to submit your contact request.</li>
        </ul>
        <img style="height: 40rem;" src="assets/images/39.png" alte="Get in touch">
        <br><br>We will get back to you as soon as possible!
    </section>

    <!--Footer -->
    <?php include('includes/footer.php'); ?>

    <!--Back to top-->
    <div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>

    <!--Login-Form -->
    <?php include('includes/login.php'); ?>

    <!--Register-Form -->
    <?php include('includes/registration.php'); ?>

    <!--Forgot-password-Form -->
    <?php include('includes/forgot-password.php'); ?>

    <!-- Scripts -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/interface.js"></script>
    <!--bootstrap-slider-JS-->
    <script src="assets/js/bootstrap-slider.min.js"></script>
    <!--Slider-JS-->
    <script src="assets/js/slick.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>

</body>

</html>