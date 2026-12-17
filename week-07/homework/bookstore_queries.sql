-- ============================================================================
-- Student Name: Nguyen Thi Thao Van
-- Student ID:   24070557
-- Assignment:   Homework 07 - Advanced SQL Queries on Online Bookstore
-- Date:         2026-12-07
-- ============================================================================

USE bookstore_db;

-- ============================================================================
-- Query 1: Books with Authors
-- Lists all books along with their ISBN and author names. Books with multiple
-- authors appear on separate rows (one row per book-author pair).
-- ============================================================================
SELECT
    b.title        AS book_title,
    b.isbn         AS isbn,
    a.full_name    AS author_name,
    ba.author_role AS role
FROM books b
INNER JOIN book_authors ba ON b.book_id = ba.book_id
INNER JOIN authors a       ON ba.author_id = a.author_id
ORDER BY b.title ASC, a.full_name ASC;

-- Expected Output (Query 1):
-- +------------------------------------------+----------------+--------------------+--------------------+
-- | book_title                               | isbn           | author_name        | role               |
-- +------------------------------------------+----------------+--------------------+--------------------+
-- | Cho Toi Xin Mot Ve Di Tuoi Tho           | 978-6041189027 | Nguyen Nhat Anh    | Primary Author     |
-- | Clean Code: A Handbook of Agile Software | 978-0132350884 | Robert C. Martin   | Primary Author     |
-- | Designing Data-Intensive Applications    | 978-1449373320 | Martin Kleppmann   | Primary Author     |
-- | Giai Thuat Va Lap Trinh                  | 978-6042241106 | Le Minh Hoang      | Primary Author     |
-- | High Performance MySQL                   | 978-1492056812 | Martin Kleppmann   | Co-Author          |
-- | Introduction to Algorithms (CLRS)        | 978-0262046305 | Le Minh Hoang      | Technical Reviewer |
-- | Introduction to Algorithms (CLRS)        | 978-0262046305 | Thomas H. Cormen   | Primary Author     |
-- | Learning PHP, MySQL & JavaScript         | 978-1491978917 | Robin Nixon        | Primary Author     |
-- | Mat Biec (Dreamy Eyes)                   | 978-6041142510 | Nguyen Nhat Anh    | Primary Author     |
-- +------------------------------------------+----------------+--------------------+--------------------+


-- ============================================================================
-- Query 2: Order Details
-- Retrieves all orders with customer name, order date, book title, quantity,
-- and line total (quantity * unit_price), sorted by order date descending.
-- ============================================================================
SELECT
    o.order_id                    AS order_id,
    c.full_name                   AS customer_name,
    o.order_date                  AS order_date,
    b.title                       AS book_title,
    oi.quantity                   AS quantity,
    (oi.quantity * oi.unit_price) AS line_total
FROM orders o
INNER JOIN customers c    ON o.customer_id = c.customer_id
INNER JOIN order_items oi ON o.order_id = oi.order_id
INNER JOIN books b        ON oi.book_id = b.book_id
ORDER BY o.order_date DESC, o.order_id ASC;

-- Expected Output (Query 2):
-- +----------+-----------------+---------------------+------------------------------------------+----------+------------+
-- | order_id | customer_name   | order_date          | book_title                               | quantity | line_total |
-- +----------+-----------------+---------------------+------------------------------------------+----------+------------+
-- |        6 | Do Duc Anh      | 2026-12-06 18:10:00 | Designing Data-Intensive Applications    |        1 |      54.50 |
-- |        6 | Do Duc Anh      | 2026-12-06 18:10:00 | Cho Toi Xin Mot Ve Di Tuoi Tho           |        2 |      22.00 |
-- |        5 | Pham Thu Trang  | 2026-12-04 11:05:00 | Learning PHP, MySQL & JavaScript         |        1 |      45.99 |
-- |        5 | Pham Thu Trang  | 2026-12-04 11:05:00 | Mat Biec (Dreamy Eyes)                   |        1 |      12.50 |
-- |        2 | Nguyen Van Minh | 2026-12-01 14:30:00 | High Performance MySQL                   |        1 |      49.99 |
-- |        2 | Nguyen Van Minh | 2026-12-01 14:30:00 | Giai Thuat Va Lap Trinh                  |        1 |      15.75 |
-- +----------+-----------------+---------------------+------------------------------------------+----------+------------+


-- ============================================================================
-- Query 3: Books with Publisher and Categories
-- Joins four tables (books, publishers, book_categories, categories) to display
-- each book title, publisher name, and all categories it belongs to.
-- ============================================================================
SELECT
    b.title   AS book_title,
    p.name    AS publisher_name,
    cat.name  AS category_name
FROM books b
INNER JOIN publishers p       ON b.publisher_id = p.publisher_id
INNER JOIN book_categories bc ON b.book_id = bc.book_id
INNER JOIN categories cat     ON bc.category_id = cat.category_id
ORDER BY b.title ASC, cat.name ASC;

-- Expected Output (Query 3):
-- +------------------------------------------+-------------------+--------------------+
-- | book_title                               | publisher_name    | category_name      |
-- +------------------------------------------+-------------------+--------------------+
-- | Cho Toi Xin Mot Ve Di Tuoi Tho           | NXB Tre           | Literature         |
-- | Cho Toi Xin Mot Ve Di Tuoi Tho           | NXB Tre           | Vietnamese Fiction |
-- | Clean Code: A Handbook of Agile Software | Pearson Education | Technology         |
-- | Designing Data-Intensive Applications    | O'Reilly Media    | Algorithms & Data  |
-- | Designing Data-Intensive Applications    | O'Reilly Media    | Technology         |
-- +------------------------------------------+-------------------+--------------------+


-- ============================================================================
-- Query 4: Sales by Book
-- Aggregates total quantity sold and total revenue per book across all order
-- items, ordered from highest to lowest total revenue.
-- ============================================================================
SELECT
    b.book_id                                        AS book_id,
    b.title                                          AS book_title,
    COALESCE(SUM(oi.quantity), 0)                    AS total_quantity_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM books b
LEFT JOIN order_items oi ON b.book_id = oi.book_id
GROUP BY b.book_id, b.title
ORDER BY total_revenue DESC, total_quantity_sold DESC;

-- Expected Output (Query 4):
-- +---------+------------------------------------------+---------------------+---------------+
-- | book_id | book_title                               | total_quantity_sold | total_revenue |
-- +---------+------------------------------------------+---------------------+---------------+
-- |       2 | Designing Data-Intensive Applications    |                   2 |        109.00 |
-- |       1 | Learning PHP, MySQL & JavaScript         |                   2 |         91.98 |
-- |       4 | Introduction to Algorithms (CLRS)        |                   1 |         89.00 |
-- |       3 | Clean Code: A Handbook of Agile Software |                   2 |         84.00 |
-- |       8 | High Performance MySQL                   |                   1 |         49.99 |
-- |       6 | Cho Toi Xin Mot Ve Di Tuoi Tho           |                   3 |         33.00 |
-- |       5 | Mat Biec (Dreamy Eyes)                   |                   2 |         25.00 |
-- |       7 | Giai Thuat Va Lap Trinh                  |                   1 |         15.75 |
-- +---------+------------------------------------------+---------------------+---------------+


-- ============================================================================
-- Query 5: Customer Order Summary
-- Shows each customer's total number of orders placed and total amount spent,
-- using LEFT JOIN so customers with zero orders still appear with 0 totals.
-- ============================================================================
SELECT
    c.customer_id                       AS customer_id,
    c.full_name                         AS customer_name,
    COUNT(o.order_id)                   AS number_of_orders,
    COALESCE(SUM(o.total_amount), 0.00) AS total_amount_spent
FROM customers c
LEFT JOIN orders o ON c.customer_id = o.customer_id
GROUP BY c.customer_id, c.full_name
ORDER BY total_amount_spent DESC, number_of_orders DESC;

-- Expected Output (Query 5):
-- +-------------+-----------------+------------------+--------------------+
-- | customer_id | customer_name   | number_of_orders | total_amount_spent |
-- +-------------+-----------------+------------------+--------------------+
-- |           1 | Nguyen Van Minh |                2 |             166.23 |
-- |           3 | Le Hoang Nam    |                1 |             131.00 |
-- |           5 | Do Duc Anh      |                1 |              76.50 |
-- |           2 | Tran Thi Lan    |                1 |              65.50 |
-- |           4 | Pham Thu Trang  |                1 |              58.49 |
-- +-------------+-----------------+------------------+--------------------+


-- ============================================================================
-- Query 6: Books Above Average Price (Subquery)
-- Uses a scalar subquery in the WHERE clause to find all books priced strictly
-- higher than the average price of all books in the catalog.
-- ============================================================================
SELECT
    title AS book_title,
    price AS book_price
FROM books
WHERE price > (
    SELECT AVG(price)
    FROM books
)
ORDER BY price DESC;

-- Expected Output (Query 6):
-- +------------------------------------------+------------+
-- | book_title                               | book_price |
-- +------------------------------------------+------------+
-- | Introduction to Algorithms (CLRS)        |      89.00 |
-- | Designing Data-Intensive Applications    |      54.50 |
-- | High Performance MySQL                   |      49.99 |
-- | Learning PHP, MySQL & JavaScript         |      45.99 |
-- | Clean Code: A Handbook of Agile Software |      42.00 |
-- +------------------------------------------+------------+


-- ============================================================================
-- Query 7: Best-Selling Author (Subquery Handling Ties without LIMIT)
-- Identifies the author whose books achieved the highest total units sold.
-- Uses a nested subquery with MAX() instead of LIMIT so ties are preserved.
-- ============================================================================
SELECT
    a.author_id      AS author_id,
    a.full_name      AS author_name,
    SUM(oi.quantity) AS total_quantity_sold
FROM authors a
INNER JOIN book_authors ba ON a.author_id = ba.author_id
INNER JOIN order_items oi  ON ba.book_id = oi.book_id
GROUP BY a.author_id, a.full_name
HAVING SUM(oi.quantity) = (
    SELECT MAX(author_sales.qty_sold)
    FROM (
        SELECT SUM(oi2.quantity) AS qty_sold
        FROM book_authors ba2
        INNER JOIN order_items oi2 ON ba2.book_id = oi2.book_id
        GROUP BY ba2.author_id
    ) AS author_sales
);

-- Expected Output (Query 7):
-- +-----------+-----------------+---------------------+
-- | author_id | author_name     | total_quantity_sold |
-- +-----------+-----------------+---------------------+
-- |         3 | Nguyen Nhat Anh |                   5 |
-- +-----------+-----------------+---------------------+


-- ============================================================================
-- Query 8: Prolific Reviewers (HAVING Clause)
-- Finds customers who have written more than 2 reviews with a rating of 3 or
-- higher.
-- ============================================================================
SELECT
    c.customer_id      AS customer_id,
    c.full_name        AS customer_name,
    COUNT(r.review_id) AS high_rated_review_count
FROM customers c
INNER JOIN reviews r ON c.customer_id = r.customer_id
WHERE r.rating >= 3
GROUP BY c.customer_id, c.full_name
HAVING COUNT(r.review_id) > 2
ORDER BY high_rated_review_count DESC;

-- Expected Output (Query 8):
-- +-------------+---------------+-------------------------+
-- | customer_id | customer_name | high_rated_review_count |
-- +-------------+---------------+-------------------------+
-- |           2 | Tran Thi Lan  |                       3 |
-- +-------------+---------------+-------------------------+


-- ============================================================================
-- Query 9: Create and Query Book Sales Summary View
-- Creates a reusable view v_book_sales_summary combining publisher, sales
-- totals, and review statistics for every book, then selects from the view.
-- ============================================================================
DROP VIEW IF EXISTS v_book_sales_summary;

CREATE VIEW v_book_sales_summary AS
SELECT
    b.title                                AS book_title,
    b.isbn                                 AS isbn,
    p.name                                 AS publisher_name,
    COALESCE(sales.total_quantity_sold, 0) AS total_quantity_sold,
    COALESCE(sales.total_revenue, 0.00)    AS total_revenue,
    rev.average_rating                     AS average_rating,
    COALESCE(rev.review_count, 0)          AS number_of_reviews
FROM books b
INNER JOIN publishers p ON b.publisher_id = p.publisher_id
LEFT JOIN (
    SELECT
        book_id,
        SUM(quantity)              AS total_quantity_sold,
        SUM(quantity * unit_price) AS total_revenue
    FROM order_items
    GROUP BY book_id
) AS sales ON b.book_id = sales.book_id
LEFT JOIN (
    SELECT
        book_id,
        ROUND(AVG(rating), 2) AS average_rating,
        COUNT(review_id)      AS review_count
    FROM reviews
    GROUP BY book_id
) AS rev ON b.book_id = rev.book_id;

SELECT
    book_title,
    isbn,
    publisher_name,
    total_quantity_sold,
    total_revenue,
    average_rating,
    number_of_reviews
FROM v_book_sales_summary
ORDER BY total_revenue DESC, book_title ASC;

-- Expected Output (Query 9):
-- +------------------------------------------+----------------+---------------------+---------------------+---------------+----------------+-------------------+
-- | book_title                               | isbn           | publisher_name      | total_quantity_sold | total_revenue | average_rating | number_of_reviews |
-- +------------------------------------------+----------------+---------------------+---------------------+---------------+----------------+-------------------+
-- | Designing Data-Intensive Applications    | 978-1449373320 | O'Reilly Media      |                   2 |        109.00 |           5.00 |                 2 |
-- | Learning PHP, MySQL & JavaScript         | 978-1491978917 | O'Reilly Media      |                   2 |         91.98 |           4.50 |                 2 |
-- | Introduction to Algorithms (CLRS)        | 978-0262046305 | Pearson Education   |                   1 |         89.00 |           4.00 |                 1 |
-- | Clean Code: A Handbook of Agile Software | 978-0132350884 | Pearson Education   |                   2 |         84.00 |           4.50 |                 2 |
-- | High Performance MySQL                   | 978-1492056812 | O'Reilly Media      |                   1 |         49.99 |           NULL |                 0 |
-- | Cho Toi Xin Mot Ve Di Tuoi Tho           | 978-6041189027 | NXB Tre             |                   3 |         33.00 |           5.00 |                 1 |
-- | Mat Biec (Dreamy Eyes)                   | 978-6041142510 | NXB Tre             |                   2 |         25.00 |           5.00 |                 1 |
-- | Giai Thuat Va Lap Trinh                  | 978-6042241106 | Kim Dong Publishing |                   1 |         15.75 |           NULL |                 0 |
-- +------------------------------------------+----------------+---------------------+---------------------+---------------+----------------+-------------------+


-- ============================================================================
-- Query 10: Monthly Revenue Report for the Current Year (Combined Complex Query)
-- Generates all 12 months of the current year using a recursive CTE and LEFT
-- JOINs against orders and order_items so months with zero sales show as 0.
-- ============================================================================
WITH RECURSIVE months (month_num) AS (
    SELECT 1
    UNION ALL
    SELECT month_num + 1
    FROM months
    WHERE month_num < 12
)
SELECT
    m.month_num                                                                        AS month_number,
    MONTHNAME(STR_TO_DATE(CONCAT(YEAR(CURDATE()), '-', m.month_num, '-01'), '%Y-%m-%d')) AS month_name,
    COUNT(DISTINCT o.order_id)                                                         AS number_of_orders,
    COALESCE(SUM(oi.quantity), 0)                                                      AS total_items_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00)                                   AS total_revenue
FROM months m
LEFT JOIN orders o
    ON MONTH(o.order_date) = m.month_num
    AND YEAR(o.order_date) = YEAR(CURDATE())
LEFT JOIN order_items oi
    ON o.order_id = oi.order_id
GROUP BY m.month_num, month_name
ORDER BY m.month_num ASC;

-- Expected Output (Query 10):
-- +--------------+------------+------------------+------------------+---------------+
-- | month_number | month_name | number_of_orders | total_items_sold | total_revenue |
-- +--------------+------------+------------------+------------------+---------------+
-- |            1 | January    |                0 |                0 |          0.00 |
-- |            2 | February   |                0 |                0 |          0.00 |
-- |            3 | March      |                0 |                0 |          0.00 |
-- |            4 | April      |                0 |                0 |          0.00 |
-- |            5 | May        |                0 |                0 |          0.00 |
-- |            6 | June       |                0 |                0 |          0.00 |
-- |            7 | July       |                0 |                0 |          0.00 |
-- |            8 | August     |                0 |                0 |          0.00 |
-- |            9 | September  |                0 |                0 |          0.00 |
-- |           10 | October    |                0 |                0 |          0.00 |
-- |           11 | November   |                3 |                7 |        296.99 |
-- |           12 | December   |                3 |                7 |        200.73 |
-- +--------------+------------+------------------+------------------+---------------+