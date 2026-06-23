-- Create the database
CREATE DATABASE IF NOT EXISTS student_management;
USE student_management;

-- Create the students table
CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    roll_number VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    department VARCHAR(100),
    semester INT,
    gpa DECIMAL(3, 2),
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Active', 'Inactive') DEFAULT 'Active'
);

-- Insert sample data (optional)
INSERT INTO students (roll_number, first_name, last_name, email, phone, date_of_birth, gender, department, semester, gpa, status)
VALUES 
('CS-001', 'Ahmed', 'Khan', 'ahmed.khan@gcuf.edu.pk', '03001234567', '2004-05-15', 'Male', 'Computer Science', 4, 3.5, 'Active'),
('CS-002', 'Fatima', 'Ali', 'fatima.ali@gcuf.edu.pk', '03109876543', '2003-08-22', 'Female', 'Computer Science', 4, 3.7, 'Active'),
('CS-003', 'Hassan', 'Malik', 'hassan.malik@gcuf.edu.pk', '03211234567', '2004-12-10', 'Male', 'Computer Science', 3, 3.2, 'Active');
