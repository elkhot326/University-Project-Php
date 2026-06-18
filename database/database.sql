-- University Portal System - Database Schema
-- Create and select the database

CREATE DATABASE IF NOT EXISTS university_portal;
USE university_portal;

-- Users Table (Admins & Students)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Departments Table
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses Table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT,
    department_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
);

-- News Table
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NOT NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Enrollments Table
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_enrollment (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Insert default admin account
-- Password: admin123
INSERT INTO users (name, email, password, role) VALUES (
    'System Admin',
    'admin@university.edu',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin'
);

-- Sample departments
INSERT INTO departments (name, description) VALUES
('Computer Science', 'Study of computation, algorithms, and software development.'),
('Business Administration', 'Study of management, finance, and entrepreneurship.'),
('Engineering', 'Study of applied mathematics and physical sciences.');

-- Sample courses
INSERT INTO courses (name, code, description, department_id) VALUES
('Introduction to Programming', 'CS101', 'Fundamentals of programming using Python.', 1),
('Data Structures', 'CS201', 'Arrays, linked lists, trees, and graphs.', 1),
('Database Systems', 'CS301', 'Relational databases and SQL.', 1),
('Principles of Marketing', 'BA101', 'Consumer behavior and marketing strategies.', 2),
('Financial Accounting', 'BA201', 'Basics of accounting and financial statements.', 2),
('Thermodynamics', 'EN101', 'Laws of thermodynamics and heat transfer.', 3);
