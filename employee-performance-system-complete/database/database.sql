CREATE DATABASE IF NOT EXISTS employee_performance;

USE employee_performance;

CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','employee') DEFAULT 'employee'
);

CREATE TABLE employees(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    department VARCHAR(100),
    designation VARCHAR(100),
    experience INT,
    salary DECIMAL(10,2)
);