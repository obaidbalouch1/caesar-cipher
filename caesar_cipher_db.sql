-- phpMyAdmin SQL Dump
--
-- Database: `caesar_cipher_db`
--
CREATE DATABASE IF NOT EXISTS `caesar_cipher_db`;
USE `caesar_cipher_db`;

-- Table structure for table `cipher_logs`

CREATE TABLE IF NOT EXISTS `cipher_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `shift` int(11) NOT NULL,
  `result_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
