CREATE DATABASE registration_db;

USE registration_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(10) NOT NULL,
  dob DATE,
  gender VARCHAR(10),
  address VARCHAR(255),
  city VARCHAR(50),
  state VARCHAR(50),
  country VARCHAR(50),
  pincode VARCHAR(6),
  qualification VARCHAR(100),
  experience INT,
  skills VARCHAR(255),
  language_known VARCHAR(255),
  color_preference VARCHAR(20),
  range_value INT,
  image_path VARCHAR(255),
  document_path VARCHAR(255),
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  confirm_password VARCHAR(255),
  bio TEXT,
  website VARCHAR(100),
  terms BOOLEAN DEFAULT 0
);
