SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;


CREATE TABLE `tbl_admin` (
  `id` int UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_category` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_category` (`id`, `title`, `image_name`, `featured`, `active`) VALUES
(5, 'Desserts', 'Food_Category_761.png', 'Yes', 'Yes'),
(6, 'Side Dishes', 'Food_Category_580.png', 'Yes', 'Yes'),
(8, 'Main Course', 'Food_Category_205.png', 'Yes', 'Yes');

CREATE TABLE `tbl_food` (
  `id` int UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_food` (`id`, `category_id`, `title`, `description`, `price`, `image_name`, `featured`, `active`) VALUES
(14, 5, 'Apple pie with cream', 'A mixture of cream, sugar, and sometimes eggs.', 15.00, 'Food-Name-9990.jpg', 'Yes', 'Yes'),
(15, 5, 'Vanilla Ice Cream', 'Made from a base of cream, milk, sugar, and vanilla extract or bean seeds. ', 12.00, 'Food-Name-6284.jpg', 'Yes', 'Yes'),
(16, 5, 'Crêpes Suzette', 'It is famously served flambéed—set on fire tableside.', 10.00, 'Food-Name-9865.jpg', 'Yes', 'Yes'),
(19, 6, 'Mixed Green Salad', 'A versatile, nutrient-dense dish.', 22.00, 'Food-Name-9371.jpg', 'Yes', 'Yes'),
(20, 6, 'Garlic Bread', 'A popular dish made of bread topped with a mixture of ingredients.', 21.00, 'Food-Name-5365.jpg', 'Yes', 'Yes'),
(21, 8, 'Swedish Eggplant', 'Signature food. Favoured by all.', 15.00, 'Food-Name-2928.jpg', 'Yes', 'Yes'),
(22, 8, 'Vegies Pie', 'A taste of Italian dish.', 12.00, 'Food-Name-377.jpg', 'Yes', 'Yes');
CREATE TABLE `vw_food_search` (
`id` int unsigned
,`food_title` varchar(100)
,`description` text
,`price` decimal(10,2)
,`image_name` varchar(255)
,`featured` varchar(10)
,`active` varchar(10)
,`category_title` varchar(100)
);


ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `tbl_food`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_food_category` (`category_id`);


ALTER TABLE `tbl_admin`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `tbl_category`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

ALTER TABLE `tbl_food`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
DROP TABLE IF EXISTS `vw_food_search`;

CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `vw_food_search`  AS SELECT `f`.`id` AS `id`, `f`.`title` AS `food_title`, `f`.`description` AS `description`, `f`.`price` AS `price`, `f`.`image_name` AS `image_name`, `f`.`featured` AS `featured`, `f`.`active` AS `active`, `c`.`title` AS `category_title` FROM (`tbl_food` `f` join `tbl_category` `c` on((`f`.`category_id` = `c`.`id`))) WHERE ((`f`.`active` = 'Yes') AND (`c`.`active` = 'Yes')) ;


ALTER TABLE `tbl_food`
  ADD CONSTRAINT `fk_food_category` FOREIGN KEY (`category_id`) REFERENCES `tbl_category` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
