-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 28, 2024 at 01:23 PM
-- Server version: 5.7.36
-- PHP Version: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car_rental_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `Role` int(1) NOT NULL DEFAULT '1',
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `UserName`, `Password`, `Role`, `updationDate`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 0, '2024-11-25 21:12:13'),
(2, 'service', 'aaabf0d39951f3e6c3e8a7911df524c2', 1, '2024-11-26 19:28:51');

-- --------------------------------------------------------

--
-- Table structure for table `tblbookings`
--

DROP TABLE IF EXISTS `tblbookings`;
CREATE TABLE IF NOT EXISTS `tblbookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `BookingNumber` bigint(12) DEFAULT NULL,
  `userEmail` varchar(100) DEFAULT NULL,
  `VehicleId` int(11) DEFAULT NULL,
  `FromDate` varchar(20) DEFAULT NULL,
  `ToDate` varchar(20) DEFAULT NULL,
  `Status` int(11) DEFAULT NULL,
  `Payment` int(1) DEFAULT '0',
  `DiscountRate` int(3) DEFAULT '0',
  `Location` int(3) NOT NULL DEFAULT '1',
  `Insurance` int(3) NOT NULL DEFAULT '1',
  `IsRated` int(1) NOT NULL DEFAULT '0',
  `PostingDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `LastUpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblbookings`
--

INSERT INTO `tblbookings` (`id`, `BookingNumber`, `userEmail`, `VehicleId`, `FromDate`, `ToDate`, `Status`, `Payment`, `DiscountRate`, `Location`, `Insurance`, `IsRated`, `PostingDate`, `LastUpdationDate`) VALUES
(1, 903473536, 'razzakfatimazzahrae2020@gmail.com', 22, '2024-11-18', '2024-11-20', 1, 1, 10, 3, 1, 0, '2024-11-19 23:03:55', '2024-11-23 17:45:22'),
(2, 947766382, '21000223@emu.edu.tr', 24, '2024-11-11', '2024-11-13', 1, 0, 10, 2, 1, 1, '2024-11-10 23:06:18', '2024-11-22 20:46:23'),
(3, 845917717, '21000223@emu.edu.tr', 21, '2024-11-15', '2024-11-16', 1, 1, 10, 3, 1, 1, '2024-11-14 23:07:38', '2024-11-21 23:51:39'),
(4, 844480743, '21000223@emu.edu.tr', 22, '2024-11-20', '2024-11-21', 1, 0, 10, 1, 3, 1, '2024-11-21 17:38:25', '2024-11-25 20:44:47'),
(5, 460933185, '21000223@emu.edu.tr', 26, '2024-12-01', '2024-12-02', 0, 0, 10, 3, 2, 0, '2024-11-25 19:09:19', NULL),
(6, 453923811, '21000223@emu.edu.tr', 22, '2024-11-29', '2024-11-30', 1, 1, 10, 2, 2, 0, '2024-11-25 19:28:43', '2024-11-25 22:42:32');

-- --------------------------------------------------------

--
-- Table structure for table `tblbranches`
--

DROP TABLE IF EXISTS `tblbranches`;
CREATE TABLE IF NOT EXISTS `tblbranches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `BranchLocation` varchar(120) NOT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblbranches`
--

INSERT INTO `tblbranches` (`id`, `BranchLocation`, `CreationDate`, `UpdationDate`) VALUES
(1, 'Famagusta', '2024-11-19 16:42:52', '2024-11-19 16:46:17'),
(2, 'Ercan Airport', '2024-11-19 16:56:07', NULL),
(3, 'Kyrenia', '2024-11-19 16:58:24', NULL),
(4, 'Nicosia', '2024-11-19 17:01:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblbrands`
--

DROP TABLE IF EXISTS `tblbrands`;
CREATE TABLE IF NOT EXISTS `tblbrands` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `BrandName` varchar(120) NOT NULL,
  `CreationDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblbrands`
--

INSERT INTO `tblbrands` (`id`, `BrandName`, `CreationDate`, `UpdationDate`) VALUES
(10, 'Renault', '2024-10-27 10:17:41', NULL),
(11, 'Dacia', '2024-10-27 19:29:23', NULL),
(12, 'Mercedes', '2024-10-27 19:29:42', NULL),
(13, 'Ford', '2024-10-27 19:30:27', NULL),
(14, 'Audi', '2024-10-27 19:30:49', NULL),
(15, 'Toyota', '2024-10-27 19:31:03', NULL),
(16, 'Honda', '2024-10-27 19:31:11', NULL),
(17, 'BMW', '2024-10-27 19:34:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblcampaigns`
--

DROP TABLE IF EXISTS `tblcampaigns`;
CREATE TABLE IF NOT EXISTS `tblcampaigns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `CampaignName` varchar(120) NOT NULL,
  `DiscountRate` int(3) NOT NULL,
  `IsActive` int(1) NOT NULL DEFAULT '0',
  `CreationDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblcampaigns`
--

INSERT INTO `tblcampaigns` (`id`, `CampaignName`, `DiscountRate`, `IsActive`, `CreationDate`, `UpdationDate`) VALUES
(1, 'New Year', 10, 1, '2024-11-21 19:46:52', '2024-11-27 16:01:39'),
(2, 'Cyprus National Day', 15, 0, '2024-11-21 19:47:19', '2024-11-27 16:01:38'),
(3, 'Turkey National Day', 15, 0, '2024-11-21 19:47:33', '2024-11-27 16:01:39');

-- --------------------------------------------------------

--
-- Table structure for table `tblcontact`
--

DROP TABLE IF EXISTS `tblcontact`;
CREATE TABLE IF NOT EXISTS `tblcontact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Address` tinytext,
  `EmailId` varchar(255) DEFAULT NULL,
  `ContactNo` char(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblcontact`
--

INSERT INTO `tblcontact` (`id`, `Address`, `EmailId`, `ContactNo`) VALUES
(1, 'Eastern Mediterranean University Campus, Famagusta, Cyprus', 'renttogo.info@gmail.com', '05391073902');

-- --------------------------------------------------------

--
-- Table structure for table `tblinsurances`
--

DROP TABLE IF EXISTS `tblinsurances`;
CREATE TABLE IF NOT EXISTS `tblinsurances` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `InsuranceName` varchar(120) DEFAULT NULL,
  `PricePerDay` int(11) DEFAULT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblinsurances`
--

INSERT INTO `tblinsurances` (`id`, `InsuranceName`, `PricePerDay`, `CreationDate`, `UpdationDate`) VALUES
(1, 'CDW', 25, '2024-11-25 18:32:06', '2024-11-25 20:19:45'),
(2, 'SLI', 12, '2024-11-25 19:06:54', NULL),
(3, 'PAI', 7, '2024-11-25 20:28:33', NULL),
(4, 'TP', 15, '2024-11-25 20:29:07', '2024-11-25 20:36:55');

-- --------------------------------------------------------

--
-- Table structure for table `tblpages`
--

DROP TABLE IF EXISTS `tblpages`;
CREATE TABLE IF NOT EXISTS `tblpages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `PageName` varchar(255) DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT '',
  `detail` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblpages`
--

INSERT INTO `tblpages` (`id`, `PageName`, `type`, `detail`) VALUES
(1, 'Terms and Conditions', 'terms', '										<div style=\"font-family: \'Helvetica Neue\', Helvetica, Arial, sans-serif; color: rgb(51, 51, 51); font-size: 14px; line-height: 1.6; text-align: left;\">\r\n\r\n    <p>Welcome to <strong>RentToGo</strong>, your trusted car rental partner. Our platform provides a simple, efficient, and reliable way to rent cars for any occasion. Whether you\'re looking for short-term or long-term rentals, our wide selection of vehicles and streamlined booking process ensures a seamless experience from start to finish.</p><br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Eligibility</h4>\r\n    <p>To rent a car from <strong>RentToGo</strong>, users must meet the following requirements:\r\n    </p><ul style=\"color: rgb(51, 51, 51); font-size: 14px; line-height: 1.6;\">\r\n      <li>Be at least 21 years old (age may vary by location and vehicle class).</li>\r\n      <li>Possess a valid driver’s license and a valid payment method.</li>\r\n    </ul>\r\n    <p></p>\r\n    <br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Rental Process</h4>\r\n    <p>When reserving a vehicle, users agree to all terms, including the rental period, fees, and the condition in which the vehicle must be returned. Any delays in returning the vehicle may result in additional charges.</p><br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Payment and Fees</h4>\r\n    <p>All payments are processed securely through our platform. You agree to pay all fees associated with the rental, such as:\r\n    </p><ul style=\"color: rgb(51, 51, 51); font-size: 14px; line-height: 1.6;\">\r\n      <li>Rental charges for the period you use the vehicle.</li>\r\n      <li>Fuel, damage, and cleaning fees (if applicable).</li>\r\n      <li>Additional services or insurance coverage, if selected.</li>\r\n    </ul>\r\n    <p></p><br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Vehicle Use</h4>\r\n    <p>You agree to use the rental vehicle only for lawful purposes and to comply with all traffic laws. RentToGo prohibits reckless driving, off-roading, or any unauthorized use of the vehicle.</p><br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Insurance and Liability</h4>\r\n    <p>Insurance coverage is available through RentToGo. You may also be responsible for any damages to the vehicle not covered by the insurance policy.</p><br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Cancellations and Modifications</h4>\r\n    <p>Users can cancel or modify their reservation based on our cancellation policy. Non-refundable or partially refundable bookings are subject to specific conditions.</p><br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Termination</h4>\r\n    <p><span style=\"font-weight: bold;\">RentToGo</span> reserves the right to terminate a user’s account or deny rental services for violations of our terms of use or misuse of our platform.</p><br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Governing Law</h4>\r\n    <p>These Terms of Use are governed by the laws of TRNC. Any disputes will be handled within the jurisdiction of TRNC courts.</p>\r\n\r\n</div>\r\n\r\n										'),
(2, 'Privacy Policy', 'privacy', '<div style=\"font-family: \'Helvetica Neue\', Helvetica, Arial, sans-serif; color: rgb(51, 51, 51); font-size: 14px; line-height: 1.6; text-align: left;\">\r\n\r\n    <p>At <strong>RentToGo</strong>, we are committed to protecting your privacy. This Privacy Policy outlines how we collect, use, and safeguard your personal information when you use our services or visit our website.</p></br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">How We Use Your Information</h4>\r\n    <p>We use your personal information to:</p>\r\n    <ul style=\"color: rgb(51, 51, 51); font-size: 14px; line-height: 1.6;\">\r\n        <li>Process your car rental bookings and provide customer support.</li>\r\n        <li>Verify your identity and driving eligibility.</li>\r\n        <li>Improve our website and service offerings based on your preferences.</li>\r\n        <li>Send you updates, promotions, and offers related to our services (if you have opted in).</li>\r\n    </ul></br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">How We Protect Your Data</h4>\r\n    <p>We implement industry-standard security measures to protect your personal information from unauthorized access, alteration, disclosure, or destruction. These include:</p>\r\n    <ul style=\"color: rgb(51, 51, 51); font-size: 14px; line-height: 1.6;\">\r\n        <li>Secure data storage using encryption protocols.</li>\r\n        <li>Regular audits of our systems and processes to ensure data protection.</li>\r\n        <li>Restricting access to personal data to authorized personnel only.</li>\r\n    </ul></br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Sharing Your Information</h4>\r\n    <p>We do not sell or rent your personal information to third parties. However, we may share your data in the following cases:</p>\r\n    <ul style=\"color: rgb(51, 51, 51); font-size: 14px; line-height: 1.6;\">\r\n        <li>With trusted service providers to assist in fulfilling your rental needs (e.g., payment processors, insurance providers).</li>\r\n        <li>To comply with legal obligations, government requests, or as required by law.</li>\r\n        <li>To protect the rights, property, and safety of <strong>RentToGo</strong> and our users.</li>\r\n    </ul></br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Your Choices and Rights</h4>\r\n    <p>You have the right to access, update, or delete your personal information at any time. You can also choose to opt out of marketing communications. To exercise these rights, please contact our support team.</p></br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Cookies and Tracking Technologies</h4>\r\n    <p>We use cookies and similar tracking technologies to enhance your experience on our website. Cookies help us understand your preferences and improve our services. You can control the use of cookies through your browser settings.</p></br>\r\n\r\n    <h4 style=\"color: rgb(34, 34, 34);\">Changes to this Privacy Policy</h4>\r\n    <p>We may update this Privacy Policy from time to time to reflect changes in our practices or legal requirements. Any updates will be posted on this page, and your continued use of our services constitutes acceptance of the revised terms.</p>\r\n\r\n</div>\r\n'),
(3, 'About Us ', 'aboutus', '										<div style=\"font-family: \'Helvetica Neue\', Helvetica, Arial, sans-serif; color: rgb(51, 51, 51); font-size: 14px; line-height: 1.6; text-align: left;\">\r\n\r\n    <p>Welcome to <strong>RentToGo</strong>, your trusted partner in hassle-free car rentals. We are a dedicated team of professionals committed to providing efficient, reliable, and affordable car rental services. Our car rental management system is designed to simplify the entire process of renting a car, ensuring you have a smooth and seamless experience from start to finish.</p><br>\r\n    \r\n    <h4 style=\"color: rgb(34, 34, 34);\">Our Mission</h4>\r\n    <p>At <strong>RentToGo</strong>, our mission is to redefine car rentals by making them easier, faster, and more accessible for everyone. We aim to bridge the gap between customers and car rental providers through innovation, technology, and exceptional customer service.</p><br>\r\n        \r\n    <h4 style=\"color: rgb(34, 34, 34);\">Customer Satisfaction</h4>\r\n    <p>Your satisfaction is our priority, and we strive to deliver the highest quality of service. With our efficient online system, you can search, book, and manage your rentals from anywhere, at any time.</p><br>\r\n    \r\n    <h4 style=\"color: rgb(34, 34, 34);\">Our Vision</h4>\r\n    <p>We envision a future where renting a car is not just a service, but an experience. By leveraging the latest technologies and focusing on customer-centric solutions, we aim to become a leader in the car rental industry, providing seamless and enjoyable rental experiences to all our customers.</p>\r\n\r\n</div>\r\n\r\n										');

-- --------------------------------------------------------

--
-- Table structure for table `tblqueries`
--

DROP TABLE IF EXISTS `tblqueries`;
CREATE TABLE IF NOT EXISTS `tblqueries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `EmailId` varchar(120) DEFAULT NULL,
  `ContactNumber` char(15) DEFAULT NULL,
  `Message` longtext,
  `PostingDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblqueries`
--

INSERT INTO `tblqueries` (`id`, `name`, `EmailId`, `ContactNumber`, `Message`, `PostingDate`, `status`) VALUES
(8, 'Fatima zzahrae Razzak', 'razzakfatimazzahrae2020@gmail.com', '05391073902', 'Are you open on Sunday ?', '2024-10-27 19:12:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblsubscribers`
--

DROP TABLE IF EXISTS `tblsubscribers`;
CREATE TABLE IF NOT EXISTS `tblsubscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `SubscriberEmail` varchar(120) DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblsubscribers`
--

INSERT INTO `tblsubscribers` (`id`, `SubscriberEmail`, `PostingDate`) VALUES
(8, 'razzakfatimazzahrae2020@gmail.com', '2024-10-27 19:09:06');

-- --------------------------------------------------------

--
-- Table structure for table `tbltestimonials`
--

DROP TABLE IF EXISTS `tbltestimonials`;
CREATE TABLE IF NOT EXISTS `tbltestimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `UserEmail` varchar(100) NOT NULL,
  `Testimonial` mediumtext NOT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbltestimonials`
--

INSERT INTO `tbltestimonials` (`id`, `UserEmail`, `Testimonial`, `PostingDate`, `status`) VALUES
(6, 'razzakfatimazzahrae2020@gmail.com', 'Great company', '2024-10-27 19:19:07', 1),
(7, 'razzakfatimazzahrae2020@gmail.com', 'Awesome service', '2024-10-27 19:19:44', 1),
(8, '21000223@emu.edu.tr', 'COK BEGENDIM!', '2024-10-30 10:11:38', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblusers`
--

DROP TABLE IF EXISTS `tblusers`;
CREATE TABLE IF NOT EXISTS `tblusers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `FullName` varchar(120) DEFAULT NULL,
  `EmailId` varchar(100) DEFAULT NULL,
  `Password` varchar(100) DEFAULT NULL,
  `ContactNo` char(11) DEFAULT NULL,
  `DrivingLicense` varchar(16) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `RegDate` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `EmailId` (`EmailId`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblusers`
--

INSERT INTO `tblusers` (`id`, `FullName`, `EmailId`, `Password`, `ContactNo`, `DrivingLicense`, `dob`, `Address`, `RegDate`, `UpdationDate`) VALUES
(4, 'Fatima zzahrae Razzak', 'razzakfatimazzahrae2020@gmail.com', '46f86faa6bbf9ac94a7e459509a20ed0', '05391073902', NULL, '0000-00-00', 'EMU campus', '2024-10-27 06:17:47', '2024-11-21 23:16:00'),
(9, 'Emir Altunay', '21000223@emu.edu.tr', 'e10adc3949ba59abbe56e057f20f883e', '05338475715', 'A4214568', '2002-03-15', 'Kocasinan Mah. Artezyen Sok.', '2024-10-30 10:08:04', '2024-11-25 22:41:35');

-- --------------------------------------------------------

--
-- Table structure for table `tblvehicles`
--

DROP TABLE IF EXISTS `tblvehicles`;
CREATE TABLE IF NOT EXISTS `tblvehicles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `VehiclesTitle` varchar(150) DEFAULT NULL,
  `VehiclesBrand` int(11) DEFAULT NULL,
  `VehiclesType` varchar(50) NOT NULL,
  `VehiclesOverview` longtext,
  `Rating` int(2) NOT NULL DEFAULT '0',
  `RatingCount` int(11) NOT NULL DEFAULT '0',
  `PricePerDay` int(11) DEFAULT NULL,
  `FuelType` varchar(100) DEFAULT NULL,
  `ModelYear` int(6) DEFAULT NULL,
  `SeatingCapacity` int(11) DEFAULT NULL,
  `Location` int(3) NOT NULL DEFAULT '0',
  `Vimage1` varchar(120) DEFAULT NULL,
  `Vimage2` varchar(120) DEFAULT NULL,
  `Vimage3` varchar(120) DEFAULT NULL,
  `Vimage4` varchar(120) DEFAULT NULL,
  `Vimage5` varchar(120) DEFAULT NULL,
  `AirConditioner` int(11) DEFAULT NULL,
  `PowerDoorLocks` int(11) DEFAULT NULL,
  `AntiLockBrakingSystem` int(11) DEFAULT NULL,
  `BrakeAssist` int(11) DEFAULT NULL,
  `PowerSteering` int(11) DEFAULT NULL,
  `DriverAirbag` int(11) DEFAULT NULL,
  `PassengerAirbag` int(11) DEFAULT NULL,
  `PowerWindows` int(11) DEFAULT NULL,
  `CDPlayer` int(11) DEFAULT NULL,
  `CentralLocking` int(11) DEFAULT NULL,
  `CrashSensor` int(11) DEFAULT NULL,
  `LeatherSeats` int(11) DEFAULT NULL,
  `RegDate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblvehicles`
--

INSERT INTO `tblvehicles` (`id`, `VehiclesTitle`, `VehiclesBrand`, `VehiclesType`, `VehiclesOverview`, `Rating`, `RatingCount`, `PricePerDay`, `FuelType`, `ModelYear`, `SeatingCapacity`, `Location`, `Vimage1`, `Vimage2`, `Vimage3`, `Vimage4`, `Vimage5`, `AirConditioner`, `PowerDoorLocks`, `AntiLockBrakingSystem`, `BrakeAssist`, `PowerSteering`, `DriverAirbag`, `PassengerAirbag`, `PowerWindows`, `CDPlayer`, `CentralLocking`, `CrashSensor`, `LeatherSeats`, `RegDate`, `UpdationDate`) VALUES
(21, 'Clio 4', 10, 'Hatchback', 'The Renault Clio 4 is a versatile, stylish hatchback known for its impressive design, efficiency, and advanced features, making it a popular choice for urban drivers and long-distance travelers alike. With a refined exterior and well-crafted interior, the Clio 4 combines French design aesthetics with practical engineering.\r\n\r\nUnder the hood, the Clio 4 typically offers a range of efficient engines, from fuel-saving petrol models to more robust diesel options, catering to a variety of driving needs. Known for its smooth handling and compact size, it’s ideal for city driving while providing a stable, comfortable experience on the highway.\r\n\r\nInside, the Clio 4 is well-equipped with technology that enhances convenience and safety. Features like a modern infotainment system, advanced navigation, and an array of driver-assist features make every trip enjoyable and worry-free. With options for customization and various trims, the Renault Clio 4 also provides flexibility to meet different preferences, from eco-friendly commutes to sportier configurations for a more dynamic driving experience.\r\n\r\nOverall, the Renault Clio 4 is a reliable and stylish choice, offering a balanced blend of performance, efficiency, and modern comfort.', 3, 1, 40, 'Petrol', 2019, 5, 4, '7.jpg', '6.jpg', '3.jpg', '5.jpg', '4.png', 1, 1, 1, 1, 1, 1, 1, 1, NULL, 1, 1, 1, '2024-10-27 10:23:23', '2024-12-28 13:07:05'),
(22, 'Captur', 10, 'SUV', 'The 2023 Renault Captur is a stylish, compact SUV designed for both urban and highway driving, combining sleek looks with practical versatility. It features a bold exterior with customizable two-tone paint options, LED headlights, and a distinctive front grille. Inside, the Captur offers a spacious, comfortable cabin with seating for five and high-quality finishes. The adaptable rear seats allow for expanded cargo space, making it perfect for both city commutes and weekend trips.\r\n\r\nEquipped with advanced safety features, the Captur includes adaptive cruise control, lane-keeping assistance, and emergency braking. Its infotainment system provides seamless smartphone integration, navigation, and a responsive touchscreen for an intuitive user experience. Available in petrol and diesel variants, the Captur offers both efficiency and responsive performance for a smooth, reliable drive.', 8, 2, 60, 'Petrol', 2023, 5, 2, '36.jpg', '13.jpeg', '23.jpg', '22.jpg', '20.jpg', 1, 1, 1, 1, 1, 1, 1, 1, NULL, 1, 1, 1, '2024-10-27 19:47:36', '2024-12-28 13:05:05'),
(24, 'E-Class', 12, 'Sedan', 'The 2021 Mercedes-Benz E-Class is a mid-size luxury sedan that exemplifies sophistication and innovation, making it one of the most desirable vehicles in its segment. Its elegant exterior features smooth lines, a sleek silhouette, and the signature Mercedes-Benz grille, giving it a commanding presence on the road. The attention to detail in the design is evident, from the LED headlights to the carefully crafted alloy wheels, which enhance its overall appeal.\r\n\r\nInside, the E-Class offers a meticulously designed cabin that prioritizes comfort and technology. High-quality materials, such as leather upholstery and wood trim, create a luxurious atmosphere, while spacious seating ensures comfort for all passengers. The front and rear seats provide ample legroom and headroom, making it suitable for both daily commuting and long-distance travel. The rear seats can also be folded to expand the trunk space, accommodating larger items when needed.\r\n\r\nThe 2021 E-Class is equipped with a suite of advanced safety features, including active brake assist, lane-keeping assist, and adaptive cruise control, all designed to enhance driving confidence and protect passengers. Its cutting-edge MBUX (Mercedes-Benz User Experience) infotainment system features a high-resolution touchscreen display, voice control, and seamless smartphone integration, ensuring drivers stay connected and entertained while on the road.\r\n\r\nUnder the hood, the E-Class delivers an impressive performance, with various engine options that provide a balance of power and efficiency. Whether navigating city streets or cruising on the highway, the E-Class offers a smooth, responsive driving experience, characterized by precise handling and a quiet cabin. \r\n\r\nWith its combination of luxury, performance, and advanced technology, the 2021 Mercedes-Benz E-Class stands out in the competitive mid-size sedan market. It appeals to those who seek a refined driving experience, making it an ideal choice for professionals and families alike. The E-Class is not just a car; it’s a statement of style and sophistication that caters to a premium lifestyle.', 5, 1, 100, 'Diesel', 2021, 5, 1, '30.jpg', '31.jpg', '32.jpg', '34.png', '33.jpg', 1, 1, 1, 1, 1, 1, 1, 1, NULL, 1, 1, 1, '2024-10-27 20:07:19', '2024-12-28 13:07:11'),
(26, 'Duster', 11, 'SUV', 'The 2021 Dacia Duster is a compact SUV that combines rugged design with exceptional value, making it a popular choice for those seeking a reliable vehicle without breaking the bank. With its bold, muscular exterior, the Duster features high ground clearance, prominent wheel arches, and a distinctive grille, giving it a strong presence on the road and making it well-suited for both urban environments and off-road adventures.\r\n\r\nInside, the Duster is designed for practicality and comfort. The spacious cabin comfortably accommodates five passengers, with generous headroom and legroom throughout. The interior is functional, featuring durable materials that can withstand the wear and tear of daily use, making it an ideal choice for families and outdoor enthusiasts. The rear seats can be easily folded down to expand the cargo area, providing ample space for luggage, sporting equipment, or groceries.\r\n\r\nSafety is a priority in the Duster, which comes equipped with essential features such as electronic stability control, multiple airbags, and hill start assist. These features enhance the driving experience, providing peace of mind for both the driver and passengers.', 1, 1, 50, 'Petrol', 2021, 5, 3, '12.jpg', '11.jpg', '13.jpg', '15.jpg', '14.jpg', 1, 1, NULL, 1, 1, 1, 1, 1, 1, NULL, 1, 1, '2024-10-28 09:12:09', '2024-12-28 13:05:08');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
