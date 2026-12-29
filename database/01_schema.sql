SET NAMES utf8mb4;

CREATE TABLE activity_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    session_date DATE NOT NULL,
    start_time TIME NOT NULL,
    duration INT NOT NULL,
    capacity INT NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    level ENUM('beginner', 'intermediate', 'advanced') NOT NULL,
    minimum_age INT NOT NULL DEFAULT 0,
    equipment VARCHAR(255) NOT NULL,
    visual VARCHAR(20) NOT NULL DEFAULT '✨',
    type_id INT NOT NULL,
    FOREIGN KEY (type_id) REFERENCES activity_types(id)
);

CREATE TABLE session_tag (
    session_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (session_id, tag_id),
    FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('visitor', 'admin') NOT NULL DEFAULT 'visitor',
    is_active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('confirmed', 'cancelled', 'cancelled_weather', 'completed') NOT NULL DEFAULT 'confirmed',
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE reservation_session (
    reservation_id INT NOT NULL,
    session_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (reservation_id, session_id),
    FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES sessions(id)
);
