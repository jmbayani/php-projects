-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2023 at 08:35 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `addbase_lab1`
--

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `ingredientid` char(5) NOT NULL,
  `name` varchar(30) NOT NULL,
  `unit` char(10) NOT NULL,
  `unitprice` decimal(5,2) NOT NULL,
  `foodgroup` char(15) NOT NULL,
  `inventory` int(11) NOT NULL,
  `supplierid` char(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`ingredientid`, `name`, `unit`, `unitprice`, `foodgroup`, `inventory`, `supplierid`) VALUES
('1', 'Eggs', '5 kg', 5.00, 'Protein', 30, '4'),
('10', 'Pasta', '40 g', 35.65, 'Grains', 40, '25'),
('11', 'Potatoes', '30 kg', 14.14, 'Vegetables', 50, '8'),
('12', 'Tuna', '15 kg', 5.00, 'Seafoods', 16, '22'),
('13', 'Regular Rice', '50 kg', 40.51, 'Grains', 80, '25'),
('14', 'Large Pork', '10 kg', 20.00, 'Meat', 39, '21'),
('15', 'Tomatoes', '26 kg', 40.25, 'Vegetables', 25, '6'),
('16', 'Green Peas', '45 g', 13.76, 'Vegetables', 15, '7'),
('17', 'Brown Mushroom', '20 kg', 4.19, 'Vegetables', 9, '10'),
('18', 'Sardines', '34 kg', 2.46, 'Seafoods', 30, '27'),
('19', 'Olive Oil', '40 ml', 20.57, 'Vegetables', 10, '18'),
('2', 'Carrots', '40 g', 10.20, 'Vegetables', 55, '5'),
('20', 'Cooking Oil', '69 ml', 30.57, 'Vegetables', 25, '5'),
('21', 'Salt', '15 p', 12.11, 'Spices', 7, '26'),
('22', 'Pepper', '30 c', 20.21, 'Spices', 16, '26'),
('23', 'White Sugar', '120 p', 60.44, 'Sugar', 30, '4'),
('24', 'Muscovado Sugar', '90 p', 44.81, 'Sugar', 20, '30'),
('25', 'Celery Seed', '25 p', 12.50, 'Seed', 6, '19'),
('26', 'Cinnamon', '40 q', 61.85, 'Spices', 140, '26'),
('27', 'Peppercorns', '51 q', 75.13, 'Spices', 135, '30'),
('28', 'Mustard', '30 ml', 15.23, 'Spices', 7, '17'),
('29', 'Ginger', '5 kg', 2.55, 'Spices', 10, '10'),
('3', 'Apples', '4 g', 7.06, 'Fruits', 25, '21'),
('30', 'Dried Herbs', '50 g', 10.77, 'Herbs', 20, '10'),
('4', 'Large Beef', '230 kg', 140.15, 'Meat', 40, '4'),
('5', 'Sweet Potatoes', '30 g', 20.31, 'Vegetables', 20, '19'),
('6', 'Chicken', '25 g', 17.04, 'Meat', 16, '12'),
('7', 'Sashimi', '75 g', 9.91, 'Seafood', 26, '14'),
('8', 'Bread', '4 g', 2.07, 'Grains', 15, '9'),
('9', 'Milk', '50 ml', 16.40, 'Dairy', 31, '28');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `itemid` char(5) NOT NULL,
  `name` varchar(30) NOT NULL,
  `price` decimal(5,2) NOT NULL,
  `dateadded` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`itemid`, `name`, `price`, `dateadded`) VALUES
('1', 'French Fries', 5.00, '2023-09-28'),
('10', 'Spaghetti', 20.39, '2023-10-02'),
('11', 'Boiled Eggs', 6.14, '2023-10-19'),
('12', 'Mushroom Soup', 15.70, '2023-09-29'),
('13', 'Carbonara', 24.15, '2023-10-02'),
('14', 'Baked Sweet Potatoes', 6.28, '2023-09-27'),
('15', 'Egg Sandwich', 5.15, '2023-09-28'),
('16', 'Beef Stir Fry', 50.56, '2023-11-01'),
('17', 'Chicken Shawarma', 69.42, '2023-11-12'),
('18', 'Sushi Nigiri', 21.05, '2023-09-29'),
('19', 'Chicken Salad Sandwich', 22.78, '2023-11-30'),
('2', 'Sushi Roll', 7.50, '2024-01-10'),
('20', 'Apple Pie', 30.55, '2023-11-24'),
('21', 'Garlic Bread', 14.21, '2023-10-17'),
('22', 'Chicken Kebabs', 18.53, '2023-12-08'),
('23', 'Cheesecake', 40.23, '2023-11-12'),
('24', 'Fried Sardines', 9.14, '2023-12-02'),
('25', 'Carrot Juice', 7.50, '2023-12-16'),
('26', 'Apple Juice', 7.50, '2023-12-17'),
('27', 'Milkshake', 9.75, '2023-12-08'),
('28', 'Egg Fried Rice', 12.65, '2023-10-12'),
('29', 'Hamburgers', 20.00, '2025-03-18'),
('3', 'Omelette', 5.25, '2023-12-18'),
('30', 'Paella', 25.50, '2024-02-12'),
('4', 'Caprese Salad', 12.30, '2023-09-30'),
('5', 'Chicken Curry', 21.10, '2023-10-24'),
('6', 'Fried Chicken', 25.50, '2023-11-13'),
('7', 'Baked Potatoes', 6.90, '2023-09-28'),
('8', 'Teriyaki Pork', 90.18, '2023-11-22'),
('9', 'Large Sushi', 31.41, '2023-10-01');

-- --------------------------------------------------------

--
-- Table structure for table `madewith`
--

CREATE TABLE `madewith` (
  `itemid` char(5) NOT NULL,
  `ingredientid` char(5) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `madewith`
--

INSERT INTO `madewith` (`itemid`, `ingredientid`, `quantity`) VALUES
('1', '11', 50),
('2', '7', 75),
('3', '1', 65),
('4', '15', 20),
('5', '6', 15),
('6', '6', 12),
('7', '11', 100),
('8', '14', 145),
('9', '7', 172),
('10', '10', 49),
('11', '1', 35),
('12', '17', 18),
('13', '10', 61),
('14', '5', 96),
('15', '1', 24),
('16', '4', 85),
('17', '6', 52),
('18', '7', 48),
('19', '6', 74),
('20', '3', 93),
('21', '8', 37),
('22', '6', 51),
('23', '9', 13),
('24', '18', 73),
('25', '2', 10),
('26', '3', 24),
('27', '9', 14),
('28', '1', 31),
('29', '4', 107),
('30', '6', 21);

-- --------------------------------------------------------

--
-- Table structure for table `meals`
--

CREATE TABLE `meals` (
  `mealid` char(5) NOT NULL,
  `name` char(10) NOT NULL,
  `description` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meals`
--

INSERT INTO `meals` (`mealid`, `name`, `description`) VALUES
('1', 'Breakfast', 'Contains Eggs & Sandwiches'),
('10', 'Egg Meal', 'Contains Egg sandwich, etc.'),
('11', 'Bundle 1', 'Contains hamburgers and fries'),
('12', 'Bundle 2', 'Contains carbonara and juice'),
('13', 'Bundle 3', 'Contains boiled eggs and juice'),
('14', 'Bundle 4', 'Contains salad and juice'),
('15', 'Bundle 5', 'Contains chicken and fries'),
('16', 'Bundle 6', 'Contains fries only'),
('17', 'Bundle 7', 'Contains egg sandwich only'),
('18', 'Bundle 8', 'Contains hamburger only'),
('19', 'Bundle 9', 'Contains spaghetti only'),
('2', 'Lunch', 'Contains rice, meats, etc.'),
('20', 'Bundle 10', 'Contains carbonara only'),
('21', 'Meal Mix A', 'Carbonara, Garlic Bread, Juice'),
('22', 'Meal Mix B', 'Spaghetti, Fries, Milkshake'),
('23', 'Meal Mix C', 'Spaghetti, Fried Chicken, Milk'),
('24', 'Meal Mix D', 'Egg Fried Rice, Chicken Curry'),
('25', 'Meal Mix E', 'Beef Stir-Fry. Boiled Eggs'),
('26', 'Meal Mix F', 'Shawarma, Fried Sardines'),
('27', 'Meal Mix G', 'Teriyaki Pork, Paella'),
('28', 'Meal Mix H', 'Apple Pie, Cheesecake'),
('29', 'Meal Mix I', 'Chicken Kebabs, Juice'),
('3', 'Dinner', 'Contains rice, vegetable, etc.'),
('30', 'Meal Mix J', 'Egg Fried Rice, Egg Sandwich'),
('4', 'Sushi Meal', 'Contains sushi, seafood, etc.'),
('5', 'Pasta Meal', 'Contains spaghetti & carbonara'),
('6', 'Sandwiches', 'Contains egg sandwich, etc.'),
('7', 'Brunch', 'Contains salad, bread, etc.'),
('8', 'Heavy Meal', 'Contains hamburger, etc.'),
('9', 'Light Meal', 'Contains vegetable, etc.');

-- --------------------------------------------------------

--
-- Table structure for table `menuitems`
--

CREATE TABLE `menuitems` (
  `menuitemid` char(5) NOT NULL,
  `name` varchar(30) NOT NULL,
  `price` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menuitems`
--

INSERT INTO `menuitems` (`menuitemid`, `name`, `price`) VALUES
('1', 'French Fries w/ Juice', 20.00),
('2', 'Japanese Sushi', 14.80),
('3', 'Egg Breakfast', 10.40),
('4', 'Vegetable Salad', 9.90),
('5', 'Curry w/ Rice', 18.70),
('6', 'Fried Chicken w/ Rice', 22.80),
('7', 'Baked Potatoes', 14.00),
('8', 'Teriyaki Pork w/ Fries', 26.72),
('9', 'Japanese Sushi A', 25.00),
('10', 'Spaghetti w/ Juice', 31.30),
('11', 'Boiled Egg w/ Juice', 13.46),
('12', 'Mushroom Soup w/ Hamburger', 19.64),
('13', 'Pasta Carbonara', 15.50),
('14', 'Baked Sweet w/ Apple Pie', 23.50),
('15', 'Egg Sandwich w/ Juice', 11.16),
('16', 'Beef w/ Egg', 19.45),
('17', 'Shawarma Bundle', 26.11),
('18', 'Japanese Sushi B', 21.50),
('19', 'Chicken Salad Meal', 32.00),
('20', 'Apple Pie w/ Apple Juice', 30.99),
('21', 'Garlic Bread w/ Apple Juice', 16.41),
('22', 'Kebab Meal', 38.14),
('23', 'Cake w/ Milkshake', 35.10),
('24', 'Sardine Meal', 14.11),
('25', 'Carrot Juice w/ Meal', 20.00),
('26', 'Apple Juice w/ Meal', 20.00),
('27', 'Milkshake w/ Meal', 22.50),
('28', 'Egg Meal', 30.17),
('29', 'Big Burger', 45.00),
('30', 'Italian Brunch', 32.00);

-- --------------------------------------------------------

--
-- Table structure for table `partof`
--

CREATE TABLE `partof` (
  `mealid` char(5) NOT NULL,
  `itemid` char(5) NOT NULL,
  `quantity` int(11) NOT NULL,
  `discount` decimal(2,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `partof`
--

INSERT INTO `partof` (`mealid`, `itemid`, `quantity`, `discount`) VALUES
('1', '15', 30, 0.15),
('2', '6', 45, 0.20),
('3', '4', 25, 0.10),
('4', '9', 30, 0.12),
('5', '10', 49, 0.21),
('6', '19', 27, 0.15),
('7', '16', 14, 0.70),
('8', '29', 39, 0.90),
('9', '14', 23, 0.60),
('10', '28', 50, 0.11),
('11', '29', 27, 0.16),
('12', '13', 30, 0.90),
('13', '5', 41, 0.16),
('14', '4', 27, 0.18),
('15', '17', 10, 0.20),
('16', '1', 15, 0.20),
('17', '15', 42, 0.20),
('18', '29', 11, 0.20),
('19', '10', 6, 0.20),
('20', '13', 47, 0.20),
('21', '13', 49, 0.25),
('22', '10', 38, 0.32),
('23', '10', 20, 0.41),
('24', '28', 29, 0.32),
('25', '16', 14, 0.31),
('26', '17', 27, 0.45),
('27', '8', 41, 0.36),
('28', '20', 34, 0.48),
('29', '22', 32, 0.33),
('30', '28', 26, 0.31);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `supplierid` char(5) NOT NULL,
  `company_name` varchar(30) NOT NULL,
  `rep_fname` varchar(20) NOT NULL,
  `rep_lname` varchar(20) NOT NULL,
  `referred_by` char(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplierid`, `company_name`, `rep_fname`, `rep_lname`, `referred_by`) VALUES
('1', 'Product Bay', 'Jonathan', 'Rivers', NULL),
('10', 'Fern Manufacturer', 'Marisa', 'Sadhbh', '5'),
('11', 'EssentiaHub', 'Andrea', 'Edric', '7'),
('12', 'C-Supply', 'Ursula', 'Arnsteinn', NULL),
('13', 'Soup Dash', 'Guenevere', 'Alte', '8'),
('14', 'BentoSupply', 'Jin', 'Kazuki', NULL),
('15', 'TastInc', 'Gideon', 'Thompson', '4'),
('16', 'Mix & Spices', 'Maxine', 'Willard', NULL),
('17', 'PH Nourico', 'Maria Cristina', 'Diosdado', NULL),
('18', 'Savory District', 'Johanna', 'Margery', '2'),
('19', 'FoodHub', 'Nina', 'Peronel', '4'),
('2', 'ReStock', 'Ollie', 'Varmander', NULL),
('20', 'C-Supply', 'Sally Joy', 'Luciana', NULL),
('21', 'ReStock', 'Isadora', 'Margarita', '14'),
('22', 'PH Nourico', 'Corazon', 'Pantaleon', '17'),
('23', 'Ideal Eats', 'Jasmine', 'Henderson', '8'),
('24', 'Soup Dash', 'Evelyn', 'Florence', '8'),
('25', 'Trader ABC', 'Gian Leif', 'Esther', '5'),
('26', 'Mix & Spices', 'Cecilia Von', 'Ermias', '16'),
('27', 'Product Bay', 'Lorita Fran', 'Modesta', '3'),
('28', 'TastInc', 'Bartolo', 'Luna', '15'),
('29', 'BentoSupply', 'Yuu', 'Nanami', '14'),
('3', 'Product Bay', 'Gina', 'Roosevelt', '1'),
('30', 'Avitas', 'Desmond', 'Quincy', NULL),
('4', 'Sugary Production', 'Donnalyn', 'Withers', '1'),
('5', 'Trader ABC', 'Lisa', 'Brooks', NULL),
('6', 'Easy Goods', 'Matthew', 'Ling', '3'),
('7', 'Easy Goods', 'Kim Chi', 'Ling', '3'),
('8', 'Ideal Eats', 'Justine', 'Gustav', '2'),
('9', 'Le Pantry', 'Shawn', 'McCallister', '8');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD UNIQUE KEY `ingredientid` (`ingredientid`),
  ADD KEY `supplierid` (`supplierid`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD UNIQUE KEY `itemid` (`itemid`);

--
-- Indexes for table `madewith`
--
ALTER TABLE `madewith`
  ADD KEY `itemid` (`itemid`),
  ADD KEY `ingredientid` (`ingredientid`);

--
-- Indexes for table `meals`
--
ALTER TABLE `meals`
  ADD UNIQUE KEY `mealid` (`mealid`);

--
-- Indexes for table `partof`
--
ALTER TABLE `partof`
  ADD KEY `mealid` (`mealid`),
  ADD KEY `itemid` (`itemid`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD UNIQUE KEY `supplierid` (`supplierid`),
  ADD KEY `referred_by` (`referred_by`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD CONSTRAINT `ingredients_ibfk_1` FOREIGN KEY (`supplierid`) REFERENCES `suppliers` (`supplierid`);

--
-- Constraints for table `madewith`
--
ALTER TABLE `madewith`
  ADD CONSTRAINT `madewith_ibfk_1` FOREIGN KEY (`ingredientid`) REFERENCES `ingredients` (`ingredientid`),
  ADD CONSTRAINT `madewith_ibfk_2` FOREIGN KEY (`itemid`) REFERENCES `items` (`itemid`);

--
-- Constraints for table `partof`
--
ALTER TABLE `partof`
  ADD CONSTRAINT `partof_ibfk_1` FOREIGN KEY (`itemid`) REFERENCES `items` (`itemid`),
  ADD CONSTRAINT `partof_ibfk_2` FOREIGN KEY (`mealid`) REFERENCES `meals` (`mealid`);

--
-- Constraints for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD CONSTRAINT `suppliers_ibfk_1` FOREIGN KEY (`referred_by`) REFERENCES `suppliers` (`supplierid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
