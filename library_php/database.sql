-- ============================================
-- Library Management System - Database Setup
-- Run this in MySQL/phpMyAdmin to set up the DB
-- ============================================

CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- Users table (students + admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Books table
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    available_quantity INT NOT NULL DEFAULT 1,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Borrow records table
CREATE TABLE IF NOT EXISTS borrow_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status ENUM('borrowed', 'returned') DEFAULT 'borrowed',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id)  REFERENCES books(id)  ON DELETE CASCADE
);

-- ============================================
-- Default Admin Account
-- Email: admin@library.com | Password: admin123
-- (password is bcrypt-hashed below)
-- ============================================
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@library.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Note: the hash above = "password" in Laravel default.
-- Run setup.php in your browser to reset it to admin123 properly.

-- Sample books
INSERT INTO books (title, author, category, quantity, available_quantity, description) VALUES
('The Great Gatsby',          'F. Scott Fitzgerald', 'Fiction',          3, 3, 'A story of the American Dream set in the Roaring Twenties.'),
('To Kill a Mockingbird',     'Harper Lee',          'Fiction',          2, 2, 'A story of racial injustice and moral growth in the American South.'),
('1984',                      'George Orwell',       'Dystopia',         4, 4, 'A chilling vision of a totalitarian society where Big Brother is always watching.'),
('A Brief History of Time',   'Stephen Hawking',     'Science',          2, 2, 'An exploration of cosmology, black holes, and the nature of time.'),
('Introduction to Algorithms','Thomas H. Cormen',    'Computer Science', 3, 3, 'A comprehensive textbook on algorithms and data structures.'),
('Pride and Prejudice',       'Jane Austen',         'Romance',          2, 2, 'A classic romantic novel about manners, upbringing, and marriage.'),
('The Alchemist',             'Paulo Coelho',        'Adventure',        5, 5, 'A philosophical novel about following your dreams.'),
('Clean Code',                'Robert C. Martin',    'Computer Science', 3, 3, 'A handbook of agile software craftsmanship.'),
('Sapiens',                   'Yuval Noah Harari',   'History',          2, 2, 'A brief history of humankind from the Stone Age to the present.'),
('The Hobbit',                'J.R.R. Tolkien',      'Fantasy',          4, 4, 'A fantasy novel about a hobbit who goes on an unexpected adventure.');
