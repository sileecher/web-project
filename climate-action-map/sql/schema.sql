-- ----------------------------------------
--   CLEAN & FINAL SCHEMA FOR THE PROJECT
--   Climate Action & Participation Map
-- ----------------------------------------

DROP DATABASE IF EXISTS climate_action_map;
CREATE DATABASE climate_action_map
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE climate_action_map;

-- ===============================
-- USERS
-- ===============================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user','admin','organizer') DEFAULT 'user',
    city VARCHAR(100),

    avatar_url VARCHAR(255) DEFAULT '/assets/img/default-avatar.png',
    bio TEXT,

    status ENUM('active','inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    reset_token VARCHAR(255),
    reset_expires DATETIME
);

-- ===============================
-- EVENTS
-- ===============================
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    type VARCHAR(50) NOT NULL,
    description TEXT,
    city VARCHAR(120),
    address VARCHAR(200),
    latitude VARCHAR(50),
    longitude VARCHAR(50),
    date_time DATETIME NOT NULL,
    capacity INT NOT NULL,

    created_by INT NOT NULL,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- ===============================
-- EVENT PARTICIPANTS
-- ===============================
CREATE TABLE event_participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,

    answer TEXT,

    joined_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY (event_id, user_id),

    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ===============================
-- EVENT FEEDBACK
-- ===============================
CREATE TABLE event_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL,
    feedback TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_feedback (event_id, user_id),

    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ===============================
-- COMMENTS
-- ===============================
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,

    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ===============================
-- DEFAULT ADMIN USER
-- ===============================
INSERT INTO users (
    name, email, password_hash, role, city, avatar_url, bio, status
) VALUES (
    'Admin',
    'admin@example.com',
    '$2y$10$WnE4KDyDRr1IkeM4R2QnBeFoC9KFRsSyQAKeAUgd8Mv1iR2lBcq2y',
    'admin',
    'Ankara',
    '/assets/img/default-avatar.png',
    'Platform admin',
    'active'
);

-- ===============================
-- SAMPLE EVENT
-- ===============================
INSERT INTO events (
    title, type, description, city, address, latitude, longitude,
    date_time, capacity, created_by, status
) VALUES (
    'Green Park Tree Planting',
    'tree_planting',
    'Join us to plant native trees and learn about soil health.',
    'Ankara',
    'Green Park',
    '39.9334', '32.8597',
    DATE_ADD(NOW(), INTERVAL 7 DAY),
    20,
    1,
    'approved'
);
