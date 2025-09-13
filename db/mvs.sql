-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2024 at 08:14 PM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 7.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mvs`
--

-- --------------------------------------------------------

--
-- Table structure for table `balancesheet`
--

CREATE TABLE `balancesheet` (
  `cid` int(11) NOT NULL,
  `customerid` int(11) NOT NULL,
  `orderid` int(11) NOT NULL,
  `particular` varchar(36) NOT NULL,
  `action_type` enum('dr','cr') DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT 0.00,
  `invoiceno` varchar(36) NOT NULL,
  `entryby` varchar(36) NOT NULL,
  `entrydate` datetime NOT NULL DEFAULT current_timestamp(),
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `cart_details`
--

CREATE TABLE `cart_details` (
  `id` int(11) NOT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT NULL,
  `delid` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `entry_by` varchar(255) DEFAULT NULL,
  `entry_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) DEFAULT 0,
  `payment_evidence_url` varchar(255) DEFAULT NULL,
  `receipient_first_name` varchar(255) DEFAULT NULL,
  `receipient_last_name` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `nearest_bus_stop` varchar(255) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `comments` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart_details`
--

INSERT INTO `cart_details` (`id`, `invoice_no`, `product_id`, `product_name`, `quantity`, `price`, `total`, `delivery_fee`, `delid`, `customer_id`, `entry_by`, `entry_date`, `is_deleted`, `payment_evidence_url`, `receipient_first_name`, `receipient_last_name`, `address`, `nearest_bus_stop`, `state_id`, `phone`, `comments`) VALUES
(1, '100983-120724', 6, 'Electric Neck Massager ', 2, '4000.00', '8000.00', '6000.00', 6, 809, '0', '2024-07-12 12:09:13', 0, './uploads/343028c4224afe05b3c2ae0de36dcef5.jpg', 'Ibrahim', 'Monsurat', 'Lagos', 'Ojo', 27, '08064998451', 'I have made order and I want my order to be sent to Abuja before next week wednessday'),
(2, '100983-120724', 2, 'Foam Cleaner ', 5, '3500.00', '17500.00', '6000.00', 6, 809, '0', '2024-07-12 12:09:13', 0, './uploads/343028c4224afe05b3c2ae0de36dcef5.jpg', 'Ibrahim', 'Monsurat', 'Lagos', 'Ojo', 27, '08064998451', 'I have made order and I want my order to be sent to Abuja before next week wednessday'),
(3, '100983-120724', 1, 'Slicer ', 2, '8500.00', '17000.00', '6000.00', 6, 809, '0', '2024-07-12 12:09:13', 0, './uploads/343028c4224afe05b3c2ae0de36dcef5.jpg', 'Ibrahim', 'Monsurat', 'Lagos', 'Ojo', 27, '08064998451', 'I have made order and I want my order to be sent to Abuja before next week wednessday'),
(4, '100983-120724', 4, 'Blender ', 1, '27300.00', '27300.00', '6000.00', 6, 809, '0', '2024-07-12 12:09:13', 0, './uploads/343028c4224afe05b3c2ae0de36dcef5.jpg', 'Ibrahim', 'Monsurat', 'Lagos', 'Ojo', 27, '08064998451', 'I have made order and I want my order to be sent to Abuja before next week wednessday'),
(5, '100983-120724', 6, 'Electric Neck Massager ', 2, '4000.00', '8000.00', '5000.00', 3, 809, '0', '2024-07-12 12:11:17', 0, './uploads/a2d008d13c344f2c75cdcf68a3b2021e.png', 'Lukumon Akande', 'Salahudeen', 'Lagos', '', 39, '08064998451', 'ok'),
(6, '100983-120724', 2, 'Foam Cleaner ', 5, '3500.00', '17500.00', '5000.00', 3, 809, '0', '2024-07-12 12:11:17', 0, './uploads/a2d008d13c344f2c75cdcf68a3b2021e.png', 'Lukumon Akande', 'Salahudeen', 'Lagos', '', 39, '08064998451', 'ok'),
(7, '100983-120724', 1, 'Slicer ', 2, '8500.00', '17000.00', '5000.00', 3, 809, '0', '2024-07-12 12:11:17', 0, './uploads/a2d008d13c344f2c75cdcf68a3b2021e.png', 'Lukumon Akande', 'Salahudeen', 'Lagos', '', 39, '08064998451', 'ok'),
(8, '100983-120724', 4, 'Blender ', 1, '27300.00', '27300.00', '5000.00', 3, 809, '0', '2024-07-12 12:11:17', 0, './uploads/a2d008d13c344f2c75cdcf68a3b2021e.png', 'Lukumon Akande', 'Salahudeen', 'Lagos', '', 39, '08064998451', 'ok'),
(9, '100917-120724', 2, 'Foam Cleaner ', 1, '3500.00', '3500.00', '4000.00', 4, 809, '0', '2024-07-12 12:24:14', 0, './uploads/284328c2788af22aeba6575313441507.jpg', 'Lukumon Akande', 'Salahudeen', 'Lagos', 'ojo', 27, '08064998451', 'ok'),
(10, '100350-120724', 4, 'Blender ', 1, '27300.00', '27300.00', '5000.00', 3, 809, '0', '2024-07-12 13:35:08', 0, './uploads/d97b872ead823b2bbc035a4d1346e8d7.jpg', 'Lukumon', 'SALAHUDEEN', '2, Pala Road\r\nItekun Town', 'Iyana Iba', 27, '08064998451', 'ok'),
(11, '100350-120724', 6, 'Electric Neck Massager ', 1, '4000.00', '4000.00', '5000.00', 3, 809, '0', '2024-07-12 13:35:08', 0, './uploads/d97b872ead823b2bbc035a4d1346e8d7.jpg', 'Lukumon', 'SALAHUDEEN', '2, Pala Road\r\nItekun Town', 'Iyana Iba', 27, '08064998451', 'ok'),
(12, '100376-120724', 2, 'Foam Cleaner ', 2, '3500.00', '7000.00', '0.00', 2, 809, '0', '2024-07-12 13:48:15', 0, './uploads/9cbf2501dc2708d473b3a6e026a53634.jpg', 'Ibrahim', 'Monsurat', 'Great Challenge Road', 'Iyana School', 39, '07036634139', 'big size'),
(13, '100922-120724', 4, 'Blender ', 1, '27300.00', '27300.00', '5000.00', 3, 809, '0', '2024-07-12 17:38:30', 0, './uploads/41fff584bf528bdc57e23a6dd10b7ee8.png', 'Lukumon Akande', 'Salahudeen', 'Lagos', 'Iyana Iba', 39, '08064998451', 'OK'),
(14, '100253-140724', 2, 'Foam Cleaner ', 1, '3500.00', '3500.00', '4000.00', 4, 809, '0', '2024-07-14 12:35:48', 0, './uploads/65cdc3a2608e79beceac1ecaff8ddba3.jpg', 'Lukumon Akande', 'Salahudeen', 'Lagos', 'Iyana Iba', 39, '08064998451', 'ok'),
(15, '100610-140724', 2, 'Foam Cleaner ', 1, '3500.00', '3500.00', '4000.00', 4, 1, '0', '2024-07-14 14:46:06', 0, './uploads/72c6a6768f0d54c37ce82124c60bebed.jpg', 'Lukumon Akande', 'Salahudeen', 'Lagos', 'Ojo', 39, '08064998451', 'ok'),
(16, '100756-140724', 4, 'Blender ', 1, '27300.00', '27300.00', '4000.00', 4, 2, '0', '2024-07-14 14:50:13', 0, './uploads/39315f6a6c7e2ead7452386c9e33735c.jpg', 'Lukumon Akande', 'Salahudeen', 'Lagos', 'Iyana Iba', 39, '07036634139', 'ok'),
(17, '100756-140724', 6, 'Electric Neck Massager ', 2, '4000.00', '8000.00', '4000.00', 4, 2, '0', '2024-07-14 14:50:13', 0, './uploads/39315f6a6c7e2ead7452386c9e33735c.jpg', 'Lukumon Akande', 'Salahudeen', 'Lagos', 'Iyana Iba', 39, '07036634139', 'ok'),
(18, '100703-140724', 2, 'Foam Cleaner ', 5, '2800.00', '14000.00', '4000.00', 4, 1, '0', '2024-07-14 15:50:44', 0, './uploads/3511ec1e922f8dc87af2008e75c251a4.jpg', 'Lukumon Akande', 'Salahudeen', 'Lagos', 'Iyana Iba', 39, '08064998451', '6y'),
(19, '100703-140724', 1, 'Slicer ', 3, '7300.00', '21900.00', '4000.00', 4, 1, '0', '2024-07-14 15:50:44', 0, './uploads/3511ec1e922f8dc87af2008e75c251a4.jpg', 'Lukumon Akande', 'Salahudeen', 'Lagos', 'Iyana Iba', 39, '08064998451', '6y'),
(20, '100473-140724', 2, 'Foam Cleaner ', 2, '3500.00', '7000.00', '5000.00', 3, 1, '0', '2024-07-14 15:55:44', 0, './uploads/922d75ec9f8026fb56c31b56da5724bf.png', 'Lukumon Akande', 'Salahudeen', 'Lagos', 'Iyana Iba', 39, '08064998451', '45r5yt'),
(21, '100227-140724', 1, 'Slicer ', 2, '8500.00', '17000.00', '4000.00', 4, 1, '0', '2024-07-14 16:02:50', 0, './uploads/8e62568b4be573256484389bd465bd4e.jpg', 'Lukumon Akande', 'Salahudeen', 'Lagos', 'Iyana Iba', 39, '08064998451', '33ww');

-- --------------------------------------------------------

--
-- Table structure for table `customercategory`
--

CREATE TABLE `customercategory` (
  `customercategoryid` int(4) NOT NULL,
  `customercategory` varchar(55) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customercategory`
--

INSERT INTO `customercategory` (`customercategoryid`, `customercategory`, `entryby`, `entrydate`, `modifyby`, `modifydate`, `isDeleted`) VALUES
(1, 'Regular', '1', '2024-07-14 06:47:54', '1', NULL, 0),
(2, 'Premium', '1', '2024-07-14 06:48:39', '1', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `deliveryfee`
--

CREATE TABLE `deliveryfee` (
  `delid` int(4) NOT NULL,
  `location` text DEFAULT NULL,
  `amount` varchar(55) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `deliveryfee`
--

INSERT INTO `deliveryfee` (`delid`, `location`, `amount`, `entryby`, `entrydate`, `modifyby`, `modifydate`, `isDeleted`) VALUES
(1, 'Stock Piling (Maximum of 7-Days, weekend inclusive)', '0', NULL, '2024-07-07 12:44:27', NULL, '2024-07-07 12:44:27', NULL),
(2, 'Store Pickup', '0', NULL, '2024-07-07 12:45:20', NULL, '2024-07-07 12:45:20', NULL),
(3, 'Other Location', '5000', NULL, '2024-07-07 12:46:17', NULL, '2024-07-07 12:46:17', NULL),
(4, 'Akure,ilaro Ago iwoye,ijebu ode, Ekiti, Ondo, Osun, Oyo, Ijebu-igbo, Ado-ekiti, Osogbo, Ogbomosho, Kwara, Ilorin', '4000', NULL, '2024-07-07 12:46:40', NULL, '2024-07-07 12:46:40', NULL),
(5, 'Igando/Ikotun/Ejigbo/Isheri/Egbeda/Idimu', '7000', NULL, '2024-07-07 12:47:10', NULL, '2024-07-07 12:47:10', NULL),
(6, 'My location is not listed', '6000', NULL, '2024-07-07 18:02:35', NULL, '2024-07-07 18:02:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `neworder`
--

CREATE TABLE `neworder` (
  `orderid` int(11) NOT NULL,
  `customerid` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `delid` int(4) NOT NULL,
  `invoiceno` varchar(16) DEFAULT NULL,
  `qty` int(11) NOT NULL DEFAULT 0,
  `price` decimal(10,2) DEFAULT 0.00,
  `amount` decimal(10,2) DEFAULT 0.00,
  `deliveryfee` decimal(10,2) NOT NULL,
  `peurl` varchar(126) DEFAULT NULL,
  `receipientsurname` varchar(36) DEFAULT NULL,
  `receipientfname` varchar(36) NOT NULL,
  `receipientaddress` varchar(256) NOT NULL,
  `receipientphone` varchar(11) NOT NULL,
  `receipientstateid` int(4) DEFAULT NULL,
  `receipientnearestbs` text DEFAULT NULL,
  `comments` varchar(32) DEFAULT NULL,
  `status` int(1) NOT NULL DEFAULT 0,
  `remark` varchar(56) DEFAULT NULL,
  `entryby` varchar(36) NOT NULL,
  `entrydate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `remarkby` datetime DEFAULT NULL,
  `remarkdate` timestamp NULL DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `neworder`
--

INSERT INTO `neworder` (`orderid`, `customerid`, `productid`, `delid`, `invoiceno`, `qty`, `price`, `amount`, `deliveryfee`, `peurl`, `receipientsurname`, `receipientfname`, `receipientaddress`, `receipientphone`, `receipientstateid`, `receipientnearestbs`, `comments`, `status`, `remark`, `entryby`, `entrydate`, `remarkby`, `remarkdate`, `modifyby`, `modifydate`, `isDeleted`) VALUES
(1, 1, 4, 1, '100370-160724', 2, '26000.00', '52000.00', '0.00', './uploads/78f326793d929d8658d1c22f8fe749c8.png', 'Salahudeen', 'Lukumon Akande', 'Lagos', '08064998451', 39, 'Ojo', 'tyuiiuy', 1, NULL, '1', '2024-07-17 20:41:17', NULL, NULL, NULL, NULL, 0),
(2, 1, 4, 5, '100861-170724', 2, '26000.00', '52000.00', '7000.00', './uploads/955b5c00430183cfa5065bf7205d8b10.jpg', 'SALAHUDEEN', 'Lukumon', '2, Pala Road\r\nItekun Town', '08064998451', 16, 'Iyana Iba', 'ii', 0, NULL, '1', '2024-07-17 13:23:44', NULL, NULL, NULL, NULL, 0),
(3, 1, 1, 5, '100861-170724', 1, '7300.00', '7300.00', '7000.00', './uploads/955b5c00430183cfa5065bf7205d8b10.jpg', 'SALAHUDEEN', 'Lukumon', '2, Pala Road\r\nItekun Town', '08064998451', 16, 'Iyana Iba', 'ii', 0, NULL, '1', '2024-07-17 13:23:44', NULL, NULL, NULL, NULL, 0),
(4, 1, 4, 4, '100957-170724', 1, '26000.00', '26000.00', '4000.00', './uploads/223b346730a0441cb55749940b202590.jpg', 'Salahudeen', 'Lukumon Akande', 'Lagos', '08064998451', 34, 'Iyana Iba', 'i', 0, NULL, '1', '2024-07-17 15:35:04', NULL, NULL, NULL, NULL, 0),
(5, 1, 6, 4, '100942-170724', 1, '3800.00', '3800.00', '4000.00', './uploads/3a9d09d122b5fb8830f7af968ff0b84a.png', 'Salahudeen', 'Lukumon Akande', 'Lagos', '08064998451', 39, 'Iyana Iba', 'o', 0, NULL, '1', '2024-07-17 16:15:23', NULL, NULL, NULL, NULL, 0),
(6, 1, 4, 2, '100588-170724', 1, '26000.00', '26000.00', '0.00', './uploads/6955be3cae6ec211c2e08bf8f70da9fa.jpg', 'SALAHUDEEN', 'Lukumon', '2, Pala Road\r\nItekun Town', '08064998451', 27, 'Iyana Iba', 'k', 0, NULL, '1', '2024-07-17 18:07:03', NULL, NULL, NULL, NULL, 0),
(7, 1, 6, 2, '100831-170724', 2, '3800.00', '7600.00', '0.00', './uploads/1ab4db523e1ee46d032bb90179b8af96.jpg', 'Salahudeen', 'Lukumon Akande', 'Lagos', '08064998451', 39, 'Ojo', 'yutuguhjk', 0, NULL, '1', '2024-07-17 18:11:09', NULL, NULL, NULL, NULL, 0),
(8, 1, 4, 2, '100831-170724', 1, '26000.00', '26000.00', '0.00', './uploads/1ab4db523e1ee46d032bb90179b8af96.jpg', 'Salahudeen', 'Lukumon Akande', 'Lagos', '08064998451', 39, 'Ojo', 'yutuguhjk', 0, NULL, '1', '2024-07-17 18:11:09', NULL, NULL, NULL, NULL, 0),
(9, 1, 2, 2, '100831-170724', 3, '2800.00', '8400.00', '0.00', './uploads/1ab4db523e1ee46d032bb90179b8af96.jpg', 'Salahudeen', 'Lukumon Akande', 'Lagos', '08064998451', 39, 'Ojo', 'yutuguhjk', 0, NULL, '1', '2024-07-17 18:11:09', NULL, NULL, NULL, NULL, 0),
(10, 1, 1, 2, '100831-170724', 1, '7300.00', '7300.00', '0.00', './uploads/1ab4db523e1ee46d032bb90179b8af96.jpg', 'Salahudeen', 'Lukumon Akande', 'Lagos', '08064998451', 39, 'Ojo', 'yutuguhjk', 0, NULL, '1', '2024-07-17 18:11:09', NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `productid` int(11) NOT NULL,
  `catid` int(10) DEFAULT NULL,
  `name` varchar(126) NOT NULL,
  `brand` varchar(126) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `overview` text DEFAULT NULL,
  `additionalinfo` text DEFAULT NULL,
  `qtysupplied` int(10) DEFAULT 0,
  `qtysold` int(11) DEFAULT 0,
  `buyprice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sellprice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `dropshippingprice` decimal(10,2) DEFAULT 0.00,
  `newprice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `imgurl` varchar(126) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `pricemodifiedby` varchar(11) DEFAULT NULL,
  `pricemodifieddate` datetime DEFAULT NULL,
  `lastupdatedby` varchar(36) DEFAULT NULL,
  `lastupdateddate` timestamp NULL DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`productid`, `catid`, `name`, `brand`, `description`, `overview`, `additionalinfo`, `qtysupplied`, `qtysold`, `buyprice`, `sellprice`, `dropshippingprice`, `newprice`, `imgurl`, `entryby`, `entrydate`, `pricemodifiedby`, `pricemodifieddate`, `lastupdatedby`, `lastupdateddate`, `modifyby`, `modifydate`, `isDeleted`) VALUES
(1, 1, 'Slicer', 'Picardo Slicer', 'The Picardo Slicer is a manual tool, so you don\'t need to worry about finding an outlet or electrical safety.  This also makes it a portable option for picnics, camping trips, or anywhere you need to prepare food without access to electricity.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nWhether you\'re a seasoned chef or a beginner in the kitchen, the Picardo Slicer is a versatile tool that can simplify your food prep and get you cooking delicious meals faster.', 'The Picardo Slicer: Slice, Dice, and Julienne with Ease The Picardo Slicer is a multi-functional kitchen tool designed to save you time and effort while prepping fruits, vegetables, and cheese.  Equipped with multiple interchangeable stainless steel blades, the Picardo tackles a variety of tasks.  Slice potatoes for chips, julienne carrots for stir-fries, or grate cheese for pasta – all with the same  user-friendly device.  Safety is a priority, and the Picardo comes with a hand guard to protect your fingers during use. The blades are kept organized and secure in a multi-functional lid, reducing clutter and the risk of accidental cuts.  This space-saving slicer is perfect for small kitchens.  The compact design minimizes counter space usage, while the collection tray catches all your prepped ingredients, keeping your work area clean.', 'For slicing veggies with seven (7) different blades. Supercharge your cleaning with the Picardo Slicer\'s dishwasher-safe components for effortless cleanup!  Its compact design and multiple blade options make it a space-saving and versatile addition to your kitchen.', 3, 0, '6500.00', '8500.00', '7300.00', '0.00', '60435-1718808239284.jpg', '', '2024-06-19 18:11:40', NULL, NULL, NULL, NULL, '', '0000-00-00 00:00:00', 0),
(2, 2, 'Foam Cleaner', 'Generic', 'Multipose clearner for cleaning of Chairs, Carsit, leathers, etc', 'Foaming', '', 2, 0, '2000.00', '3500.00', '2800.00', '0.00', '13189-1718808239212.jpg', '', '2024-06-19 18:17:16', NULL, NULL, NULL, NULL, '', '0000-00-00 00:00:00', 0),
(4, 1, 'Blender', 'Silver Crest', '6 liter blender', 'Durable and affordable', 'black and brown colours available', 3, 0, '23000.00', '28500.00', '26000.00', '27300.00', '14173-img-20240329-wa0004.jpg', '', '2024-06-29 16:27:48', NULL, NULL, NULL, NULL, '', '0000-00-00 00:00:00', 0),
(6, 3, 'Electric Neck Massager', 'Generic', 'Body Massage', 'ok', '', 2, 0, '3400.00', '4000.00', '3800.00', '0.00', '10931-1718808239322.jpg', '', '2024-06-30 16:25:38', NULL, NULL, NULL, NULL, '', '0000-00-00 00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `productcategory`
--

CREATE TABLE `productcategory` (
  `catid` int(4) NOT NULL,
  `catname` varchar(55) DEFAULT NULL,
  `imgurl` varchar(56) NOT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `productcategory`
--

INSERT INTO `productcategory` (`catid`, `catname`, `imgurl`, `entryby`, `entrydate`, `modifyby`, `modifydate`, `isDeleted`) VALUES
(1, 'Kitchen', '20325-1718808239084.jpg', '', '2024-06-19 17:52:25', '', '0000-00-00 00:00:00', 0),
(2, 'Household', '84921-1718808238921.jpg', '', '2024-06-19 17:53:11', '', '0000-00-00 00:00:00', 0),
(3, 'Health', '43969-1718808239322.jpg', '', '2024-06-19 17:54:34', '', '0000-00-00 00:00:00', 0),
(4, 'Souvenir', '73774-1718808239294.jpg', '', '2024-06-19 17:57:16', '', '0000-00-00 00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `productimages`
--

CREATE TABLE `productimages` (
  `imgid` int(4) NOT NULL,
  `productid` int(4) DEFAULT NULL,
  `imgurl` varchar(125) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `reviewid` int(4) NOT NULL,
  `productid` int(4) DEFAULT NULL,
  `customerid` int(11) DEFAULT NULL,
  `comment` varchar(125) DEFAULT NULL,
  `rating` int(1) DEFAULT 0,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`reviewid`, `productid`, `customerid`, `comment`, `rating`, `entryby`, `entrydate`, `modifyby`, `modifydate`, `isDeleted`) VALUES
(1, 1, 1, 'Good', 2, '1', '2024-05-25 18:38:47', NULL, '2024-05-25 18:38:47', 0);

-- --------------------------------------------------------

--
-- Table structure for table `shipments`
--

CREATE TABLE `shipments` (
  `shipmentid` int(4) NOT NULL,
  `orderid` int(10) NOT NULL,
  `shipmentdate` datetime DEFAULT NULL,
  `trackingnumber` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `stateid` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `countryid` int(11) NOT NULL,
  `entryby` varchar(36) NOT NULL,
  `entrydate` datetime NOT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`stateid`, `name`, `countryid`, `entryby`, `entrydate`, `modifyby`, `modifydate`, `isDeleted`) VALUES
(1, 'Abia', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(2, 'Adamawa', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(3, 'Akwa Ibom', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(4, 'Anambra', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(5, 'Bauchi', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(6, 'Bayelsa', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(7, 'Benue', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(8, 'Borno', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(9, 'Cross River', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(10, 'Delta', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(11, 'Ebonyi', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(12, 'Edo', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(13, 'Ekiti', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(14, 'Enugu', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(15, 'Gombe', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(16, 'Imo', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(17, 'Jigawa', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(18, 'Kaduna', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(19, 'Kano', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(20, 'Katsina', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(21, 'Kebbi', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(22, 'Kogi', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(23, 'Kwara', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(25, 'Nasarawa', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(26, 'Niger', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(27, 'Ogun', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(28, 'Ondo', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(29, 'Osun', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(30, 'Oyo', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(31, 'Plateau', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(32, 'Rivers', 1, '4528', '2021-05-03 13:31:05', '4528', '2021-05-03 13:31:05', 0),
(33, 'Sokoto', 1, '4528', '2021-05-03 13:43:04', '4528', '2021-05-03 13:43:04', 0),
(34, 'Taraba', 1, '4528', '2021-05-03 13:43:25', '4528', '2021-05-03 13:43:25', 0),
(35, 'Yobe', 1, '4528', '2021-05-03 13:43:39', '4528', '2021-05-03 13:43:39', 0),
(36, 'Zamfara', 1, '4528', '2021-05-03 13:43:50', '4528', '2021-05-03 13:43:50', 0),
(37, 'Federal Capital Territory (FCT)', 1, '4528', '2021-05-03 13:44:05', '4528', '2021-05-03 13:44:05', 0),
(39, 'Lagos', 1, '2102030308', '2021-05-07 17:14:12', '2102030308', '2021-05-07 17:14:12', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userid` int(4) NOT NULL,
  `password` varchar(55) NOT NULL,
  `surname` varchar(36) NOT NULL,
  `firstname` varchar(36) NOT NULL,
  `mname` varchar(36) DEFAULT NULL,
  `add1` varchar(128) DEFAULT NULL,
  `add2` varchar(128) DEFAULT NULL,
  `add3` varchar(128) DEFAULT NULL,
  `customernumber` varchar(16) NOT NULL,
  `usertypeid` int(11) DEFAULT NULL,
  `customercategoryid` int(4) NOT NULL,
  `phoneno` varchar(15) DEFAULT NULL,
  `email` varchar(35) NOT NULL,
  `passporturl` varchar(125) DEFAULT NULL,
  `terms` int(4) DEFAULT 0,
  `lastlogin` datetime DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT current_timestamp(),
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userid`, `password`, `surname`, `firstname`, `mname`, `add1`, `add2`, `add3`, `customernumber`, `usertypeid`, `customercategoryid`, `phoneno`, `email`, `passporturl`, `terms`, `lastlogin`, `entryby`, `entrydate`, `modifyby`, `modifydate`, `isDeleted`) VALUES
(1, '81dc9bdb52d04dc20036dbd8313ed055', 'Salahudeen', 'Lukumon', 'Akande', 'Iyana School', 'Ojo', 'Lagos', '131110', 3, 2, '08064998451', 'lukmonsalahudeen@gmail.com', '938528d86fb1f35373e5996137682f53.png', 1, NULL, '131110', '2024-07-14 12:08:17', NULL, NULL, 0),
(2, '81dc9bdb52d04dc20036dbd8313ed055', 'Kayat', 'Ibrahim', NULL, NULL, NULL, NULL, '415575', 3, 2, NULL, 'lukmon.salahudeen@gmail.com', NULL, 1, NULL, '415575', '2024-07-14 12:25:35', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `usertype`
--

CREATE TABLE `usertype` (
  `usertypeid` int(4) NOT NULL,
  `title` varchar(55) DEFAULT NULL,
  `entryby` varchar(36) DEFAULT NULL,
  `entrydate` datetime DEFAULT NULL,
  `modifyby` varchar(36) DEFAULT NULL,
  `modifydate` datetime DEFAULT NULL,
  `isDeleted` tinyint(1) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `usertype`
--

INSERT INTO `usertype` (`usertypeid`, `title`, `entryby`, `entrydate`, `modifyby`, `modifydate`, `isDeleted`) VALUES
(1, 'Admin', '1', '2024-07-14 11:23:31', NULL, NULL, 0),
(2, 'Sales Rep', '1', '2024-07-14 11:23:41', NULL, NULL, 0),
(3, 'Customer', '1', '2024-07-14 11:23:52', NULL, NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_details`
--
ALTER TABLE `cart_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`,`product_id`,`customer_id`);

--
-- Indexes for table `customercategory`
--
ALTER TABLE `customercategory`
  ADD PRIMARY KEY (`customercategoryid`);

--
-- Indexes for table `deliveryfee`
--
ALTER TABLE `deliveryfee`
  ADD PRIMARY KEY (`delid`);

--
-- Indexes for table `neworder`
--
ALTER TABLE `neworder`
  ADD PRIMARY KEY (`orderid`),
  ADD UNIQUE KEY `customerid` (`customerid`,`productid`,`invoiceno`,`qty`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`productid`),
  ADD UNIQUE KEY `catagoryid` (`catid`,`name`,`brand`),
  ADD UNIQUE KEY `catid` (`catid`,`name`,`imgurl`);

--
-- Indexes for table `productcategory`
--
ALTER TABLE `productcategory`
  ADD PRIMARY KEY (`catid`),
  ADD UNIQUE KEY `catname` (`catname`);

--
-- Indexes for table `productimages`
--
ALTER TABLE `productimages`
  ADD PRIMARY KEY (`imgid`),
  ADD UNIQUE KEY `productid` (`productid`,`imgurl`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`reviewid`),
  ADD UNIQUE KEY `productid` (`productid`,`customerid`,`comment`,`rating`);

--
-- Indexes for table `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`shipmentid`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`stateid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userid`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `usertype`
--
ALTER TABLE `usertype`
  ADD PRIMARY KEY (`usertypeid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_details`
--
ALTER TABLE `cart_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `customercategory`
--
ALTER TABLE `customercategory`
  MODIFY `customercategoryid` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `deliveryfee`
--
ALTER TABLE `deliveryfee`
  MODIFY `delid` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `neworder`
--
ALTER TABLE `neworder`
  MODIFY `orderid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `productid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `productcategory`
--
ALTER TABLE `productcategory`
  MODIFY `catid` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `productimages`
--
ALTER TABLE `productimages`
  MODIFY `imgid` int(4) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `reviewid` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `shipments`
--
ALTER TABLE `shipments`
  MODIFY `shipmentid` int(4) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `stateid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userid` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `usertype`
--
ALTER TABLE `usertype`
  MODIFY `usertypeid` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
