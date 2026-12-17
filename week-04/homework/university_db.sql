

-- Đảm bảo file có thể chạy lại nhiều lần mà không báo lỗi (Idempotent)
DROP DATABASE IF EXISTS university_db;
CREATE DATABASE university_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE university_db;

-- Xóa các bảng theo thứ tự ngược lại của khóa ngoại (nếu tồn tại)
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS instructors;
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS departments;

-- ============================================================================
-- 1. BẢNG DEPARTMENTS (Khoa chuyên môn) - Không phụ thuộc bảng nào
-- ============================================================================
CREATE TABLE departments (
    department_id   INT AUTO_INCREMENT PRIMARY KEY,
    department_code VARCHAR(10)  NOT NULL UNIQUE COMMENT 'Mã khoa viết tắt (VD: IT, BA)',
    department_name VARCHAR(100) NOT NULL UNIQUE COMMENT 'Tên đầy đủ của khoa',
    office_location VARCHAR(100) DEFAULT 'Building A',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB COMMENT='Lưu trữ thông tin các khoa đào tạo trong trường';

-- ============================================================================
-- 2. BẢNG SEMESTERS (Học kỳ) - Không phụ thuộc bảng nào
-- ============================================================================
CREATE TABLE semesters (
    semester_id   INT AUTO_INCREMENT PRIMARY KEY,
    semester_code VARCHAR(20) NOT NULL UNIQUE COMMENT 'Mã học kỳ (VD: 2024-FALL)',
    semester_name VARCHAR(50) NOT NULL COMMENT 'Tên học kỳ (VD: Fall 2024)',
    start_date    DATE NOT NULL,
    end_date      DATE NOT NULL,
    is_current    TINYINT(1) DEFAULT 0 COMMENT '1 là học kỳ hiện tại, 0 là học kỳ khác',
    CONSTRAINT chk_semester_dates CHECK (end_date > start_date)
) ENGINE=InnoDB COMMENT='Quản lý danh sách các học kỳ';

-- ============================================================================
-- 3. BẢNG INSTRUCTORS (Giảng viên) - Tham chiếu tới departments
-- ============================================================================
CREATE TABLE instructors (
    instructor_id   INT AUTO_INCREMENT PRIMARY KEY,
    instructor_code VARCHAR(20)  NOT NULL UNIQUE,
    full_name       VARCHAR(100) NOT NULL,
    email           VARCHAR(100) NOT NULL UNIQUE,
    phone           VARCHAR(15),
    academic_rank   ENUM('Lecturer', 'Senior Lecturer', 'Associate Professor', 'Professor') DEFAULT 'Lecturer',
    department_id   INT NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_instructor_department 
        FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Lưu thông tin giảng viên thuộc từng khoa';

-- ============================================================================
-- 4. BẢNG STUDENTS (Sinh viên) - Tham chiếu tới departments (chuyên ngành)
-- ============================================================================
CREATE TABLE students (
    student_id    INT AUTO_INCREMENT PRIMARY KEY,
    student_code  VARCHAR(20)  NOT NULL UNIQUE COMMENT 'Mã số sinh viên',
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    gender        ENUM('Male', 'Female', 'Other') NOT NULL,
    date_of_birth DATE NOT NULL,
    gpa           DECIMAL(3,2) DEFAULT 0.00 COMMENT 'Điểm trung bình tích lũy thang 4.00',
    department_id INT NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_student_gpa CHECK (gpa >= 0.00 AND gpa <= 4.00),
    CONSTRAINT fk_student_department 
        FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Lưu thông tin hồ sơ sinh viên';

-- ============================================================================
-- 5. BẢNG COURSES (Học phần/Môn học) - Tham chiếu departments & instructors
-- ============================================================================
CREATE TABLE courses (
    course_id     INT AUTO_INCREMENT PRIMARY KEY,
    course_code   VARCHAR(20)  NOT NULL UNIQUE COMMENT 'Mã môn học (VD: INS3064)',
    course_title  VARCHAR(150) NOT NULL,
    credits       INT NOT NULL DEFAULT 3,
    description   TEXT,
    department_id INT NOT NULL,
    instructor_id INT NULL,
    CONSTRAINT chk_course_credits CHECK (credits BETWEEN 1 AND 6),
    CONSTRAINT fk_course_department 
        FOREIGN KEY (department_id) REFERENCES departments(department_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_course_instructor 
        FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Danh mục các môn học và giảng viên phụ trách';

-- ============================================================================
-- 6. BẢNG ENROLLMENTS (Đăng ký học phần) - Bảng trung gian (M:N)
-- Liên kết students, courses và semesters
-- ============================================================================
CREATE TABLE enrollments (
    enrollment_id   INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT NOT NULL,
    course_id       INT NOT NULL,
    semester_id     INT NOT NULL,
    enrollment_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    numeric_grade   DECIMAL(4,2) NULL COMMENT 'Điểm tổng kết hệ 10 hoặc 4 (NULL nếu chưa có điểm)',
    letter_grade    ENUM('A', 'B', 'C', 'D', 'F', 'W', 'I') NULL COMMENT 'Điểm chữ (W: Rút môn, I: Chưa hoàn thành)',
    status          ENUM('Enrolled', 'Completed', 'Dropped') NOT NULL DEFAULT 'Enrolled',
    CONSTRAINT chk_numeric_grade CHECK (numeric_grade IS NULL OR (numeric_grade >= 0.00 AND numeric_grade <= 10.00)),
    -- Ngăn sinh viên đăng ký trùng 1 môn trong cùng 1 học kỳ
    CONSTRAINT unique_enrollment UNIQUE (student_id, course_id, semester_id),
    CONSTRAINT fk_enrollment_student 
        FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_enrollment_course 
        FOREIGN KEY (course_id) REFERENCES courses(course_id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_enrollment_semester 
        FOREIGN KEY (semester_id) REFERENCES semesters(semester_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB COMMENT='Bảng lưu lịch sử đăng ký môn học và kết quả điểm của sinh viên';

-- ============================================================================
-- CHÈN DỮ LIỆU MẪU (SAMPLE DATA)
-- ============================================================================

-- 1. Chèn 5 khoa (departments)
INSERT INTO departments (department_code, department_name, office_location) VALUES
('MIS', 'Management Information Systems', 'Building C - Room 301'),
('CS',  'Computer Science',               'Building B - Room 205'),
('DS',  'Data Science & AI',              'Building B - Room 402'),
('BA',  'Business Administration',        'Building A - Room 101'),
('FIN', 'Finance and Banking',            'Building A - Room 204');

-- 2. Chèn 5 học kỳ (semesters)
INSERT INTO semesters (semester_code, semester_name, start_date, end_date, is_current) VALUES
('2024-FALL',   'Fall 2024',   '2024-09-02', '2024-12-28', 0),
('2025-SPRING', 'Spring 2025', '2025-01-15', '2025-05-20', 0),
('2025-SUMMER', 'Summer 2025', '2025-06-05', '2025-08-10', 0),
('2025-FALL',   'Fall 2025',   '2025-09-01', '2025-12-27', 0),
('2026-SPRING', 'Spring 2026', '2026-01-12', '2026-05-22', 1);

-- 3. Chèn 5 giảng viên (instructors)
INSERT INTO instructors (instructor_code, full_name, email, phone, academic_rank, department_id) VALUES
('GV001', 'Dr. Nguyen Van An',   'an.nv@university.edu.vn',   '0912345671', 'Associate Professor', 1),
('GV002', 'MSc. Tran Thi Binh',  'binh.tt@university.edu.vn', '0912345672', 'Senior Lecturer',     2),
('GV003', 'Dr. Le Hoang Cuong',  'cuong.lh@university.edu.vn','0912345673', 'Lecturer',            3),
('GV004', 'Prof. Pham Minh Duc', 'duc.pm@university.edu.vn',  '0912345674', 'Professor',           4),
('GV005', 'MSc. Vo Thi Hanh',    'hanh.vt@university.edu.vn', '0912345675', 'Lecturer',            5);

-- 4. Chèn 6 sinh viên (students)
INSERT INTO students (student_code, full_name, email, gender, date_of_birth, gpa, department_id) VALUES
('24070101', 'Nguyen Minh Khang', 'khang.nm@student.edu.vn', 'Male',   '2006-03-15', 3.65, 1),
('24070102', 'Tran Thu Ha',       'ha.tt@student.edu.vn',    'Female', '2006-07-22', 3.82, 1),
('24070103', 'Le Quang Huy',      'huy.lq@student.edu.vn',   'Male',   '2006-11-05', 2.95, 2),
('24070104', 'Pham Ngoc Linh',    'linh.pn@student.edu.vn',  'Female', '2006-01-30', 3.40, 3),
('24070105', 'Hoang Gia Bao',     'bao.hg@student.edu.vn',   'Male',   '2005-09-12', 3.15, 4),
('24070106', 'Do Thuy Tien',      'tien.dt@student.edu.vn',  'Female', '2006-05-18', 3.90, 5);

-- 5. Chèn 6 môn học (courses)
INSERT INTO courses (course_code, course_title, credits, description, department_id, instructor_id) VALUES
('INS3064', 'Web Design and Development',    3, 'Full-stack web development with HTML, CSS, PHP, and MySQL.', 1, 1),
('INS2045', 'Database Management Systems',   3, 'Relational database design, ER modeling, and SQL queries.',   1, 1),
('CSC1012', 'Data Structures & Algorithms',  4, 'Core data structures, sorting, searching, and complexity.',  2, 2),
('DSC3010', 'Introduction to Machine Learning',3, 'Supervised and unsupervised learning algorithms in Python.', 3, 3),
('BUS1001', 'Principles of Management',      3, 'Fundamentals of organizational management and strategy.',    4, 4),
('FIN2020', 'Corporate Finance',             3, 'Financial analysis, capital budgeting, and risk management.',5, 5);

-- 6. Chèn 12 bản ghi đăng ký học phần (enrollments)
INSERT INTO enrollments (student_id, course_id, semester_id, enrollment_date, numeric_grade, letter_grade, status) VALUES
(1, 1, 5, '2026-01-05', NULL, NULL, 'Enrolled'),
(1, 2, 4, '2025-08-25', 8.80, 'A',  'Completed'),
(1, 3, 4, '2025-08-25', 8.10, 'B',  'Completed'),
(2, 1, 5, '2026-01-06', NULL, NULL, 'Enrolled'),
(2, 2, 4, '2025-08-26', 9.30, 'A',  'Completed'),
(2, 4, 5, '2026-01-06', NULL, NULL, 'Enrolled'),
(3, 3, 4, '2025-08-27', 7.20, 'C',  'Completed'),
(3, 1, 5, '2026-01-07', NULL, NULL, 'Enrolled'),
(4, 4, 4, '2025-08-28', 8.50, 'A',  'Completed'),
(4, 2, 5, '2026-01-08', NULL, NULL, 'Enrolled'),
(5, 5, 4, '2025-08-29', 7.80, 'B',  'Completed'),
(6, 6, 5, '2026-01-09', NULL, NULL, 'Enrolled');