-- ============================================
-- Ember & Oak — Database Schema
-- ============================================

-- Create database (run this once)
CREATE DATABASE IF NOT EXISTS ember_oak
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ember_oak;

-- Contacts table — stores contact form submissions
CREATE TABLE IF NOT EXISTS contacts (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(255)  NOT NULL,
    phone      VARCHAR(20)   DEFAULT NULL,
    message    TEXT          NOT NULL,
    created_at DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_created_at (created_at),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
