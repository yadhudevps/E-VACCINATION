-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 09, 2026 at 03:57 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `childs_vaccination`
--
CREATE DATABASE IF NOT EXISTS `childs_vaccination` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `childs_vaccination`;

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

DROP TABLE IF EXISTS `booking`;
CREATE TABLE IF NOT EXISTS `booking` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `vaccine_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `booking_date` varchar(100) DEFAULT NULL,
  `booking_time` varchar(45) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `certificate_path` varchar(1000) DEFAULT NULL,
  PRIMARY KEY (`booking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `vaccine_id`, `user_id`, `booking_date`, `booking_time`, `status`, `certificate_path`) VALUES(19, 4, 1, '2025-10-31', '10:00', 'Vaccinated', 'certificates/1759950393_Caste Certificate.pdf');
INSERT INTO `booking` (`booking_id`, `vaccine_id`, `user_id`, `booking_date`, `booking_time`, `status`, `certificate_path`) VALUES(23, 8, 1, '2025-10-31', '15:32', 'Vaccinated', 'certificates/1760252896_10.pdf');
INSERT INTO `booking` (`booking_id`, `vaccine_id`, `user_id`, `booking_date`, `booking_time`, `status`, `certificate_path`) VALUES(24, 11, 1, '2025-10-30', '15:41', 'Vaccinated', 'certificates/1760252945_Student Innovation Swadeshi for Atmanirbhar Bharat – Heritage & Culture.pdf');
INSERT INTO `booking` (`booking_id`, `vaccine_id`, `user_id`, `booking_date`, `booking_time`, `status`, `certificate_path`) VALUES(25, 11, 1, '2025-10-31', '18:45', 'Vaccinated', 'certificates/1760253032_10.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
CREATE TABLE IF NOT EXISTS `events` (
  `event_id` int NOT NULL AUTO_INCREMENT,
  `hospital_id` int DEFAULT NULL,
  `event` varchar(100) DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL,
  `venue` varchar(100) DEFAULT NULL,
  `no_of_guest` varchar(100) DEFAULT NULL,
  `event_date` varchar(100) DEFAULT NULL,
  `date_time` varchar(100) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`event_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `hospital_id`, `event`, `description`, `venue`, `no_of_guest`, `event_date`, `date_time`, `status`) VALUES(1, 1, 'test', '123', 'kochi', '10', '2025-10-21', '2021-10-21 17:59:09', 'approve');
INSERT INTO `events` (`event_id`, `hospital_id`, `event`, `description`, `venue`, `no_of_guest`, `event_date`, `date_time`, `status`) VALUES(7, 3, 'sample2', 'sample2', 'kochi', '2000', '2025-08-31', '2025-08-24 19:37:06', 'reject');
INSERT INTO `events` (`event_id`, `hospital_id`, `event`, `description`, `venue`, `no_of_guest`, `event_date`, `date_time`, `status`) VALUES(6, 3, 'sample', 'sample', 'kochi', '2000', '2025-08-31', '2025-08-24 19:33:23', 'approve');
INSERT INTO `events` (`event_id`, `hospital_id`, `event`, `description`, `venue`, `no_of_guest`, `event_date`, `date_time`, `status`) VALUES(8, 8, 'Blood donation ', 'Blood donation camp', 'kochi', '100', '2025-10-31', '2025-10-10 09:12:08', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `health_workers`
--

DROP TABLE IF EXISTS `health_workers`;
CREATE TABLE IF NOT EXISTS `health_workers` (
  `worker_id` int NOT NULL AUTO_INCREMENT,
  `login_id` int DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `house_name` varchar(100) DEFAULT NULL,
  `ward` varchar(100) DEFAULT NULL,
  `place` varchar(100) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`worker_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `health_workers`
--

INSERT INTO `health_workers` (`worker_id`, `login_id`, `first_name`, `last_name`, `house_name`, `ward`, `place`, `phone`, `email`) VALUES(1, 3, 'rio', 'Rose', 'kaythakkal', '9', 'Kollam', '8887799665', 'rio@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

DROP TABLE IF EXISTS `hospitals`;
CREATE TABLE IF NOT EXISTS `hospitals` (
  `hospital_id` int NOT NULL AUTO_INCREMENT,
  `login_id` int DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `place` varchar(100) DEFAULT NULL,
  `landmark` varchar(100) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `logo` varchar(500) DEFAULT NULL,
  `licence_number` varchar(100) DEFAULT NULL,
  `google_location` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`hospital_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`hospital_id`, `login_id`, `name`, `place`, `landmark`, `phone`, `email`, `logo`, `licence_number`, `google_location`) VALUES(8, 14, 'Ernakulam General Hospital', 'Kochi', 'ernakulam', '9874631221', 'ernakulamgeneral@gmail.com', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7RB8TfZcoSHv5hEP07yYUr5gPOu8u8MuYiQ&s', '20024586555', 'https://maps.app.goo.gl/ozZqv7Pe1YbWaJHp9');
INSERT INTO `hospitals` (`hospital_id`, `login_id`, `name`, `place`, `landmark`, `phone`, `email`, `logo`, `licence_number`, `google_location`) VALUES(9, 15, 'Government Maharajas Taluk Hospital', 'Moulana Azad Rd, Karuvelipady, Thoppumpady, Kochi, Kerala 682005', 'Thoppumpady', '9874631221', 'governmentmaharajas@gmail.com', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7RB8TfZcoSHv5hEP07yYUr5gPOu8u8MuYiQ&s', '20042586333', 'https://maps.app.goo.gl/bTsXPXw8ibmgEKmBA');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

DROP TABLE IF EXISTS `login`;
CREATE TABLE IF NOT EXISTS `login` (
  `login_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `usertype` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`login_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`login_id`, `username`, `password`, `usertype`) VALUES(1, 'admin', 'admin', 'admin');
INSERT INTO `login` (`login_id`, `username`, `password`, `usertype`) VALUES(3, 'rio', 'rio123', 'health worker');
INSERT INTO `login` (`login_id`, `username`, `password`, `usertype`) VALUES(2, 'anna', 'anna123', 'user');
INSERT INTO `login` (`login_id`, `username`, `password`, `usertype`) VALUES(7, 'yadhu', 'yadhu', 'user');
INSERT INTO `login` (`login_id`, `username`, `password`, `usertype`) VALUES(13, 'ammu', 'ammums', 'user');
INSERT INTO `login` (`login_id`, `username`, `password`, `usertype`) VALUES(14, 'Ernakulam General Hospital', 'ernakulam', 'hospitals');
INSERT INTO `login` (`login_id`, `username`, `password`, `usertype`) VALUES(15, 'Government Maharajas Taluk Hospital', 'Government Maharajas Taluk Hospital', 'hospitals');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL,
  `date_time` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`notification_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `title`, `description`, `date_time`) VALUES(1, 'update', 'new policy has been issued', '2021-10-21 05:47:53');
INSERT INTO `notifications` (`notification_id`, `title`, `description`, `date_time`) VALUES(3, 'hiii', 'hello', '2025-08-24 15:57:43');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `user_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `transaction_date` datetime NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_ref` varchar(100) DEFAULT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`payment_id`),
  KEY `booking_id` (`booking_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `user_id`, `amount`, `transaction_date`, `payment_method`, `transaction_ref`, `status`) VALUES(1, 15, 1, 500.00, '2025-10-08 23:49:09', 'Card Payment', 'SIM_REF_1759947549', 'Completed');
INSERT INTO `payments` (`payment_id`, `booking_id`, `user_id`, `amount`, `transaction_date`, `payment_method`, `transaction_ref`, `status`) VALUES(2, 19, 1, 500.00, '2025-10-09 00:31:36', 'Card Payment', 'SIM_REF_1759950096', 'Completed');
INSERT INTO `payments` (`payment_id`, `booking_id`, `user_id`, `amount`, `transaction_date`, `payment_method`, `transaction_ref`, `status`) VALUES(3, 20, 1, 100.00, '2025-10-09 15:21:56', 'Card Payment', 'SIM_REF_1760003516', 'Completed');
INSERT INTO `payments` (`payment_id`, `booking_id`, `user_id`, `amount`, `transaction_date`, `payment_method`, `transaction_ref`, `status`) VALUES(4, 21, 1, 350.00, '2025-10-09 23:41:48', 'Card Payment', 'SIM_REF_1760033508', 'Completed');
INSERT INTO `payments` (`payment_id`, `booking_id`, `user_id`, `amount`, `transaction_date`, `payment_method`, `transaction_ref`, `status`) VALUES(5, 22, 1, 100.00, '2025-10-12 11:23:52', 'Card Payment', 'SIM_REF_1760248432', 'Completed');
INSERT INTO `payments` (`payment_id`, `booking_id`, `user_id`, `amount`, `transaction_date`, `payment_method`, `transaction_ref`, `status`) VALUES(6, 23, 1, 100.00, '2025-10-12 12:29:15', 'Card Payment', 'SIM_REF_1760252355', 'Completed');
INSERT INTO `payments` (`payment_id`, `booking_id`, `user_id`, `amount`, `transaction_date`, `payment_method`, `transaction_ref`, `status`) VALUES(7, 24, 1, 350.00, '2025-10-12 12:38:09', 'Card Payment', 'SIM_REF_1760252889', 'Completed');
INSERT INTO `payments` (`payment_id`, `booking_id`, `user_id`, `amount`, `transaction_date`, `payment_method`, `transaction_ref`, `status`) VALUES(8, 25, 1, 350.00, '2025-10-12 12:39:58', 'Card Payment', 'SIM_REF_1760252998', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `login_id` int DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `gender` varchar(100) DEFAULT NULL,
  `dob` varchar(100) DEFAULT NULL,
  `house_name` varchar(100) DEFAULT NULL,
  `place` varchar(100) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `login_id`, `first_name`, `last_name`, `gender`, `dob`, `house_name`, `place`, `phone`, `email`) VALUES(1, 2, 'Anna', 'Paul', 'female', '2002-02-14', 'kalarikkal', 'kochi', '9130456104', 'anna@gmail.com');
INSERT INTO `users` (`user_id`, `login_id`, `first_name`, `last_name`, `gender`, `dob`, `house_name`, `place`, `phone`, `email`) VALUES(2, 7, 'yadhu', 'dev', 'male', '2002-04-02', 'shanil nivas', 'kochi', '8590924788', 'yadhudev522@gmail.com');
INSERT INTO `users` (`user_id`, `login_id`, `first_name`, `last_name`, `gender`, `dob`, `house_name`, `place`, `phone`, `email`) VALUES(3, 13, 'ammu', 'ms', 'female', '2000-06-22', 'krishnanivas', 'kollam', '9890765271', 'ammu@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `vaccines`
--

DROP TABLE IF EXISTS `vaccines`;
CREATE TABLE IF NOT EXISTS `vaccines` (
  `vaccine_id` int NOT NULL AUTO_INCREMENT,
  `hospital_id` int DEFAULT NULL,
  `vaccine_name` varchar(100) DEFAULT NULL,
  `quantity` varchar(100) DEFAULT NULL,
  `manufacturer` varchar(100) DEFAULT NULL,
  `manufacturer_date` varchar(100) DEFAULT NULL,
  `expire_date` varchar(100) DEFAULT NULL,
  `minimum_age` varchar(100) DEFAULT NULL,
  `cost` varchar(100) DEFAULT NULL,
  `date_time` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`vaccine_id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `vaccines`
--

INSERT INTO `vaccines` (`vaccine_id`, `hospital_id`, `vaccine_name`, `quantity`, `manufacturer`, `manufacturer_date`, `expire_date`, `minimum_age`, `cost`, `date_time`) VALUES(1, 1, 'v1', '96', NULL, NULL, NULL, NULL, NULL, '2021-10-21 11:37:28');
INSERT INTO `vaccines` (`vaccine_id`, `hospital_id`, `vaccine_name`, `quantity`, `manufacturer`, `manufacturer_date`, `expire_date`, `minimum_age`, `cost`, `date_time`) VALUES(4, 3, 'covid 19', '20', 'blaa', '2025-10-04', '2029-10-26', '16', '500', '2025-08-24 17:52:03');
INSERT INTO `vaccines` (`vaccine_id`, `hospital_id`, `vaccine_name`, `quantity`, `manufacturer`, `manufacturer_date`, `expire_date`, `minimum_age`, `cost`, `date_time`) VALUES(6, 5, 'hai', '49', 'tooooo', '2025-02-19', '2030-06-20', '28', '400', '2025-10-04 19:39:46');
INSERT INTO `vaccines` (`vaccine_id`, `hospital_id`, `vaccine_name`, `quantity`, `manufacturer`, `manufacturer_date`, `expire_date`, `minimum_age`, `cost`, `date_time`) VALUES(8, 8, 'covid', '47', 'bla bla', '2025-10-17', '2028-10-27', '16', '100', '2025-10-09 12:00:50');
INSERT INTO `vaccines` (`vaccine_id`, `hospital_id`, `vaccine_name`, `quantity`, `manufacturer`, `manufacturer_date`, `expire_date`, `minimum_age`, `cost`, `date_time`) VALUES(10, 8, 'test', '50', 'bla bla', '2025-10-17', '2025-10-06', '16', '100', '2025-10-09 23:16:27');
INSERT INTO `vaccines` (`vaccine_id`, `hospital_id`, `vaccine_name`, `quantity`, `manufacturer`, `manufacturer_date`, `expire_date`, `minimum_age`, `cost`, `date_time`) VALUES(11, 8, 'Hepatitis B Vaccine', '97', 'manu', '2025-10-01', '2027-11-09', '15', '350', '2025-10-09 23:18:46');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
