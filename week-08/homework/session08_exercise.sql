-- ============================================================================
-- EXERCISE B: SQL REVIEW ON shop_db
-- ============================================================================
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE customers (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(150) NOT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB;

CREATE TABLE orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date  DATE NOT NULL,
    status      ENUM('pending', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending',
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Sample Data for shop_db
INSERT INTO customers (id, full_name, email) VALUES
(1, 'Nguyen Van A', 'nguyenvana@example.com'),
(2, 'Tran Thi B',   'tranthib@example.com'),
(3, 'Le Van C',     'levanc@example.com'),
(4, 'Giang Vo',     'giangvo@example.com');

INSERT INTO products (id, name, price) VALUES
(1, 'Wireless Mouse',      25.00),
(2, 'Mechanical Keyboard', 85.00),
(3, 'USB-C Hub',           45.00),
(4, 'Laptop Stand',        35.00),
(5, 'Webcam HD',           60.00);

INSERT INTO orders (id, customer_id, order_date, status) VALUES
(1, 1, '2026-10-15', 'delivered'),
(2, 1, '2026-11-05', 'shipped'),
(3, 2, '2026-11-20', 'delivered'),
(4, 3, '2026-12-02', 'pending');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1, 1, 2, 25.00),
(1, 2, 1, 85.00),
(2, 3, 2, 45.00),
(3, 2, 1, 85.00),
(3, 4, 3, 35.00),
(4, 5, 1, 60.00);

-- Query 1: Customers with at least one order (excludes Giang Vo who has 0 orders)
SELECT
    c.full_name     AS full_name,
    c.email         AS email,
    COUNT(o.id)     AS order_count
FROM customers c
INNER JOIN orders o ON c.id = o.customer_id
GROUP BY c.id, c.full_name, c.email
ORDER BY order_count DESC, c.full_name ASC;

-- Query 2: Monthly revenue (delivered and shipped orders only)
SELECT
    DATE_FORMAT(o.order_date, '%Y-%m') AS month,
    SUM(oi.quantity * oi.unit_price)   AS revenue
FROM orders o
INNER JOIN order_items oi ON o.id = oi.order_id
WHERE o.status IN ('delivered', 'shipped')
GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
ORDER BY month ASC;

-- Query 3: Top 5 best-selling products by total quantity sold
SELECT
    p.name            AS product_name,
    SUM(oi.quantity)  AS total_units_sold
FROM order_items oi
INNER JOIN products p ON oi.product_id = p.id
GROUP BY p.id, p.name
ORDER BY total_units_sold DESC
LIMIT 5;


-- ============================================================================
-- EXERCISE C: DATABASE DESIGN REVIEW - ONLINE COURSE MANAGEMENT
-- ============================================================================
DROP DATABASE IF EXISTS course_management_db;
CREATE DATABASE course_management_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE course_management_db;

-- 1. Users table (students & instructors)
CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(120) NOT NULL UNIQUE,
    role       ENUM('student', 'instructor') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Courses table
CREATE TABLE courses (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    instructor_id INT NOT NULL,
    title         VARCHAR(150) NOT NULL,
    description   TEXT,
    price         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_course_instructor
        FOREIGN KEY (instructor_id) REFERENCES users(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3. Enrollments table
CREATE TABLE enrollments (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT NOT NULL,
    course_id       INT NOT NULL,
    enrollment_date DATE NOT NULL,
    status          ENUM('active', 'completed', 'dropped') NOT NULL DEFAULT 'active',
    CONSTRAINT unique_student_course UNIQUE (student_id, course_id),
    CONSTRAINT fk_enroll_student
        FOREIGN KEY (student_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_enroll_course
        FOREIGN KEY (course_id) REFERENCES courses(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Lessons table
CREATE TABLE lessons (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    course_id      INT NOT NULL,
    title          VARCHAR(150) NOT NULL,
    content        TEXT,
    position_order INT NOT NULL,
    CONSTRAINT fk_lesson_course
        FOREIGN KEY (course_id) REFERENCES courses(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Reviews table (1 review per student per course)
CREATE TABLE reviews (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id  INT NOT NULL,
    rating     TINYINT NOT NULL,
    comment    TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT unique_review_student_course UNIQUE (student_id, course_id),
    CONSTRAINT fk_review_student
        FOREIGN KEY (student_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_review_course
        FOREIGN KEY (course_id) REFERENCES courses(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Sample Data: 2 instructors, 3 students, 2 courses, 4 enrollments, 4 lessons, 3 reviews
INSERT INTO users (full_name, email, role) VALUES
('Dr. Nguyen Van An',  'an.nv@vnu.edu.vn',   'instructor'),
('MSc. Tran Thi Binh', 'binh.tt@vnu.edu.vn', 'instructor'),
('Le Minh Khang',      'khang@student.vn',   'student'),
('Pham Thu Ha',        'ha@student.vn',      'student'),
('Hoang Gia Bao',      'bao@student.vn',     'student');

INSERT INTO courses (instructor_id, title, description, price) VALUES
(1, 'Full-Stack PHP & MySQL', 'Build dynamic web applications from scratch.', 49.99),
(2, 'Database Design & 3NF',  'Master ER modeling, normalization, and SQL.',  39.99);

INSERT INTO enrollments (student_id, course_id, enrollment_date, status) VALUES
(3, 1, '2026-09-01', 'completed'),
(4, 1, '2026-09-02', 'active'),
(5, 1, '2026-09-03', 'active'),
(3, 2, '2026-09-05', 'active');

INSERT INTO lessons (course_id, title, content, position_order) VALUES
(1, 'PHP Basics & Variables',   'Introduction to PHP syntax.', 1),
(1, 'Handling Forms with POST', 'Validating user input.',      2),
(1, 'Connecting MySQL via PDO', 'Executing prepared queries.', 3),
(2, '1NF, 2NF, and 3NF Rules',  'Eliminating redundancy.',     1);

INSERT INTO reviews (student_id, course_id, rating, comment) VALUES
(3, 1, 5, 'Very practical and easy to follow!'),
(4, 1, 4, 'Great examples for beginners.'),
(3, 2, 5, 'Cleared up all my confusion about 3NF.');

-- Verification Query 1: List all students enrolled in Course 1 ('Full-Stack PHP & MySQL')
SELECT
    u.full_name       AS student_name,
    u.email           AS student_email,
    e.enrollment_date AS enrollment_date,
    e.status          AS status
FROM enrollments e
INNER JOIN users u ON e.student_id = u.id
WHERE e.course_id = 1;

-- Verification Query 2: Show average rating for each course
SELECT
    c.title                    AS course_title,
    ROUND(AVG(r.rating), 2)    AS average_rating,
    COUNT(r.id)                AS total_reviews
FROM courses c
LEFT JOIN reviews r ON c.id = r.course_id
GROUP BY c.id, c.title;

-- Verification Query 3: List courses with their lesson count
SELECT
    c.title         AS course_title,
    COUNT(l.id)     AS lesson_count
FROM courses c
LEFT JOIN lessons l ON c.id = l.course_id
GROUP BY c.id, c.title;