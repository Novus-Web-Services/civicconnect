-- CivicConnect Database Schema
-- Create Database
CREATE DATABASE IF NOT EXISTS civicconnect;
USE civicconnect;

-- Users Table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('citizen', 'authority', 'admin') DEFAULT 'citizen',
    phone VARCHAR(15),
    address TEXT,
    city VARCHAR(50),
    district VARCHAR(50),
    status ENUM('active', 'banned', 'inactive') DEFAULT 'active',
    profile_picture VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
);

-- Categories Table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(50),
    weight INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
);

-- Complaints Table
CREATE TABLE complaints (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    location_lat DECIMAL(10, 8),
    location_lng DECIMAL(11, 8),
    location_address VARCHAR(255),
    image VARCHAR(255),
    status ENUM('pending', 'in_progress', 'resolved', 'rejected') DEFAULT 'pending',
    votes INT DEFAULT 0,
    priority_score INT DEFAULT 0,
    assigned_to INT,
    rejection_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_user (user_id),
    INDEX idx_category (category_id),
    INDEX idx_assigned (assigned_to),
    INDEX idx_created (created_at),
    INDEX idx_priority (priority_score)
);

-- Votes/Upvotes Table
CREATE TABLE votes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    complaint_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
    UNIQUE KEY unique_vote (user_id, complaint_id),
    INDEX idx_complaint (complaint_id)
);

-- Remarks/Comments Table
CREATE TABLE remarks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    complaint_id INT NOT NULL,
    user_id INT NOT NULL,
    remark TEXT NOT NULL,
    before_image VARCHAR(255),
    after_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_complaint (complaint_id),
    INDEX idx_user (user_id)
);

-- Notifications Table
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    complaint_id INT NOT NULL,
    message TEXT NOT NULL,
    type ENUM('status_update', 'assignment', 'vote', 'remark', 'system') DEFAULT 'system',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_read (is_read),
    INDEX idx_created (created_at)
);

-- Assignments Table (Complaint to Authority)
CREATE TABLE assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    complaint_id INT NOT NULL,
    authority_id INT NOT NULL,
    assigned_by INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('assigned', 'in_progress', 'completed') DEFAULT 'assigned',
    FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
    FOREIGN KEY (authority_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id),
    INDEX idx_complaint (complaint_id),
    INDEX idx_authority (authority_id)
);

-- Reports Table
CREATE TABLE reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_date DATE NOT NULL,
    total_complaints INT DEFAULT 0,
    pending_complaints INT DEFAULT 0,
    resolved_complaints INT DEFAULT 0,
    rejected_complaints INT DEFAULT 0,
    in_progress_complaints INT DEFAULT 0,
    total_votes INT DEFAULT 0,
    most_complained_area VARCHAR(255),
    most_complained_category INT,
    most_active_authority INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (most_complained_category) REFERENCES categories(id),
    FOREIGN KEY (most_active_authority) REFERENCES users(id),
    UNIQUE KEY unique_date (report_date)
);

-- Insert Sample Categories
INSERT INTO categories (name, description, weight) VALUES
('Road Damage', 'Potholes, cracks, and damaged roads', 2),
('Water Supply', 'Water leakage, shortage, and quality issues', 2),
('Electricity', 'Power cuts, damaged poles, and electrical hazards', 1),
('Sanitation', 'Garbage collection, drainage, and cleaning issues', 1),
('Street Lights', 'Non-functional or damaged street lights', 1),
('Public Safety', 'Accidents, hazards, and safety concerns', 3),
('Parks & Green Spaces', 'Park maintenance and landscaping', 1),
('Public Transport', 'Bus stops, routes, and transport issues', 1),
('Building Violations', 'Construction and structural issues', 1),
('Other', 'Other civic issues', 1);

-- Insert Sample Admin User (password: password)
INSERT INTO users (name, email, password, role, phone, city, status) VALUES
('Admin User', 'patelayush349@gmail.com', '$2y$10$8O.9Lja5DdP0eWDsWjB7d.EJ8rY8W7q1qF2N7mK3pP5w8H6X2K0q6', 'admin', '9876543210', 'Admin City', 'active');

-- Insert Sample Authority User (password: password)
INSERT INTO users (name, email, password, role, phone, city, district, status) VALUES
('Officer Road Department', 'novus.web.service@gmail.com', '$2y$10$8O.9Lja5DdP0eWDsWjB7d.EJ8rY8W7q1qF2N7mK3pP5w8H6X2K0q6', 'authority', '9876543211', 'City A', 'District A', 'active');

-- Insert Sample Citizen Users (password: password)
INSERT INTO users (name, email, password, role, phone, city, status) VALUES
('John Doe', 'john@civicconnect.com', '$2y$10$8O.9Lja5DdP0eWDsWjB7d.EJ8rY8W7q1qF2N7mK3pP5w8H6X2K0q6', 'citizen', '9123456789', 'City A', 'active'),
('Jane Smith', 'jane@civicconnect.com', '$2y$10$8O.9Lja5DdP0eWDsWjB7d.EJ8rY8W7q1qF2N7mK3pP5w8H6X2K0q6', 'citizen', '9123456790', 'City A', 'active');
