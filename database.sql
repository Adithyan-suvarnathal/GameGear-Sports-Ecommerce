-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 25, 2026 at 02:39 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gamegare`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `a_id` int(11) NOT NULL,
  `a_name` varchar(255) NOT NULL,
  `a_email` varchar(255) NOT NULL,
  `a_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`a_id`, `a_name`, `a_email`, `a_password`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$1ODd.HLq7Uao5cLdKDlmruLYy77.K/nlG/B87JMrLxxNC2S3bdMU2');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `u_id` int(11) DEFAULT NULL,
  `p_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `u_id`, `p_id`, `quantity`) VALUES
(8, 4, 47, 2);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `c_id` int(11) NOT NULL,
  `c_name` varchar(255) NOT NULL,
  `c_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`c_id`, `c_name`, `c_image`) VALUES
(1, 'Ball Gear', 'ball logo.jpg'),
(2, 'Bat&Rac', 'bat&racq.jpg'),
(3, 'Fitness Gear', 'dumbbell.jpg'),
(5, 'Essential Gear', 'essentials.jpg'),
(6, 'Athletic Gear', 'atheletic  gear logo.jpg'),
(7, 'Field Gear', 'field gear logo.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `f_id` int(11) NOT NULL,
  `u_id` int(11) DEFAULT NULL,
  `f_message` text DEFAULT NULL,
  `f_rating` int(1) DEFAULT 5,
  `f_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `o_id` int(11) NOT NULL,
  `u_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `o_status` enum('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `o_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`o_id`, `u_id`, `total_amount`, `o_status`, `o_date`) VALUES
(1, 1, 999.00, 'Pending', '2026-05-25 10:59:56'),
(2, 1, 4995.00, 'Pending', '2026-05-25 11:45:01');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `pay_id` int(11) NOT NULL,
  `o_id` int(11) DEFAULT NULL,
  `u_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `pay_ref_no` varchar(255) DEFAULT NULL,
  `pay_card_no` varchar(20) DEFAULT NULL,
  `pay_card_exp` varchar(10) DEFAULT NULL,
  `pay_method` varchar(50) DEFAULT NULL,
  `pay_status` enum('Pending','Completed','Failed') DEFAULT 'Pending',
  `pay_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`pay_id`, `o_id`, `u_id`, `amount`, `pay_ref_no`, `pay_card_no`, `pay_card_exp`, `pay_method`, `pay_status`, `pay_date`) VALUES
(1, 1, 1, 999.00, '', '', '', 'COD', 'Pending', '2026-05-25 10:59:56'),
(2, 2, 1, 4995.00, '', '', '', 'COD', 'Pending', '2026-05-25 11:45:01');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `p_id` int(11) NOT NULL,
  `c_id` int(11) DEFAULT NULL,
  `p_name` varchar(255) NOT NULL,
  `p_description` text DEFAULT NULL,
  `p_price` decimal(10,2) NOT NULL,
  `p_image` varchar(255) DEFAULT NULL,
  `p_stock` int(11) NOT NULL,
  `shoe_size` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`p_id`, `c_id`, `p_name`, `p_description`, `p_price`, `p_image`, `p_stock`, `shoe_size`) VALUES
(1, 1, 'ADIDAS Basketball', 'Elevate your game with our high-performance basketball, engineered for precision, control, and durability. Designed for both indoor courts and outdoor play, this ball delivers exceptional grip and consistent bounce, helping players perform at their peak in every match.', 999.00, 'adidas basketball.jpg', 139, NULL),
(2, 1, 'ADIDAS Football', 'Take control of the game with our premium performance football, built for precision, power, and unmatched control on every touch. Designed for both training and professional matches, this ball delivers a perfect balance of speed, accuracy, and durability on all surfaces.', 1499.00, 'adidas football.jpg', 111, NULL),
(3, 1, 'NEWBERRY Cricket Ball ', 'Experience true precision and control with our professional-grade cricket ball, crafted for serious players who demand consistency, swing, and durability. Designed for both practice sessions and competitive matches, this ball delivers exceptional performance on all pitch conditions.', 1500.00, 'newberry hard ball (cricket).jpg', 50, NULL),
(4, 1, 'NIKE Elite Basketball', 'Crafted with high-quality composite leather, it offers superior handling for dribbling, passing, and shooting. The deep channel design enhances finger control, while the moisture-wicking surface ensures a firm grip even during intense gameplay.', 2299.00, 'nike elite basketball.jpg', 30, NULL),
(5, 1, 'NIKE Football', 'Engineered with high-quality synthetic leather and reinforced stitching, it ensures long-lasting shape retention even under intense play. The textured surface improves grip and aerodynamics, allowing cleaner passes, sharper dribbles, and powerful shots on goal.', 2099.00, 'nike football.jpg', 12, NULL),
(6, 1, 'NIVIA Spikester Volleyball', 'A volleyball is a lightweight, durable ball made of synthetic leather for better grip and control.\r\nIt is designed for smooth passing, setting, and powerful spikes during gameplay.\r\nPerfect for indoor and outdoor matches, it offers balanced flight and consistent performance.', 799.00, 'Nivia spikester volleyball.jpg', 85, NULL),
(7, 1, 'NIVIA Throwball', 'It features a soft synthetic surface that provides excellent grip and safe handling during play.\r\nIdeal for school, college, and recreational games, it ensures accurate flight and consistent performance on the court.', 999.00, 'Nivia Throwball.jpg', 69, NULL),
(8, 1, 'PELOTA Handball', 'Durable ball designed for fast-paced indoor gameplay.\r\nIt has a textured surface that provides a strong grip for passing, dribbling, and shooting.\r\nIdeal for competitive matches, it ensures accurate control and powerful performance during play.', 799.00, 'pelota handball.jpg', 22, NULL),
(9, 1, 'RAWLINGS Baseball', 'Durable sports ball designed for throwing, hitting, and catching in fast-paced games.\r\nIt features a cork and rubber core wrapped in tightly stitched leather for strength and grip.\r\nIdeal for training and professional matches, it offers excellent accuracy, speed, and performance.', 1300.00, 'rawlings baseball.jpg', 44, NULL),
(10, 1, 'TIGA three star Table Tennis', 'Lightweight, hollow ball designed for fast and precise gameplay.\r\nIt is made of plastic (or celluloid in older versions) and has a smooth, seamless surface for consistent bounce.\r\nIdeal for indoor play, it ensures quick rallies, accurate control, and high-speed performance.', 300.00, 'Tiga three star table tennis ball.jpg', 30, NULL),
(11, 2, 'ADIDAS Baseball Bat', 'Crafted from high-quality wood or aluminum to ensure strength, control, and long-lasting performance.\r\nIdeal for practice and professional play, it provides excellent grip, swing speed, and impact power.', 3499.00, 'adidas baesball bat.jpg', 62, NULL),
(12, 2, 'ADIDAS Cricket Bat', 'High-quality willow wood, ensuring strength, light weight, and powerful stroke performance.\r\nIdeal for practice and professional matches, it offers excellent balance, grip, and shot control for players.', 15000.00, 'adidas cricket bat.jpg', 33, NULL),
(13, 2, 'DFX Golf Putters', 'Flat face and balanced design to ensure smooth, accurate, and controlled rolls toward the hole.\r\nIdeal for all skill levels, it improves accuracy, consistency, and overall putting performance in golf.', 14999.00, 'DFX golf putters.jpg', 12, NULL),
(14, 2, 'HEAD Tennis Racquet', 'Made with a strong frame (usually graphite or aluminum) and tightly strung strings for power and control.\r\nIdeal for beginners and professionals, it offers excellent grip, accuracy, and performance during play.', 12000.00, 'Head tennis racuet.jpg', 22, NULL),
(15, 2, 'NIKE Baseball Bat', 'Made with a cork or rubber core, tightly wrapped in yarn and covered with stitched leather for strength and grip.\r\nIdeal for training and professional matches, it ensures accurate throws, powerful hits, and consistent performance.', 13000.00, 'nike baseball bat.jpg', 5, NULL),
(16, 2, 'RACEBACK Ice Hockey Stick', 'Made from wood, carbon fiber, or composite materials for durability, flexibility, and powerful performance.\r\nIdeal for competitive play, it provides excellent grip, precision, and quick handling on the ice.', 16999.00, 'Raceback Ice Hockey stick.jpg', 15, NULL),
(17, 2, 'NIKE Hockey Stick', 'Made from wood, fiberglass, or carbon fiber to provide strength, flexibility, and better performance.\r\nIdeal for all levels of play, it offers excellent grip, precision, and control during fast-paced matches.', 3299.00, 'nike hockey stick.jpg', 53, NULL),
(18, 2, 'STIGA Table Tennis Racquet', 'Made with a strong frame of graphite or aluminum and tightly strung strings for power, spin, and control.\r\nIdeal for beginners and professionals, it provides excellent grip, accuracy, and performance during play.', 2499.00, 'stiga table tennis racuet.jpg', 39, NULL),
(19, 2, 'YONEX Badminton Racquet', 'Made from materials like graphite, carbon fiber, or aluminum for strength, flexibility, and fast swing speed.\r\nIdeal for all skill levels, it offers excellent grip, control, and accuracy for powerful and precise shots.', 1099.00, 'yonex racuet.jpg', 87, NULL),
(20, 3, 'BOUNCER 15kg Dumbbell', 'Versatile fitness equipment used for strength training and muscle building exercises.\r\nIt is made from high-quality iron or steel with rubber or chrome coating for durability and a secure grip.\r\nIdeal for home and gym workouts, it helps improve strength, endurance, and overall body fitness.', 799.00, 'Bouncer 15kg dumbbell.jpg', 57, NULL),
(21, 3, 'BOUNCER Dumbbell Set', 'Complete fitness package designed for strength training and muscle development.\r\nIt includes multiple weight plates or pairs of dumbbells made from durable iron or steel with a comfortable grip.\r\nIdeal for home and gym workouts, it helps improve strength, endurance, and overall body fitness.', 9999.00, 'bouncer Dumbbell set.jpg', 12, NULL),
(22, 3, 'BOUNCER Pull-up Bar', 'Sturdy fitness equipment designed for upper body strength training exercises.\r\nIt is made from heavy-duty steel with a strong grip coating for safety and durability.\r\nIdeal for home or gym use, it helps build arm, shoulder, back strength, and overall fitness.', 749.00, 'bouncer Pullup bar.jpg', 31, NULL),
(23, 3, 'BOUNCER Pull-up Bar', 'Sturdy fitness equipment designed for upper body strength training exercises.\r\nIt is made from heavy-duty steel with a strong grip coating for safety and durability.\r\nIdeal for home or gym use, it helps build arm, shoulder, back strength, and overall fitness.', 749.00, 'bouncer Pullup bar.jpg', 31, NULL),
(24, 3, 'NIVIA Skipping Rope', 'Made with durable rope material and comfortable, non-slip handles for a secure grip.\r\nIdeal for all fitness levels, it helps improve stamina, coordination, and overall body fitness.', 299.00, 'Nivia Skipping Rope.jpg', 72, NULL),
(25, 3, 'RAXA Punching Bag & Glove', 'Punching bag and glove set is designed for boxing, fitness training, and stress relief workouts.\r\nThe punching bag is made from durable synthetic or leather material with strong filling for impact absorption, while the gloves provide padded protection and wrist support.\r\nIdeal for home or gym use, it helps improve strength, speed, endurance, and overall combat fitness.', 15967.00, 'Raxa punching bag&glove.jpg', 7, NULL),
(26, 3, 'REDEER Push-up Bar', 'Made from strong steel or durable plastic with a cushioned, non-slip grip for comfort and safety.\r\nIdeal for home workouts, it helps reduce wrist strain while enhancing chest, arm, and shoulder muscle development.', 1699.00, 'Redeer Pushup bar.jpg', 69, NULL),
(27, 3, 'SHAKER Protein Shaker Bottle ', 'Made from durable, BPA-free plastic or stainless steel with a leak-proof lid and mixing ball or grid for lump-free blending.\r\nIdeal for gym and travel use, it ensures quick preparation and convenient hydration anytime.', 429.00, 'Shaker protien shake bottle.jpg', 67, NULL),
(28, 3, 'SIERRA Flat Bench', 'Strong and stable fitness equipment used for strength training and weightlifting exercises.\r\nIt is made from heavy-duty steel with a cushioned, comfortable surface for proper support during workouts.\r\nIdeal for home and gym use, it helps in chest presses, dumbbell exercises, and overall muscle building.', 15000.00, 'Sierra flat bench.jpg', 3, NULL),
(29, 3, 'STEAL Yoga Mat', 'Soft, cushioned fitness accessory designed for yoga, stretching, and floor exercises.\r\nIt is made from durable, non-slip material like TPE, PVC, or rubber for better grip and comfort.\r\nIdeal for home and studio use, it provides support, stability, and protection during workouts.', 1099.00, 'Steal Yoga Mat.jpg', 29, NULL),
(30, 5, 'ADIDAS Captain Arm Band', 'Premium athletic arm band designed for maximum comfort and performance. Made from lightweight, breathable, and sweat-resistant material to keep your arm dry during intense workouts or sports activities. Provides a secure fit without slipping, ensuring full focus on your game.', 199.00, 'adidas captain arm band.jpg', 85, NULL),
(31, 5, 'ADIDAS Hockey Stalkings', 'Premium quality stockings designed for comfort, flexibility, and all-day performance. Made from soft, stretchable, and breathable fabric that provides a snug fit without causing discomfort. Ideal for sports, training, and athletic wear, offering excellent support and protection during movement. The moisture-wicking material keeps your legs dry and fresh even during intense activity.', 299.00, 'adidas hockey stalkings.jpg', 56, NULL),
(32, 5, 'ADIDAS Knee Pad', 'High-performance knee pads designed to provide maximum protection, comfort, and stability during sports and physical activities. Made with shock-absorbing padding and durable, stretchable fabric to reduce impact and prevent injuries during falls or intense movement.', 399.00, 'adidas knee pad.jpg', 68, NULL),
(33, 5, 'ADIDAS Water Bottle 2L', 'Premium sports water bottle designed to keep you hydrated during workouts, training, and outdoor activities. Made from high-quality, BPA-free material that ensures safe and healthy drinking. Lightweight, durable, and easy to carry, making it perfect for gym, sports, travel, and daily use.', 599.00, 'adidas water bottle.jpg', 88, NULL),
(34, 5, 'NIKE Cooling Head Tie', 'Premium athletic head band designed to keep sweat and hair away from your face during intense workouts and sports activities. Made from soft, stretchable, and breathable fabric that ensures a secure and comfortable fit without irritation. The moisture-wicking material absorbs sweat quickly, helping you stay focused and dry throughout your performance. Lightweight and durable, it fits all head sizes and stays in place during movement. Ideal for gym sessions, running, basketball, yoga, and other high-energy sports. A perfect blend of comfort, style, and performance for every athlete.', 199.00, 'nike cooling head tie.jpg', 78, NULL),
(35, 5, 'NIKE Elite Basketball Socks', 'Premium athletic socks designed for superior comfort, support, and performance. Crafted with soft, breathable, and moisture-wicking fabric to keep your feet dry and fresh during intense activities. The cushioned sole provides extra comfort and reduces impact, while the snug fit ensures stability without slipping.', 499.00, 'nike elite basketball socks.jpg', 88, NULL),
(36, 5, 'NIKE Gold Glove', 'Premium performance golf glove designed for precision, grip, and comfort on the course. Crafted from high-quality, breathable material that provides a soft feel while maintaining excellent durability. The advanced grip technology ensures a firm hold on the club in all weather conditions, enhancing control and swing accuracy.', 599.00, 'Nike golf glove.jpg', 99, NULL),
(37, 5, 'NIKE Sports Duffel Bag 38L', 'Premium sports duffel bag designed for durability, style, and maximum storage convenience. Built with high-quality, water-resistant material to protect your essentials in all conditions. The spacious main compartment easily fits clothing, shoes, and sports gear, while multiple pockets help you stay organized on the go. Reinforced handles and an adjustable padded shoulder strap ensure comfortable carrying, whether at the gym, training sessions, or travel.', 5999.00, 'nike sports duffel.jpg', 45, NULL),
(38, 5, 'NIKE Sports Watch', 'High-performance sports watch designed to support your active lifestyle with precision, durability, and style. Built with a shock-resistant and water-resistant body, it is perfect for workouts, outdoor training, and everyday wear. The clear digital display provides easy access to time, stopwatch, and fitness tracking features. Lightweight and comfortable strap ensures a secure fit during intense movement without irritation. Long battery life and reliable performance make it a trusted companion for athletes. Ideal for running, gym sessions, cycling, and all sports activities where timing and performance matter.', 6999.00, 'nike sports watch.jpg', 34, NULL),
(39, 6, 'SCAR 7x5f Metal goalpost portable', 'Heavy-duty goal post designed for professional and recreational sports training. Built with high-strength metal for maximum stability, durability, and long-lasting performance even under intense gameplay. The sturdy frame ensures excellent resistance against impact, making it ideal for football and other goal-based sports. Weather-resistant coating protects against rust and outdoor conditions, ensuring year-round use. Easy to assemble and suitable for school grounds, academies, and stadiums. Perfect for athletes and teams focused on improving accuracy, strength, and game performance.', 3999.00, '7x5f Metal goalpost portable.jpg', 15, NULL),
(40, 6, 'FIBER Fiber Reel Measure Tape 100ft', 'Durable 100ft measuring tape designed for accurate and reliable measurements in sports, construction, and outdoor activities. Built with a strong, flexible tape blade that ensures precision over long distances without stretching or breaking. The sturdy casing provides excellent grip and protection against impact, making it suitable for rough use. Smooth retractable mechanism allows easy winding and hassle-free operation. Clear, easy-to-read markings improve measurement accuracy in any environment. Ideal for field setup, sports training grounds, landscaping, and professional use where long-range measurement is required.', 799.00, 'Fiber Reel Measure Tape 100ft.jpg', 45, NULL),
(41, 6, 'TOP High Jump Landing Mat', 'High-performance long jump landing mat designed to ensure maximum safety, comfort, and impact absorption for athletes. Built with high-density foam layers that effectively reduce landing shock and prevent injuries during jumps. The durable outer cover is tear-resistant, weather-resistant, and easy to clean, making it ideal for both indoor and outdoor athletic fields. Non-slip base ensures stability during use, while the soft cushioning provides a safe landing surface for training and competitions. Perfect for schools, sports academies, and professional athletics tracks focused on safety and performance.', 8999.00, 'HIgh Jump Landing Mat.jpg', 36, NULL),
(42, 6, 'PRO Kabbadi 13x10 130 mats', 'Premium-quality kabaddi mat designed for safety, comfort, and professional-level gameplay. Made with high-density foam and durable anti-skid surface to provide excellent grip and shock absorption during intense matches. The cushioned structure helps reduce impact from falls and tackles, ensuring player safety while maintaining high performance. Sweat-resistant and easy-to-clean material makes it ideal for regular training and tournaments. Lightweight yet strong build allows easy installation and portability. Perfect for schools, sports academies, and professional kabaddi courts focused on performance and protection.', 107999.00, 'Kabbadi 13x10 130 mats.jpg', 30, NULL),
(43, 6, 'REEBOK Cricket portable Stump', 'Premium-quality cricket stump set designed for durability, stability, and professional gameplay. Made from high-strength wood or reinforced composite material to withstand powerful impacts during matches and practice sessions. The smooth finish and accurate sizing ensure official match standards for consistent performance. Strong base grip allows firm placement on all pitch surfaces, preventing unwanted movement during play. Weather-resistant coating enhances longevity for both indoor and outdoor use. Ideal for training grounds, academies, and competitive cricket matches. Built for reliability, precision, and long-lasting performance on the field.', 4999.00, 'Reebok Cricket portable Stump.jpg', 40, NULL),
(44, 6, 'SPALDING Basketball Rim', 'Heavy-duty basketball rim designed for durability, strength, and professional-level performance. Built from high-quality solid steel to withstand intense dunks, rebounds, and continuous gameplay. The rust-resistant coating ensures long-lasting outdoor and indoor use in all weather conditions.', 4999.00, 'Spalding Basketball Rim.jpg', 26, NULL),
(45, 6, 'PRO Volleyball Net with cable', 'Premium-quality volleyball net with reinforced cable designed for durability, stability, and professional gameplay. Made from high-strength, weather-resistant nylon mesh that ensures long-lasting performance in both indoor and outdoor courts.', 4999.00, 'Volleyball Net with cable.jpg', 36, NULL),
(46, 6, 'YSBR marking cones 12pcs', 'High-quality training cones designed for agility, speed, and skill development in all sports activities. Made from durable, flexible, and impact-resistant material that can withstand repeated use without breaking or cracking. Bright color design ensures high visibility on any surface, making them ideal for indoor and outdoor training sessions.', 499.00, 'ysbr marking cones 12pcs.jpg', 60, NULL),
(47, 7, 'PRO Barre Pole vault pole 4.5 m', 'Premium-quality pole vault pole designed for maximum flexibility, strength, and performance in athletics. Constructed from high-grade fiberglass or carbon fiber for an ideal balance of lightweight handling and powerful energy return during jumps. Engineered to bend safely and efficiently, helping athletes achieve greater height and improved lift.', 16999.00, 'Barre Pole vault pole 4.5 m.jpg', 45, NULL),
(48, 7, 'OLYMPIA Discus', 'High-quality discus designed for precision, balance, and maximum throwing performance in athletics. Constructed with a durable outer rim and balanced weight distribution to ensure stable flight and consistent spin. The smooth, aerodynamic design reduces air resistance, allowing athletes to achieve greater distance and accuracy.', 8999.00, 'Olympia Discus.jpg', 20, NULL),
(49, 7, 'POLANIK Javelin', 'High-performance javelin designed for accuracy, speed, and maximum throwing distance in athletics. Crafted from lightweight yet strong materials such as aluminum or carbon fiber to ensure optimal balance and durability. The aerodynamic design reduces air resistance, allowing smooth flight and improved throwing performance.', 9999.00, 'polanik Javelin.jpg', 56, NULL),
(50, 7, 'SIRI Shot Put 6 lbs', 'Premium-quality shot put designed for strength training, precision, and competitive athletics performance. Made from solid iron or steel core with a smooth outer finish for optimal grip and consistent release. The perfectly balanced weight ensures accurate throws and helps athletes improve power and technique.', 2999.00, 'Shot Shot Put 6 lbs.jpg', 45, NULL),
(51, 7, 'TRIDENT Hammer Throw 5kg', 'High-quality hammer throw equipment designed for strength, control, and professional athletics performance. Built with a solid metal ball attached to a strong, durable steel wire and comfortable grip handle for secure handling during spins and release.', 5999.00, 'Trident Hammer Throw 5kg.jpg', 54, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `u_id` int(11) NOT NULL,
  `u_name` varchar(255) NOT NULL,
  `u_email` varchar(255) NOT NULL,
  `u_password` varchar(255) NOT NULL,
  `u_phone` varchar(20) DEFAULT NULL,
  `u_address` text DEFAULT NULL,
  `u_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`u_id`, `u_name`, `u_email`, `u_password`, `u_phone`, `u_address`, `u_date`) VALUES
(1, 'Yathish Kumar', 'yathishn66@gmail.com', '$2y$10$voTItjqFP8ZIxtGbxElP5OjP51w.3PYkZkhQpJaOecGjpbOI6aEwa', '8496053434', 'Mangalore,Karnataka,India', '2026-05-15 10:38:29'),
(2, 'adithyan', 'adi@gmail.com', '$2y$10$2i7PPiwxV8Rh3yKbtbPF4Omg0sc3/LIPBASB3sOEJN3SSEoG5hlYe', '9480502788', 'coorg karnataka', '2026-05-25 11:26:43'),
(3, 'narendra', 'naru@gmail.com', '$2y$10$ROjiwfu.duABE4e35dW0cOhJe.NaWjPKRxXlkAUhPEQtaU8yEXT/S', '9471505558', 'uttarakarnataka,karnataka', '2026-05-25 11:29:05'),
(4, 'yashu', 'yashu@gmail.com', '$2y$10$5ZAu/U9C3Ze5DKpZhDyyYezj8Rwdn8FklIDV/VO2F/Y47rT1MJjN2', '9480502766', 'kodagu,karnataka', '2026-05-25 11:48:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`a_id`),
  ADD UNIQUE KEY `a_email` (`a_email`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `u_id` (`u_id`),
  ADD KEY `p_id` (`p_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`f_id`),
  ADD KEY `u_id` (`u_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`o_id`),
  ADD KEY `u_id` (`u_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`pay_id`),
  ADD KEY `o_id` (`o_id`),
  ADD KEY `u_id` (`u_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`p_id`),
  ADD KEY `c_id` (`c_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`u_id`),
  ADD UNIQUE KEY `u_email` (`u_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `f_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `o_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `pay_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `u_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`u_id`) REFERENCES `users` (`u_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`p_id`) REFERENCES `products` (`p_id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`u_id`) REFERENCES `users` (`u_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`u_id`) REFERENCES `users` (`u_id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`o_id`) REFERENCES `orders` (`o_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`u_id`) REFERENCES `users` (`u_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`c_id`) REFERENCES `categories` (`c_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
