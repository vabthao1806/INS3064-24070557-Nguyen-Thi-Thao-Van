-- ============================================================================
-- Student Name: [Điền Họ Tên Của Bạn]
-- Student ID:   24070557
-- Assignment:   Homework 05 - SQL Queries on University Database
-- Date:         2026-12-07
-- ============================================================================

USE university_db;

/*
 * Query 1: Basic SELECT - List All Students
 * Description: Retrieves all columns and records from the students table to inspect
 *              complete student profiles including student codes, GPAs, and majors.
 * Expected Output: All 6 student records with 9 columns each.
 */
SELECT *
FROM students;
/*
 * +------------+--------------+-------------------+-------------------------+--------+---------------+------+---------------+---------------------+
 * | student_id | student_code | full_name         | email                   | gender | date_of_birth | gpa  | department_id | created_at          |
 * +------------+--------------+-------------------+-------------------------+--------+---------------+------+---------------+---------------------+
 * |          1 | 24070101     | Nguyen Minh Khang | khang.nm@student.edu.vn | Male   | 2006-03-15    | 3.65 |             1 | 2026-12-07 09:59:00 |
 * |          2 | 24070102     | Tran Thu Ha       | ha.tt@student.edu.vn    | Female | 2006-07-22    | 3.82 |             1 | 2026-12-07 09:59:00 |
 * |          3 | 24070103     | Le Quang Huy      | huy.lq@student.edu.vn   | Male   | 2006-11-05    | 2.95 |             2 | 2026-12-07 09:59:00 |
 * |          4 | 24070104     | Pham Ngoc Linh    | linh.pn@student.edu.vn  | Female | 2006-01-30    | 3.40 |             3 | 2026-12-07 09:59:00 |
 * |          5 | 24070105     | Hoang Gia Bao     | bao.hg@student.edu.vn   | Male   | 2005-09-12    | 3.15 |             4 | 2026-12-07 09:59:00 |
 * |          6 | 24070106     | Do Thuy Tien      | tien.dt@student.edu.vn  | Female | 2006-05-18    | 3.90 |             5 | 2026-12-07 09:59:00 |
 * +------------+--------------+-------------------+-------------------------+--------+---------------+------+---------------+---------------------+
 * (6 rows)
 */


/*
 * Query 2: WHERE with Comparison - High-Achieving Students
 * Description: Filters students whose cumulative GPA is strictly greater than 3.50
 *              to identify candidates eligible for academic honors.
 * Expected Output: 3 students (Nguyen Minh Khang, Tran Thu Ha, Do Thuy Tien).
 */
SELECT
    student_code,
    full_name AS student_name,
    gpa
FROM students
WHERE gpa > 3.50;
/*
 * +--------------+-------------------+------+
 * | student_code | student_name      | gpa  |
 * +--------------+-------------------+------+
 * | 24070101     | Nguyen Minh Khang | 3.65 |
 * | 24070102     | Tran Thu Ha       | 3.82 |
 * | 24070106     | Do Thuy Tien      | 3.90 |
 * +--------------+-------------------+------+
 * (3 rows)
 */


/*
 * Query 3: WHERE with AND/OR - Specific Department Courses
 * Description: Retrieves courses belonging to Department 1 (MIS) or Department 2 (CS)
 *              that carry at least 3 credits.
 * Expected Output: 3 courses (INS3064, INS2045, CSC1012).
 */
SELECT
    course_code,
    course_title,
    credits,
    department_id
FROM courses
WHERE (department_id = 1 OR department_id = 2)
  AND credits >= 3;
/*
 * +-------------+------------------------------+---------+---------------+
 * | course_code | course_title                 | credits | department_id |
 * +-------------+------------------------------+---------+---------------+
 * | INS3064     | Web Design and Development   |       3 |             1 |
 * | INS2045     | Database Management Systems  |       3 |             1 |
 * | CSC1012     | Data Structures & Algorithms |       4 |             2 |
 * +-------------+------------------------------+---------+---------------+
 * (3 rows)
 */


/*
 * Query 4: ORDER BY - Students Ranked by GPA Descending
 * Description: Lists all students sorted by their GPA from highest to lowest,
 *              using full_name ascending as a tie-breaker.
 * Expected Output: All 6 students ordered from Do Thuy Tien (3.90) down to Le Quang Huy (2.95).
 */
SELECT
    student_code,
    full_name,
    gender,
    gpa
FROM students
ORDER BY gpa DESC, full_name ASC;
/*
 * +--------------+-------------------+--------+------+
 * | student_code | full_name         | gender | gpa  |
 * +--------------+-------------------+--------+------+
 * | 24070106     | Do Thuy Tien      | Female | 3.90 |
 * | 24070102     | Tran Thu Ha       | Female | 3.82 |
 * | 24070101     | Nguyen Minh Khang | Male   | 3.65 |
 * | 24070104     | Pham Ngoc Linh    | Female | 3.40 |
 * | 24070105     | Hoang Gia Bao     | Male   | 3.15 |
 * | 24070103     | Le Quang Huy      | Male   | 2.95 |
 * +--------------+-------------------+--------+------+
 * (6 rows)
 */


/*
 * Query 5: LIMIT - Top 3 Highest-Graded Completed Enrollments
 * Description: Retrieves the top 3 completed course enrollments ranked by
 *              numeric_grade descending.
 * Expected Output: 3 enrollment records with grades 9.30, 8.80, and 8.50.
 */
SELECT
    enrollment_id,
    student_id,
    course_id,
    numeric_grade,
    letter_grade
FROM enrollments
WHERE numeric_grade IS NOT NULL
ORDER BY numeric_grade DESC
LIMIT 3;
/*
 * +---------------+------------+-----------+---------------+--------------+
 * | enrollment_id | student_id | course_id | numeric_grade | letter_grade |
 * +---------------+------------+-----------+---------------+--------------+
 * |             5 |          2 |         2 |          9.30 | A            |
 * |             2 |          1 |         2 |          8.80 | A            |
 * |             9 |          4 |         4 |          8.50 | A            |
 * +---------------+------------+-----------+---------------+--------------+
 * (3 rows)
 */


/*
 * Query 6: LIKE - Pattern Search on Course Titles
 * Description: Searches for courses whose title contains the keyword "Management"
 *              using wildcard pattern matching.
 * Expected Output: 2 courses (Database Management Systems, Principles of Management).
 */
SELECT
    course_code,
    course_title,
    credits
FROM courses
WHERE course_title LIKE '%Management%';
/*
 * +-------------+-----------------------------+---------+
 * | course_code | course_title                | credits |
 * +-------------+-----------------------------+---------+
 * | INS2045     | Database Management Systems |       3 |
 * | BUS1001     | Principles of Management    |       3 |
 * +-------------+-----------------------------+---------+
 * (2 rows)
 */


/*
 * Query 7: Aggregate (COUNT / SUM / AVG) - Course Statistics by Department
 * Description: Counts the total number of courses and sums their total credits
 *              for each department using GROUP BY.
 * Expected Output: 5 rows showing course count and credit sum per department_id.
 */
SELECT
    department_id,
    COUNT(course_id) AS total_courses,
    SUM(credits)     AS total_credits
FROM courses
GROUP BY department_id;
/*
 * +---------------+---------------+---------------+
 * | department_id | total_courses | total_credits |
 * +---------------+---------------+---------------+
 * |             1 |             2 |             6 |
 * |             2 |             1 |             4 |
 * |             3 |             1 |             3 |
 * |             4 |             1 |             3 |
 * |             5 |             1 |             3 |
 * +---------------+---------------+---------------+
 * (5 rows)
 */


/*
 * Query 8: Aggregate with GROUP BY + HAVING - Active Students with > 1 Course
 * Description: Groups enrollments by student_id and filters using HAVING to find
 *              students who have enrolled in more than 1 course.
 * Expected Output: 4 students (student_id 1 and 2 with 3 courses; 3 and 4 with 2 courses).
 */
SELECT
    student_id,
    COUNT(enrollment_id)            AS courses_enrolled,
    ROUND(AVG(numeric_grade), 2)    AS average_grade
FROM enrollments
GROUP BY student_id
HAVING COUNT(enrollment_id) > 1
ORDER BY courses_enrolled DESC, student_id ASC;
/*
 * +------------+------------------+---------------+
 * | student_id | courses_enrolled | average_grade |
 * +------------+------------------+---------------+
 * |          1 |                3 |          8.45 |
 * |          2 |                3 |          9.30 |
 * |          3 |                2 |          7.20 |
 * |          4 |                2 |          8.50 |
 * +------------+------------------+---------------+
 * (4 rows)
 */


/*
 * Query 9: JOIN (Two Tables) - Courses with Instructor Names
 * Description: Joins the courses and instructors tables to display each course
 *              alongside its assigned instructor's full name and academic rank.
 * Expected Output: All 6 courses paired with their respective instructors.
 */
SELECT
    c.course_code,
    c.course_title,
    c.credits,
    i.full_name     AS instructor_name,
    i.academic_rank
FROM courses c
INNER JOIN instructors i ON c.instructor_id = i.instructor_id
ORDER BY c.course_code ASC;
/*
 * +-------------+----------------------------------+---------+--------------------+---------------------+
 * | course_code | course_title                     | credits | instructor_name    | academic_rank       |
 * +-------------+----------------------------------+---------+--------------------+---------------------+
 * | BUS1001     | Principles of Management         |       3 | Prof. Pham Minh Duc| Professor           |
 * | CSC1012     | Data Structures & Algorithms     |       4 | MSc. Tran Thi Binh | Senior Lecturer     |
 * | DSC3010     | Introduction to Machine Learning |       3 | Dr. Le Hoang Cuong | Lecturer            |
 * | FIN2020     | Corporate Finance                |       3 | MSc. Vo Thi Hanh   | Lecturer            |
 * | INS2045     | Database Management Systems      |       3 | Dr. Nguyen Van An  | Associate Professor |
 * | INS3064     | Web Design and Development       |       3 | Dr. Nguyen Van An  | Associate Professor |
 * +-------------+----------------------------------+---------+--------------------+---------------------+
 * (6 rows)
 */


/*
 * Query 10: JOIN (Four Tables) - Complete Student Enrollment Transcript
 * Description: Joins enrollments, students, courses, and semesters to produce a
 *              human-readable enrollment report with student names, course titles,
 *              semester names, statuses, and grades.
 * Expected Output: All 12 enrollment records with full contextual details.
 */
SELECT
    e.enrollment_id,
    s.student_code,
    s.full_name     AS student_name,
    c.course_code,
    c.course_title,
    sem.semester_name,
    e.status,
    e.numeric_grade,
    e.letter_grade
FROM enrollments e
INNER JOIN students s   ON e.student_id  = s.student_id
INNER JOIN courses c    ON e.course_id   = c.course_id
INNER JOIN semesters sem ON e.semester_id = sem.semester_id
ORDER BY e.enrollment_id ASC;
/*
 * +---------------+--------------+-------------------+-------------+----------------------------------+---------------+-----------+---------------+--------------+
 * | enrollment_id | student_code | student_name      | course_code | course_title                     | semester_name | status    | numeric_grade | letter_grade |
 * +---------------+--------------+-------------------+-------------+----------------------------------+---------------+-----------+---------------+--------------+
 * |             1 | 24070101     | Nguyen Minh Khang | INS3064     | Web Design and Development       | Spring 2026   | Enrolled  |          NULL | NULL         |
 * |             2 | 24070101     | Nguyen Minh Khang | INS2045     | Database Management Systems      | Fall 2025     | Completed |          8.80 | A            |
 * |             3 | 24070101     | Nguyen Minh Khang | CSC1012     | Data Structures & Algorithms     | Fall 2025     | Completed |          8.10 | B            |
 * |             4 | 24070102     | Tran Thu Ha       | INS3064     | Web Design and Development       | Spring 2026   | Enrolled  |          NULL | NULL         |
 * |             5 | 24070102     | Tran Thu Ha       | INS2045     | Database Management Systems      | Fall 2025     | Completed |          9.30 | A            |
 * |             6 | 24070102     | Tran Thu Ha       | DSC3010     | Introduction to Machine Learning | Spring 2026   | Enrolled  |          NULL | NULL         |
 * |             7 | 24070103     | Le Quang Huy      | CSC1012     | Data Structures & Algorithms     | Fall 2025     | Completed |          7.20 | C            |
 * |             8 | 24070103     | Le Quang Huy      | INS3064     | Web Design and Development       | Spring 2026   | Enrolled  |          NULL | NULL         |
 * |             9 | 24070104     | Pham Ngoc Linh    | DSC3010     | Introduction to Machine Learning | Fall 2025     | Completed |          8.50 | A            |
 * |            10 | 24070104     | Pham Ngoc Linh    | INS2045     | Database Management Systems      | Spring 2026   | Enrolled  |          NULL | NULL         |
 * |            11 | 24070105     | Hoang Gia Bao     | BUS1001     | Principles of Management         | Fall 2025     | Completed |          7.80 | B            |
 * |            12 | 24070106     | Do Thuy Tien      | FIN2020     | Corporate Finance                | Spring 2026   | Enrolled  |          NULL | NULL         |
 * +---------------+--------------+-------------------+-------------+----------------------------------+---------------+-----------+---------------+--------------+
 * (12 rows)
 */