-- ============================================================================
-- Student Name: Nguyen Thi Thao Van
-- Student ID:   24070557
-- Assignment:   Homework 06 - Online Bookstore Database Design (3NF)
-- Date:         2026-12-07
-- ============================================================================
-- NORMALIZATION EXPLANATION (3NF):
-- 1NF: All columns contain atomic values; no repeating groups or multi-valued lists.
-- 2NF: No partial dependencies; M:N relationships are separated into junction
--      tables (book_authors, book_categories) with composite primary keys.
-- 3NF: No transitive dependencies; publisher details depend on publisher_id
--      (stored in publishers) and customer details depend on customer_id
--      (stored in customers), eliminating data redundancy.
-- ============================================================================

DROP DATABASE IF EXISTS bookstore_db;
CREATE DATABASE bookstore_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookstore_db;

DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS book_categories;
DROP TABLE IF EXISTS book_authors;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS authors;
DROP TABLE IF EXISTS publishers;

-- 1. PUBLISHERS
CREATE TABLE publishers (
    publisher_id  INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(150) NOT NULL UNIQUE,
    address       VARCHAR(255),
    website       VARCHAR(150),
    contact_email VARCHAR(100),
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. AUTHORS
CREATE TABLE authors (
    author_id   INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(120) NOT NULL,
    biography   TEXT,
    nationality VARCHAR(80),
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. CATEGORIES
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    parent_id   INT NULL,
    CONSTRAINT fk_category_parent
        FOREIGN KEY (parent_id) REFERENCES categories(category_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. BOOKS
CREATE TABLE books (
    book_id          INT AUTO_INCREMENT PRIMARY KEY,
    publisher_id     INT NOT NULL,
    isbn             VARCHAR(20)   NOT NULL UNIQUE,
    title            VARCHAR(200)  NOT NULL,
    price            DECIMAL(10,2) NOT NULL,
    stock_quantity   INT           NOT NULL DEFAULT 0,
    publication_date DATE,
    description      TEXT,
    created_at       DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_book_price CHECK (price > 0),
    CONSTRAINT chk_book_stock CHECK (stock_quantity >= 0),
    CONSTRAINT fk_book_publisher
        FOREIGN KEY (publisher_id) REFERENCES publishers(publisher_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. BOOK_AUTHORS (M:N Junction Table)
CREATE TABLE book_authors (
    book_id     INT NOT NULL,
    author_id   INT NOT NULL,
    author_role VARCHAR(50) DEFAULT 'Primary Author',
    PRIMARY KEY (book_id, author_id),
    CONSTRAINT fk_ba_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_ba_author
        FOREIGN KEY (author_id) REFERENCES authors(author_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. BOOK_CATEGORIES (M:N Junction Table)
CREATE TABLE book_categories (
    book_id     INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (book_id, category_id),
    CONSTRAINT fk_bc_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_bc_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. CUSTOMERS
CREATE TABLE customers (
    customer_id   INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(120) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone         VARCHAR(20),
    address       VARCHAR(255) NOT NULL,
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 8. ORDERS
CREATE TABLE orders (
    order_id         INT AUTO_INCREMENT PRIMARY KEY,
    customer_id      INT NOT NULL,
    order_date       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status           ENUM('Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
    total_amount     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    shipping_address VARCHAR(255) NOT NULL,
    CONSTRAINT chk_order_total CHECK (total_amount >= 0),
    CONSTRAINT fk_order_customer
        FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 9. ORDER_ITEMS
CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT NOT NULL,
    book_id       INT NOT NULL,
    quantity      INT NOT NULL,
    unit_price    DECIMAL(10,2) NOT NULL,
    subtotal      DECIMAL(10,2) NOT NULL,
    CONSTRAINT chk_item_qty   CHECK (quantity > 0),
    CONSTRAINT chk_item_price CHECK (unit_price > 0),
    CONSTRAINT unique_order_book UNIQUE (order_id, book_id),
    CONSTRAINT fk_oi_order
        FOREIGN KEY (order_id) REFERENCES orders(order_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_oi_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 10. REVIEWS
CREATE TABLE reviews (
    review_id   INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    book_id     INT NOT NULL,
    rating      TINYINT NOT NULL,
    comment     TEXT,
    review_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_review_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT unique_customer_book_review UNIQUE (customer_id, book_id),
    CONSTRAINT fk_review_customer
        FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_review_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- SAMPLE DATA
INSERT INTO publishers (name, address, website, contact_email) VALUES
('O''Reilly Media',       '1005 Gravenstein Hwy N, Sebastopol, CA', 'https://www.oreilly.com',    'support@oreilly.com'),
('Pearson Education',     '221 River Street, Hoboken, NJ',          'https://www.pearson.com',    'contact@pearson.com'),
('NXB Tre',               '161B Ly Chinh Thang, District 3, HCMC', 'https://www.nxbtre.com.vn',  'info@nxbtre.com.vn'),
('Kim Dong Publishing',   '55 Quang Trung, Hai Ba Trung, Hanoi',    'https://nxbkimdong.com.vn',  'cskh@nxbkimdong.com.vn');

INSERT INTO authors (full_name, biography, nationality) VALUES
('Robin Nixon',           'Web developer and technical author specializing in PHP, MySQL, and JavaScript.', 'British'),
('Martin Kleppmann',      'Distributed systems researcher and author of Designing Data-Intensive Applications.', 'German'),
('Nguyen Nhat Anh',       'Renowned Vietnamese author known for youth and coming-of-age literature.', 'Vietnamese'),
('Robert C. Martin',      'Software engineer and co-author of the Agile Manifesto.', 'American'),
('Thomas H. Cormen',      'Professor of Computer Science and co-author of Introduction to Algorithms.', 'American'),
('Le Minh Hoang',         'Vietnamese computer science lecturer and algorithms textbook author.', 'Vietnamese');

INSERT INTO categories (name, description, parent_id) VALUES
('Technology',            'Books covering computing, software engineering, and IT.', NULL),
('Web Development',       'Frontend, backend, PHP, MySQL, and full-stack web design.', 1),
('Algorithms & Data',     'Data structures, algorithms, and database internals.', 1),
('Literature',            'Fiction, novels, and contemporary literary works.', NULL),
('Vietnamese Fiction',    'Classic and modern novels by Vietnamese authors.', 4);

INSERT INTO books (publisher_id, isbn, title, price, stock_quantity, publication_date, description) VALUES
(1, '978-1491978917', 'Learning PHP, MySQL & JavaScript',          45.99, 25, '2021-07-13', 'A step-by-step guide to creating dynamic websites.'),
(1, '978-1449373320', 'Designing Data-Intensive Applications',     54.50, 18, '2017-04-02', 'The big ideas behind reliable, scalable, and maintainable systems.'),
(2, '978-0132350884', 'Clean Code: A Handbook of Agile Software',  42.00, 30, '2008-08-01', 'Best practices for writing readable and maintainable code.'),
(2, '978-0262046305', 'Introduction to Algorithms (CLRS)',         89.00, 12, '2022-04-05', 'Comprehensive textbook on computer algorithms.'),
(3, '978-6041142510', 'Mat Biec (Dreamy Eyes)',                    12.50, 50, '2019-12-01', 'A poignant Vietnamese romance novel by Nguyen Nhat Anh.'),
(3, '978-6041189027', 'Cho Toi Xin Mot Ve Di Tuoi Tho',            11.00, 40, '2018-06-15', 'Nostalgic childhood stories beloved across generations.'),
(4, '978-6042241106', 'Giai Thuat Va Lap Trinh',                   15.75, 35, '2020-09-10', 'Foundational Vietnamese guide to algorithms and competitive programming.'),
(1, '978-1492056812', 'High Performance MySQL',                    49.99, 15, '2021-11-23', 'Optimization, backups, and replication for MySQL databases.');

INSERT INTO book_authors (book_id, author_id, author_role) VALUES
(1, 1, 'Primary Author'),
(2, 2, 'Primary Author'),
(3, 4, 'Primary Author'),
(4, 5, 'Primary Author'),
(4, 6, 'Technical Reviewer'),
(5, 3, 'Primary Author'),
(6, 3, 'Primary Author'),
(7, 6, 'Primary Author'),
(8, 2, 'Co-Author');

INSERT INTO book_categories (book_id, category_id) VALUES
(1, 1), (1, 2),
(2, 1), (2, 3),
(3, 1),
(4, 1), (4, 3),
(5, 4), (5, 5),
(6, 4), (6, 5),
(7, 1), (7, 3),
(8, 1), (8, 2), (8, 3);

INSERT INTO customers (full_name, email, password_hash, phone, address) VALUES
('Nguyen Van Minh',  'minh.nv@gmail.com',    '$2y$10$abcdefghijklmnopqrstuv123456', '0901234561', '144 Xuan Thuy, Cau Giay, Hanoi'),
('Tran Thi Lan',     'lan.tt@gmail.com',     '$2y$10$bcdefghijklmnopqrstuvw234567', '0901234562', '25 Le Loi, District 1, HCMC'),
('Le Hoang Nam',     'nam.lh@yahoo.com',     '$2y$10$cdefghijklmnopqrstuvwx345678', '0901234563', '88 Nguyen Van Linh, Hai Chau, Da Nang'),
('Pham Thu Trang',   'trang.pt@outlook.com', '$2y$10$defghijklmnopqrstuvwxy456789', '0901234564', '12 Tran Phu, Ha Dong, Hanoi'),
('Do Duc Anh',       'anh.dd@gmail.com',     '$2y$10$efghijklmnopqrstuvwxyz567890', '0901234565', '50 Vo Van Tan, District 3, HCMC');

INSERT INTO orders (customer_id, order_date, status, total_amount, shipping_address) VALUES
(1, '2026-11-10 10:15:00', 'Delivered',  100.49, '144 Xuan Thuy, Cau Giay, Hanoi'),
(1, '2026-12-01 14:30:00', 'Shipped',     65.74, '144 Xuan Thuy, Cau Giay, Hanoi'),
(2, '2026-11-15 09:20:00', 'Delivered',   65.50, '25 Le Loi, District 1, HCMC'),
(3, '2026-11-22 16:45:00', 'Delivered',  131.00, '88 Nguyen Van Linh, Hai Chau, Da Nang'),
(4, '2026-12-04 11:05:00', 'Processing',  58.49, '12 Tran Phu, Ha Dong, Hanoi'),
(5, '2026-12-06 18:10:00', 'Pending',     76.50, '50 Vo Van Tan, District 3, HCMC');

INSERT INTO order_items (order_id, book_id, quantity, unit_price, subtotal) VALUES
(1, 1, 1, 45.99, 45.99),
(1, 2, 1, 54.50, 54.50),
(2, 8, 1, 49.99, 49.99),
(2, 7, 1, 15.75, 15.75),
(3, 3, 1, 42.00, 42.00),
(3, 5, 1, 12.50, 12.50),
(3, 6, 1, 11.00, 11.00),
(4, 4, 1, 89.00, 89.00),
(4, 3, 1, 42.00, 42.00),
(5, 1, 1, 45.99, 45.99),
(5, 5, 1, 12.50, 12.50),
(6, 2, 1, 54.50, 54.50),
(6, 6, 2, 11.00, 22.00);

INSERT INTO reviews (customer_id, book_id, rating, comment, review_date) VALUES
(1, 1, 5, 'Very clear explanations for PHP and MySQL beginners.', '2026-11-14 08:30:00'),
(1, 2, 5, 'A must-read masterpiece on distributed database architecture.', '2026-11-16 19:20:00'),
(2, 3, 4, 'Great coding principles, though examples are mostly in Java.', '2026-11-19 12:00:00'),
(2, 5, 5, 'Emotional and beautifully written story.', '2026-11-20 21:15:00'),
(2, 6, 5, 'Brings back wonderful childhood memories.', '2026-11-21 10:05:00'),
(3, 4, 4, 'Very rigorous math, best used as a reference textbook.', '2026-11-28 15:40:00'),
(3, 3, 5, 'Improved my code readability immediately.', '2026-11-29 09:50:00'),
(4, 1, 4, 'Practical examples that directly helped with my web course.', '2026-12-05 14:10:00'),
(4, 5, 5, 'One of Nguyen Nhat Anh''s finest works.', '2026-12-05 16:00:00'),
(5, 2, 5, 'Dense but rewarding chapters on replication and partitioning.', '2026-12-06 20:00:00');