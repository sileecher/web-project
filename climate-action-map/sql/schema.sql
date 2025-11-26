CREATE DATABASE IF NOT EXISTS climate_action_map CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE climate_action_map;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin','organizer') DEFAULT 'user',
    city VARCHAR(100),
    bio TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at DATETIME,
    updated_at DATETIME
);

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    type VARCHAR(50) NOT NULL,
    description TEXT,
    city VARCHAR(120),
    address VARCHAR(200),
    latitude VARCHAR(50),
    longitude VARCHAR(50),
    date_time DATETIME,
    capacity INT NOT NULL,
    created_by INT,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at DATETIME,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE event_participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    joined_at DATETIME,
    UNIQUE KEY unique_participation (event_id, user_id),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT,
    created_at DATETIME,
    is_deleted TINYINT(1) DEFAULT 0,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_text TEXT NOT NULL,
    option_a VARCHAR(255),
    option_b VARCHAR(255),
    option_c VARCHAR(255),
    option_d VARCHAR(255),
    correct_option CHAR(1) NOT NULL
);

CREATE TABLE quiz_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    user_id INT NOT NULL,
    chosen_option CHAR(1),
    is_correct BOOLEAN,
    answered_at DATETIME,
    FOREIGN KEY (question_id) REFERENCES quiz_questions(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Seed admin user (password: admin123)
INSERT INTO users (name, email, password_hash, role, city, bio, status, created_at, updated_at)
VALUES ('Admin', 'admin@example.com', '$2y$10$WnE4KDyDRr1IkeM4R2QnBeFoC9KFRsSyQAKeAUgd8Mv1iR2lBcq2y', 'admin', 'Ankara', 'Platform admin', 'active', NOW(), NOW());

-- Sample approved event
INSERT INTO events (title, type, description, city, address, latitude, longitude, date_time, capacity, created_by, status, created_at)
VALUES ('Green Park Tree Planting', 'tree_planting', 'Join us to plant native trees and learn about soil health.', 'Ankara', 'Green Park', '39.9334', '32.8597', DATE_ADD(NOW(), INTERVAL 7 DAY), 20, 1, 'approved', NOW());

-- Sample quiz question
INSERT INTO quiz_questions (question_text, option_a, option_b, option_c, option_d, correct_option)
VALUES ('Which gas is primarily responsible for global warming?', 'Carbon dioxide', 'Oxygen', 'Nitrogen', 'Helium', 'A');
