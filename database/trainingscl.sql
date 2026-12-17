-- =========================================================================
-- Tutor Management System - Database Schema for 'trainingscl'
-- =========================================================================

CREATE DATABASE IF NOT EXISTS trainingscl CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE trainingscl;

-- -------------------------------------------------------------------------
-- Table: registerform
-- Stores tutor information (Staff Number, Name, Address, Email, Date of Employment)
-- -------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS registerform (
    snum VARCHAR(50) NOT NULL PRIMARY KEY COMMENT 'Staff Number (Unique Identifier)',
    name VARCHAR(100) NOT NULL COMMENT 'Tutor Full Name',
    address VARCHAR(255) NOT NULL COMMENT 'Tutor Residential/Office Address',
    email VARCHAR(100) NOT NULL COMMENT 'Tutor Email Address',
    DOE DATE NOT NULL COMMENT 'Date Of Employment',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Record Creation Timestamp',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Record Update Timestamp'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------
-- Sample / Seed Data (Clearly separated for testing CRUD operations)
-- -------------------------------------------------------------------------
-- NOTE: Uncomment the insert statements below to populate sample data for testing.
/*
INSERT INTO registerform (snum, name, address, email, DOE) VALUES
('T001', 'John Doe', '123 Education Lane, New York', 'john.doe@example.com', '2022-01-15'),
('T002', 'Jane Smith', '456 Academy Road, Boston', 'jane.smith@example.com', '2023-05-20'),
('T003', 'Robert Johnson', '789 University Blvd, Chicago', 'robert.johnson@example.com', '2024-08-10');
*/
