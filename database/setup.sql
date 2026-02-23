-- Create the portfolio database
CREATE DATABASE IF NOT EXISTS iportfolio;
USE iportfolio;

-- Create messages table for contact form
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create projects table
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    client VARCHAR(100),
    project_date DATE,
    project_url VARCHAR(255),
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Drop existing skills table if exists
DROP TABLE IF EXISTS skills;

-- Create skills table
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    proficiency INT CHECK (proficiency BETWEEN 0 AND 100),
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Drop existing testimonials table if exists
DROP TABLE IF EXISTS testimonials;

-- Create testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    client_title VARCHAR(100),
    testimonial TEXT NOT NULL,
    client_image VARCHAR(255),
    rating INT CHECK (rating BETWEEN 1 AND 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create sample data for skills
INSERT INTO skills (name, proficiency, category) VALUES
('HTML', 100, 'Frontend'),
('CSS', 90, 'Frontend'),
('JavaScript', 85, 'Frontend'),
('PHP', 80, 'Backend'),
('MySQL', 75, 'Backend'),
('React', 70, 'Frontend'),
('Node.js', 65, 'Backend');

-- Create sample project
INSERT INTO projects (title, description, category, client, project_date, project_url) VALUES
('Portfolio Website', 'A personal portfolio website showcasing my work and skills', 'Web Design', 'Personal', '2024-01-01', 'https://example.com/portfolio');

-- Create sample testimonial
INSERT INTO testimonials (client_name, client_title, testimonial, rating) VALUES
('John Doe', 'CEO, Tech Company', 'Excellent work and very professional approach. Would definitely recommend!', 5); 