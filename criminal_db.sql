CREATE DATABASE IF NOT EXISTS criminal_db;
USE criminal_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL,
    role ENUM('police','cbi','jailer') NOT NULL
);

INSERT INTO users (username, password, role) VALUES
('police1', '1234', 'police'),
('cbi1', '1234', 'cbi'),
('jailer1', '1234', 'jailer');

CREATE TABLE criminals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    crime TEXT,
    arrest_date DATE
);

CREATE TABLE cases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    case_title VARCHAR(100),
    status VARCHAR(50),
    assigned_to VARCHAR(50)
);

CREATE TABLE firs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    case_id INT,
    file_path VARCHAR(255)
);

CREATE TABLE prisoners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    sentence VARCHAR(255),
    behavior VARCHAR(255)
);