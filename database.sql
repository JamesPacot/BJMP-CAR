CREATE DATABASE IF NOT EXISTS bjmp_recruitment
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bjmp_recruitment;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(160) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'applicant') NOT NULL DEFAULT 'applicant',
  is_verified TINYINT(1) NOT NULL DEFAULT 0,
  otp_code VARCHAR(12) DEFAULT NULL,
  otp_expires_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  phone VARCHAR(40) DEFAULT '',
  address VARCHAR(255) DEFAULT '',
  birth_date DATE DEFAULT NULL,
  age INT DEFAULT NULL,
  gender ENUM('Male', 'Female') DEFAULT NULL,
  citizenship VARCHAR(80) DEFAULT 'Filipino',
  civil_status VARCHAR(40) DEFAULT 'Single',
  education VARCHAR(190) DEFAULT '',
  eligibility VARCHAR(190) DEFAULT '',
  height VARCHAR(40) DEFAULT '',
  weight VARCHAR(40) DEFAULT '',
  region VARCHAR(40) DEFAULT 'CAR',
  position VARCHAR(120) DEFAULT 'Jail Officer 1',
  notes TEXT,
  status ENUM('Draft', 'For Admin Review', 'Approved', 'Needs Correction', 'Rejected') NOT NULL DEFAULT 'Draft',
  correction_message TEXT,
  submitted_at DATETIME DEFAULT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  requirement_name VARCHAR(190) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(120) NOT NULL,
  file_size INT NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

ALTER TABLE users
  ADD COLUMN IF NOT EXISTS full_name VARCHAR(160) NOT NULL DEFAULT '' AFTER id,
  ADD COLUMN IF NOT EXISTS is_verified TINYINT(1) NOT NULL DEFAULT 0 AFTER role,
  ADD COLUMN IF NOT EXISTS otp_code VARCHAR(12) DEFAULT NULL AFTER is_verified,
  ADD COLUMN IF NOT EXISTS otp_expires_at DATETIME DEFAULT NULL AFTER otp_code;

UPDATE users SET full_name = email WHERE full_name = '';
UPDATE users SET is_verified = 1 WHERE role = 'admin';

ALTER TABLE applications
  ADD COLUMN IF NOT EXISTS correction_message TEXT AFTER status;

INSERT INTO users (full_name, email, password_hash, role, is_verified)
SELECT 'BJMP-CAR Admin', 'admin@bjmp.gov.ph', '$2y$10$//Cg7BXkUFfSyUQxlXVAtec79NkvO710pryzLFMJe9lnDtSWNXs42', 'admin', 1
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@bjmp.gov.ph');

ALTER TABLE documents
  ADD COLUMN IF NOT EXISTS user_id INT NULL AFTER id,
  ADD COLUMN IF NOT EXISTS requirement_name VARCHAR(190) NULL AFTER user_id,
  ADD COLUMN IF NOT EXISTS original_name VARCHAR(255) NULL AFTER requirement_name,
  ADD COLUMN IF NOT EXISTS stored_name VARCHAR(255) NULL AFTER original_name,
  ADD COLUMN IF NOT EXISTS mime_type VARCHAR(120) NULL AFTER stored_name,
  ADD COLUMN IF NOT EXISTS file_size INT NULL AFTER mime_type;
