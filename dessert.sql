-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2024 at 04:09 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dessert`
--

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `ID` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `disprice` varchar(100) NOT NULL,
  `img1` varchar(100) NOT NULL,
  `img2` varchar(100) NOT NULL,
  `img3` varchar(100) NOT NULL,
  `img4` varchar(100) NOT NULL,
  `img5` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`ID`, `name`, `description`, `price`, `disprice`, `img1`, `img2`, `img3`, `img4`, `img5`, `category`) VALUES
(12, 'Half Dozen Box', 'Six Donuts Of Your Choice', '1080', '1299', 'upload/fe8da05069b1f5c038c4cd088e6bcf41.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'home'),
(14, 'Dozen Box', 'dozen donut of your choice', '1999', '2499', 'upload/doze.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'home'),
(15, 'Trio Box', 'Three Mix Donut', '599', '699', 'upload/e135ffc6cb5f0676159a125519a7ce1e.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'home'),
(16, 'Coconut Donut', 'single piece of donut', '199', '299', 'upload/f4134894273392055c8c5a4aa715671c.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'home'),
(17, 'Chocolate Filled', 'single piece of donut', '199', '299', 'upload/e71c3edecad66437a2cb2726b9c4c9a6.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'home'),
(18, 'Strawberry  Sprinkle', 'single piece of donut', '199', '249', 'upload/4776c02ef600c8b77ae05a6faf213ef3.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'home'),
(19, 'Chocolate ', 'single piece of donut', '199', '299', 'upload/3f7e41d85d730ca9c4a2e61a18cefede.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'home'),
(20, 'Oreo Overload', 'single piece of donut', '299', '399', 'upload/74b9c03825af989252134d88e867603f.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'home'),
(21, 'Mexican Cuban Sandwich ', 'Join the Mexican Sandwich ', '449', '499', 'upload/d9490c63523aed2b3cc24228f6a6d970.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'sandwich'),
(23, 'Club Sandwich', 'Join the Club Sandwich', '499', '599', 'upload/fbd7a5652fca495ce1c40ddd017402a3.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'sandwich'),
(24, 'Sándwich Saludable  Fitness', 'Try the Sandwich Saludable  Fitness', '399', '599', 'upload/ec79e07171d3e487a62aa93992525a43.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'sandwich'),
(25, 'Avocado Bacon Grilled Cheese Sandwich', 'Join the Grilled Cheese Sandwich', '500', '600', 'upload/85a36cfc80f3761107ae7fbf4ea44638.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'sandwich'),
(26, 'Cappuccino', 'single cup of Cappuccino', '299', '350', 'upload/33442e58a74503c7cef4fc437a4ebc8e.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'coffee'),
(27, 'Latte ', 'Delicious Latte At Home', '299', '399', 'upload/50f17c380525acf16c5ad8df185b1554.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'coffee'),
(28, 'Mocha Latte', 'Homemade Hot Mocha Latte', '250', '300', 'upload/700f116df1ff53ecc03ca6aa75404ee8.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'coffee'),
(32, 'Iced Mocha ', '', '400', '450', 'upload/944744fafc801a5f2de37158c009a2c3.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'icecoffee'),
(33, 'Caramel Iced Coffee', 'Easy Homemade Caramel Iced Coffee', '420', '470', 'upload/5c7a43138d9740941d0326a156551135.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'icecoffee'),
(34, 'Ice cream iced coffee with whipped cream', '', '400', '440', 'upload/ac920bd031f06d4badb70942a80c1218.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'icecoffee'),
(35, 'Dublin Iced Coffee | Toast', '', '400', '450', 'upload/c54c70210643a6bbcf25289d59a96ac1.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'icecoffee'),
(36, 'Eliche Tea', '', '100', '150', 'upload/c0fbe3c30fe656258f1cc464ad3dc00f (1).jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'Tea'),
(37, 'Tibetan Butter Tea ', '', '99', '149', 'upload/ec64b6587362d9f4240129699e0f90ca.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'Tea'),
(38, ' Ginger Tea With Lemon', '', '99', '119', 'upload/d9f22ca2536e9df00612b2c22c3f5cfb.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'Tea'),
(39, 'Green Tea', '', '99', '129', 'upload/d385ce2cabe96a724807459a4190ea42.jpg', 'upload/', 'upload/', 'upload/', 'upload/', 'Tea');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `ID` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
