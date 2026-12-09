CREATE DATABASE IF NOT EXISTS elearning_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE elearning_db;

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS courses (
    course_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(120) NOT NULL,
    description TEXT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS enrolments (
    enrolment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_enrolments_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_enrolments_course FOREIGN KEY (course_id)
        REFERENCES courses(course_id) ON DELETE CASCADE,
    CONSTRAINT uq_user_course UNIQUE (user_id, course_id)
) ENGINE=InnoDB;

INSERT INTO courses (course_name, description, status)
SELECT 'Web Development', 'Learn the fundamentals of creating websites and web applications.', 'active'
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE course_name = 'Web Development');

INSERT INTO courses (course_name, description, status)
SELECT 'Python Programming', 'Learn programming concepts and problem solving using Python.', 'active'
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE course_name = 'Python Programming');

INSERT INTO courses (course_name, description, status)
SELECT 'Database Management', 'Understand databases, tables, SQL queries and data management.', 'active'
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE course_name = 'Database Management');
