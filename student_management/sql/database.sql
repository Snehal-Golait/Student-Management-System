-- Student Management System Database
-- Created for CodeIgniter 3

CREATE DATABASE IF NOT EXISTS student_management;
USE student_management;

-- Users table (admin/teacher login)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','teacher') DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `course_code` VARCHAR(20) NOT NULL UNIQUE,
  `course_name` VARCHAR(150) NOT NULL,
  `description` TEXT,
  `credits` INT DEFAULT 3,
  `status` ENUM('active','inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students table
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` VARCHAR(20) NOT NULL UNIQUE,
  `first_name` VARCHAR(80) NOT NULL,
  `last_name` VARCHAR(80) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20),
  `dob` DATE,
  `gender` ENUM('male','female','other'),
  `address` TEXT,
  `course_id` INT,
  `enrollment_date` DATE DEFAULT (CURRENT_DATE),
  `status` ENUM('active','inactive','graduated') DEFAULT 'active',
  `photo` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE SET NULL
);

-- Attendance table
CREATE TABLE IF NOT EXISTS `attendance` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `course_id` INT NOT NULL,
  `date` DATE NOT NULL,
  `status` ENUM('present','absent','late') DEFAULT 'present',
  `remarks` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@sms.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('John Teacher', 'teacher@sms.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher');

-- Insert sample courses
INSERT INTO `courses` (`course_code`, `course_name`, `description`, `credits`) VALUES
('CS101', 'Introduction to Computer Science', 'Fundamentals of programming and CS concepts', 4),
('MATH201', 'Advanced Mathematics', 'Calculus, algebra, and statistics', 3),
('ENG101', 'English Communication', 'Academic writing and oral communication', 3),
('PHY201', 'Physics I', 'Mechanics, thermodynamics and waves', 4),
('BUS301', 'Business Management', 'Principles of management and leadership', 3);

-- Insert sample students
INSERT INTO `students` (`student_id`, `first_name`, `last_name`, `email`, `phone`, `dob`, `gender`, `course_id`, `enrollment_date`) VALUES
('STU001', 'Alice', 'Johnson', 'alice@example.com', '9876543210', '2002-03-15', 'female', 1, '2024-01-10'),
('STU002', 'Bob', 'Smith', 'bob@example.com', '9876543211', '2001-07-22', 'male', 2, '2024-01-10'),
('STU003', 'Carol', 'Williams', 'carol@example.com', '9876543212', '2003-11-05', 'female', 1, '2024-02-01'),
('STU004', 'David', 'Brown', 'david@example.com', '9876543213', '2002-05-18', 'male', 3, '2024-02-01'),
('STU005', 'Eva', 'Davis', 'eva@example.com', '9876543214', '2001-09-30', 'female', 4, '2024-03-01');

-- Insert sample attendance
INSERT INTO `attendance` (`student_id`, `course_id`, `date`, `status`) VALUES
(1, 1, CURDATE(), 'present'),
(2, 2, CURDATE(), 'present'),
(3, 1, CURDATE(), 'absent'),
(4, 3, CURDATE(), 'late'),
(5, 4, CURDATE(), 'present');
