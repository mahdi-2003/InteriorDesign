CREATE DATABASE IF NOT EXISTS interior_design;

USE interior_design;

CREATE TABLE IF NOT EXISTS consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    room_type VARCHAR(50) NOT NULL,
    design_style VARCHAR(50) NOT NULL,
    budget DECIMAL(12,2) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
