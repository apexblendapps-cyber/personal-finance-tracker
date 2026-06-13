-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: Jun 12, 2026 at 09:57 AM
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
-- Database: `personal_finance_tracker`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

DROP TABLE IF EXISTS `account`;
CREATE TABLE IF NOT EXISTS `account` (
  `account_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `account_type_id` int NOT NULL,
  `balance` decimal(15,2) DEFAULT '0.00',
  `account_name` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`account_id`),
  KEY `fk_user` (`user_id`),
  KEY `fk_type` (`account_type_id`)
) ENGINE=MyISAM AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`account_id`, `user_id`, `account_type_id`, `balance`, `account_name`) VALUES
(24, 8, 3, 0.00, NULL),
(23, 8, 2, 0.00, NULL),
(22, 8, 1, 0.00, NULL),
(21, 3, 3, 20000.00, NULL),
(20, 3, 2, 74976.00, NULL),
(19, 3, 1, 60000.00, NULL),
(25, 9, 1, 20000.00, NULL),
(26, 9, 2, 100000.00, NULL),
(27, 9, 3, 0.00, NULL),
(28, 3, 2, 10000.00, 'New savings'),
(29, 10, 1, 0.00, NULL),
(30, 10, 2, 0.00, NULL),
(31, 10, 3, 0.00, NULL),
(32, 11, 1, 0.00, NULL),
(33, 11, 2, 0.00, NULL),
(34, 11, 3, 0.00, NULL),
(35, 12, 1, 0.00, NULL),
(36, 12, 2, 0.00, NULL),
(37, 12, 3, 0.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `accounttype`
--

DROP TABLE IF EXISTS `accounttype`;
CREATE TABLE IF NOT EXISTS `accounttype` (
  `type_id` int NOT NULL AUTO_INCREMENT,
  `type_name` varchar(50) NOT NULL,
  PRIMARY KEY (`type_id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `accounttype`
--

INSERT INTO `accounttype` (`type_id`, `type_name`) VALUES
(1, 'cash'),
(2, 'savings'),
(3, 'external');

-- --------------------------------------------------------

--
-- Table structure for table `budget`
--

DROP TABLE IF EXISTS `budget`;
CREATE TABLE IF NOT EXISTS `budget` (
  `budget_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `monthly_budget` decimal(12,2) NOT NULL,
  `month_year` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_reset` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`budget_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `budget`
--

INSERT INTO `budget` (`budget_id`, `user_id`, `monthly_budget`, `month_year`, `created_at`, `last_reset`) VALUES
(1, 3, 50000.00, '2026-05', '2026-05-25 02:59:43', '2026-05-28 04:39:18');

-- --------------------------------------------------------

--
-- Table structure for table `totalbalance`
--

DROP TABLE IF EXISTS `totalbalance`;
CREATE TABLE IF NOT EXISTS `totalbalance` (
  `t_balance_id` decimal(15,2) DEFAULT '0.00',
  `user_id` int DEFAULT NULL,
  KEY `fk_user` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

DROP TABLE IF EXISTS `transaction`;
CREATE TABLE IF NOT EXISTS `transaction` (
  `transaction_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `from_account_id` int DEFAULT NULL,
  `to_account_id` int DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `t_type_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `category` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`transaction_id`),
  KEY `fk_trans_user` (`user_id`),
  KEY `fk_trans_from` (`from_account_id`),
  KEY `fk_trans_to` (`to_account_id`),
  KEY `fk_trans_type` (`t_type_id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaction`
--

INSERT INTO `transaction` (`transaction_id`, `user_id`, `from_account_id`, `to_account_id`, `amount`, `description`, `t_type_id`, `created_at`, `category`) VALUES
(3, 3, 21, 19, 50000.00, 'May month salary', 1, '2026-05-08 13:53:02', 'Salary'),
(4, 3, 19, 21, 10000.00, 'May car emi', 2, '2026-05-08 13:57:47', 'loan'),
(5, 3, 19, 20, 20000.00, 'Savings for  a home', 3, '2026-05-08 14:00:08', 'saving'),
(6, 3, 21, 19, 40000.00, 'June month salary', 1, '2026-05-08 16:34:11', 'salary'),
(7, 3, 21, 21, 20000.00, 'Gift', 1, '2026-05-08 16:37:38', 'gift'),
(8, 3, 19, 21, 10000.00, 'Shopping', 2, '2026-05-20 14:19:44', 'shopping'),
(9, 3, 19, 21, 10000.00, 'Trip', 2, '2026-05-25 03:01:17', NULL),
(10, 9, 27, 26, 100000.00, 'Salary', 1, '2026-05-25 04:48:30', 'salary'),
(11, 9, 27, 25, 20000.00, 'Phone', 1, '2026-05-25 04:49:29', 'electronic'),
(12, 3, 20, 21, 5000.00, 'June month grocery', 2, '2026-05-28 04:40:26', 'Grocery'),
(13, 3, 21, 20, 50000.00, 'June month salary', 1, '2026-05-28 04:42:25', 'salary'),
(14, 3, 19, 20, 10000.00, 'Savings for a car', 3, '2026-05-28 04:43:20', 'electronic'),
(15, 3, 20, 21, 23.00, 'kldjs', 2, '2026-05-28 04:44:21', 'xn'),
(16, 3, 20, 21, 1.00, 'swkq', 2, '2026-05-28 04:44:48', 'jaksj'),
(17, 3, 19, 28, 10000.00, 'New car', 3, '2026-05-28 04:46:25', 'vehicle');

-- --------------------------------------------------------

--
-- Table structure for table `transactiontype`
--

DROP TABLE IF EXISTS `transactiontype`;
CREATE TABLE IF NOT EXISTS `transactiontype` (
  `t_type_id` int NOT NULL AUTO_INCREMENT,
  `type_name` varchar(20) NOT NULL,
  PRIMARY KEY (`t_type_id`),
  UNIQUE KEY `type_name` (`type_name`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transactiontype`
--

INSERT INTO `transactiontype` (`t_type_id`, `type_name`) VALUES
(1, 'income'),
(2, 'expense'),
(3, 'transfer');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_reset` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `created_at`, `last_reset`) VALUES
(2, 'hello', 'hello@gmail.com', 'Satabda@123', '2026-05-05 13:21:57', '2026-05-25 03:56:04'),
(3, 'satabda', 'dev.satabda@gmail.com', 'Satabda@123', '2026-05-05 15:38:24', '2026-05-25 03:56:04'),
(4, 'satabdagogoi', 'imsatabdagogoi@gmail.com', 'Satabda@123', '2026-05-08 15:36:25', '2026-05-25 03:56:04'),
(5, 'helloworld', 'helloworld@gmail.com', 'Satabda@123', '2026-05-24 11:41:23', '2026-05-25 03:56:04'),
(6, 'helloearth', 'helloearth@gmail.com', 'Satabda@123', '2026-05-24 11:47:38', '2026-05-25 03:56:04'),
(7, 'helloassam', 'helloassam@gmail.com', 'Satabda@123', '2026-05-24 11:54:30', '2026-05-25 03:56:04'),
(8, 'helloabharat', 'hellobharat@gmail.com', 'Satabda@123', '2026-05-24 11:56:17', '2026-05-25 03:56:04'),
(9, 'hellosg', 'hellosg@gmail.com', 'Satabda@123', '2026-05-25 04:29:29', '2026-05-25 04:29:29'),
(10, 'sg', 'sg@gmail.com', '12345', '2026-05-28 04:58:02', '2026-05-28 04:58:02'),
(11, 'sg1', 'sg1@gmail.com', 'Satabda@codex123', '2026-05-28 05:11:30', '2026-05-28 05:11:30'),
(12, 'devsatabda', 'dev.satabdagogoi@gmail.com', 'Imsatabda@codex123', '2026-06-12 09:53:54', '2026-06-12 09:53:54');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
