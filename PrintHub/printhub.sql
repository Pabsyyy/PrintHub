-- PrintHub Database Schema

CREATE DATABASE IF NOT EXISTS printhub;
USE printhub;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer'
);

-- Branches table
CREATE TABLE branches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch_name VARCHAR(100) NOT NULL,
    location VARCHAR(255)
);

-- Insert sample branches
INSERT INTO branches (branch_name, location) VALUES
('PrintHub Main', 'located beside the Candon City Malla'),
('PrintHub ISPSC', 'located infront of ISPC MAIN CAMPUS'),
('PrintHub Sta lucia', 'located at Sta. lucia Plaza');

-- Print jobs table
CREATE TABLE print_jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    branch VARCHAR(100) NOT NULL,
    paper_size VARCHAR(50) NOT NULL,
    paper_type VARCHAR(50) NOT NULL,
    color_option VARCHAR(50) NOT NULL,
    copies INT NOT NULL,
    cost DECIMAL(10,2) NOT NULL,
    file_path VARCHAR(255),
    preferred_pickup_date DATE,
    preferred_pickup_time TIME,
    payment_method VARCHAR(50),
    status ENUM('Pending', 'Approved', 'Completed', 'Ready for pickup') DEFAULT 'Pending',
    date_submitted TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert a sample admin user (password: admin123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@printhub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
('Pabs', 'Pabs@admin.com', 'admin123' 'admin');
