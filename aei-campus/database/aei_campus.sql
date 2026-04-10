-- AEI Digital Campus Database Schema
-- Database: aei_campus

CREATE DATABASE IF NOT EXISTS aei_campus;
USE aei_campus;

-- Users table (stores login credentials for all roles)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher', 'admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students table (extends users)
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course VARCHAR(100) NOT NULL,
    semester INT,
    roll_number VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Teachers table (extends users)
CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    department VARCHAR(100) NOT NULL,
    designation VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Subjects table
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE,
    semester INT,
    course VARCHAR(100)
);

-- Study Materials table
CREATE TABLE materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    teacher_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
);

-- Assignments table
CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    teacher_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    question TEXT NOT NULL,
    deadline DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
);

-- Assignment Submissions table
CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    assignment_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    remarks TEXT,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE
);

-- Attendance table
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'late') NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, subject_id, date)
);

-- Results table
CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    marks_obtained INT NOT NULL,
    total_marks INT DEFAULT 100,
    grade VARCHAR(5),
    exam_type VARCHAR(50),
    exam_date DATE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Notices table
CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    posted_by INT,
    target_audience ENUM('all', 'students', 'teachers', 'admin') DEFAULT 'all',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Sample Data Insertion

-- Admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@aei.ac.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Teacher users (password: teacher123)
INSERT INTO users (name, email, password, role) VALUES 
('Dr. Rajesh Kumar', 'teacher1@aei.ac.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'),
('Prof. Anita Sharma', 'teacher2@aei.ac.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher');

-- Student users (password: student123)
INSERT INTO users (name, email, password, role) VALUES 
('Amit Das', 'student1@aei.ac.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Priya Singh', 'student2@aei.ac.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('Rahul Borgohain', 'student3@aei.ac.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student');

-- Add teacher details
INSERT INTO teachers (user_id, department, designation) VALUES 
(2, 'Computer Science', 'Assistant Professor'),
(3, 'Electronics', 'Professor');

-- Add student details
INSERT INTO students (user_id, course, semester, roll_number) VALUES 
(4, 'B.Tech CSE', 3, 'CSE2021001'),
(5, 'B.Tech CSE', 3, 'CSE2021002'),
(6, 'B.Tech ECE', 4, 'ECE2020015');

-- Add subjects
INSERT INTO subjects (name, code, semester, course) VALUES 
('Data Structures', 'CS301', 3, 'B.Tech CSE'),
('Database Management', 'CS302', 3, 'B.Tech CSE'),
('Digital Electronics', 'EC401', 4, 'B.Tech ECE'),
('Object Oriented Programming', 'CS303', 3, 'B.Tech CSE');

-- Add sample notice
INSERT INTO notices (title, message, posted_by, target_audience) VALUES 
('Mid-Term Examination Schedule', 'Mid-term exams will be conducted from 15th November 2024. Please prepare accordingly.', 1, 'all'),
('Holiday Notice', 'College will remain closed on 2nd October for Gandhi Jayanti.', 1, 'all');

-- Sample attendance records
INSERT INTO attendance (student_id, subject_id, date, status) VALUES 
(1, 1, '2024-10-01', 'present'),
(1, 1, '2024-10-02', 'present'),
(1, 1, '2024-10-03', 'absent'),
(2, 1, '2024-10-01', 'present'),
(2, 1, '2024-10-02', 'present'),
(2, 1, '2024-10-03', 'present');

-- Sample results
INSERT INTO results (student_id, subject_id, marks_obtained, total_marks, grade, exam_type, exam_date) VALUES 
(1, 1, 78, 100, 'B', 'Mid-Term', '2024-09-15'),
(1, 2, 85, 100, 'A', 'Mid-Term', '2024-09-16'),
(2, 1, 92, 100, 'A+', 'Mid-Term', '2024-09-15'),
(2, 2, 88, 100, 'A', 'Mid-Term', '2024-09-16');

-- Sample assignment
INSERT INTO assignments (subject_id, teacher_id, title, question, deadline) VALUES 
(1, 1, 'Linked List Implementation', 'Implement singly linked list with insert, delete, and display operations.', '2024-11-30'),
(2, 1, 'SQL Queries Practice', 'Write SQL queries for JOIN, GROUP BY, and subqueries.', '2024-11-25');
