-- Database: event_ticketing
DROP DATABASE IF EXISTS event_ticketing;
CREATE DATABASE event_ticketing;
USE event_ticketing;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) DEFAULT 'General',
    description TEXT,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    total_seats INT NOT NULL,
    available_seats INT NOT NULL,
    image_url VARCHAR(255) DEFAULT 'assets/images/default-event.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    tickets INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'confirmed',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- Payments (Simulated)
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    payment_status ENUM('success', 'failed') DEFAULT 'success',
    transaction_id VARCHAR(100),
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- Sample Data
INSERT INTO users (name, email, password, role) VALUES 
('Admin Spark', 'admin@event.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), -- password: password
('John Doe', 'john@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

INSERT INTO events (title, category, description, event_date, event_time, location, price, total_seats, available_seats) VALUES 
('Sur Sandhya 2026', 'Singing', 'Mega Singing Competition for all ages.', '2026-05-15', '10:00:00', 'Mumbai Open Theater', 499.00, 200, 200),
('Natyanjali Dance Fest', 'Dance', 'Inter-state Indian classical dance battle.', '2026-06-20', '18:00:00', 'Delhi Cultural Center', 299.00, 500, 500),
('Art & Soul Exhibition', 'Art', 'Modern Indian Masterpieces Exhibition.', '2026-07-10', '11:00:00', 'Kolkata Art Gallery', 150.00, 100, 100),
('Voice of India Auditions', 'Singing', 'Pre-auditions for the national level singing show.', '2026-08-05', '09:00:00', 'Bangalore Palace Ground', 750.00, 300, 300),
('Bhangra Beats 2026', 'Dance', 'High energy Punjabi dance competition.', '2026-09-12', '19:00:00', 'Chandigarh Stadium', 350.00, 1000, 1000);
