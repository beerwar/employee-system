CREATE DATABASE IF NOT EXISTS employee_db;
USE employee_db;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_number VARCHAR(30) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    shift_number INT NOT NULL
);

INSERT INTO employees (employee_number, full_name, email, department, shift_number) VALUES
    ('EMP-001', 'Jordan Garcia', 'jordan@example.test', 'Customer Support', 1),
    ('EMP-002', 'Morgan Cruz', 'morgan@example.test', 'Operations', 2),
    ('EMP-003', 'Riley Santos', 'riley@example.test', 'Finance', 4);
