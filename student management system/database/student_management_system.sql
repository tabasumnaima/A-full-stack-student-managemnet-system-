-- ============================================================
--  STUDENT MANAGEMENT SYSTEM - MySQL DATABASE
--  Database Name : student_management_system
--  Requirements  : MySQL 5.7+ (or MariaDB 10.2+)
-- ============================================================

-- Create the database (if it does not exist yet)
CREATE DATABASE IF NOT EXISTS student_management_system
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_management_system;

-- ------------------------------------------------------------
--  TABLE: users
--  Stores the authentication details of every user.
--  role : 'admin' (full permissions) or 'user' (read-only)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    full_name   VARCHAR(100)     NOT NULL,
    username    VARCHAR(50)      NOT NULL,
    email       VARCHAR(100)     NOT NULL,
    password    VARCHAR(255)     NOT NULL,
    role        ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  TABLE: students
--  Stores all student records.
--  roll_number is unique so that duplicate roll numbers are
--  rejected by the database as well as by the application.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS students (
    id                INT UNSIGNED   NOT NULL AUTO_INCREMENT,
    student_name      VARCHAR(100)   NOT NULL,
    roll_number       VARCHAR(20)    NOT NULL,
    email             VARCHAR(100)   NOT NULL,
    phone             VARCHAR(20)    NOT NULL,
    gender            ENUM('Male','Female','Other') NOT NULL DEFAULT 'Male',
    date_of_birth     DATE           NOT NULL,
    department        VARCHAR(100)   NOT NULL,
    semester          TINYINT UNSIGNED NOT NULL,
    address           TEXT           NULL,
    registration_date TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_students_roll_number (roll_number),
    KEY idx_students_name (student_name),
    KEY idx_students_department (department)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  SAMPLE DATA
--  Passwords below are bcrypt hashes created with PHP's
--  password_hash() / bcryptjs ($2y$ prefix = PHP compatible).
--
--    admin  ->  password: admin123
--    user   ->  password: user123
-- ============================================================

INSERT INTO users (full_name, username, email, password, role) VALUES
('System Administrator', 'admin',  'admin@example.com',  '$2y$10$gdbiHCb6XzSYRzFzKkUCOOrxFYg8pcPfwK/83lIyhn6ZXRUPS6PM.', 'admin'),
('Regular User',         'user',   'user@example.com',   '$2y$10$9QS6KEmo.TYQg/FR42uRWu37NTP4XK1NgxjQ1hF/ka9kZNc7zg/NG',  'user');

-- 15 sample students (enough to demonstrate pagination: 10 per page)
INSERT INTO students
    (student_name, roll_number, email, phone, gender, date_of_birth, department, semester, address, registration_date) VALUES
('Rahul Sharma',    'CS2023001', 'rahul.sharma@example.com',    '9876543210', 'Male',   '2004-05-12', 'Computer Science Engineering',          3, '123 MG Road, Mumbai',                    '2026-07-02 09:15:00'),
('Priya Patel',     'CS2023002', 'priya.patel@example.com',     '9876501234', 'Female', '2005-02-20', 'Computer Science Engineering',          3, '45 Civil Lines, Pune',                   '2026-07-05 11:30:00'),
('Amit Kumar',      'EC2023001', 'amit.kumar@example.com',      '9865321470', 'Male',   '2004-11-08', 'Electronics & Communication Engineering', 3, '78 Ring Road, Delhi',                    '2026-06-21 14:45:00'),
('Sneha Reddy',     'ME2023001', 'sneha.reddy@example.com',     '9848022334', 'Female', '2004-08-25', 'Mechanical Engineering',                3, '22 Banjara Hills, Hyderabad',            '2026-07-11 16:00:00'),
('Vikram Singh',    'CE2023001', 'vikram.singh@example.com',    '9812345678', 'Male',   '2005-01-15', 'Civil Engineering',                     3, '56 Park Street, Kolkata',                '2026-05-19 10:20:00'),
('Ananya Gupta',    'IT2023001', 'ananya.gupta@example.com',    '9765432109', 'Female', '2004-03-30', 'Information Technology',                3, '89 Sector 21, Noida',                    '2026-04-10 12:10:00'),
('Rohan Desai',     'EE2023001', 'rohan.desai@example.com',     '9654321087', 'Male',   '2005-07-19', 'Electrical Engineering',                3, '12 FC Road, Pune',                       '2026-07-20 09:05:00'),
('Neha Joshi',      'CS2022001', 'neha.joshi@example.com',      '9587654321', 'Female', '2003-09-05', 'Computer Science Engineering',          5, '33 Andheri East, Mumbai',                '2026-02-14 15:40:00'),
('Karan Mehta',     'EC2022001', 'karan.mehta@example.com',     '9478965432', 'Male',   '2003-12-27', 'Electronics & Communication Engineering', 5, '67 Connaught Place, Delhi',              '2025-11-08 10:55:00'),
('Divya Nair',      'ME2022001', 'divya.nair@example.com',      '9365478120', 'Female', '2004-04-11', 'Mechanical Engineering',                5, '14 Marine Drive, Kochi',                 '2026-01-25 13:25:00'),
('Arjun Verma',     'CE2022001', 'arjun.verma@example.com',     '9254321098', 'Male',   '2003-06-22', 'Civil Engineering',                     5, '90 Gomti Nagar, Lucknow',                '2025-09-17 09:35:00'),
('Pooja Iyer',      'IT2022001', 'pooja.iyer@example.com',      '9145632780', 'Female', '2003-10-14', 'Information Technology',                5, '25 Adyar, Chennai',                      '2025-12-05 17:15:00'),
('Sanjay Rao',      'EE2022001', 'sanjay.rao@example.com',      '9032109876', 'Male',   '2004-01-02', 'Electrical Engineering',                5, '58 Viman Nagar, Bengaluru',              '2026-03-02 11:50:00'),
('Ritika Sharma',   'CS2021001', 'ritika.sharma@example.com',   '8987654321', 'Female', '2002-07-08', 'Computer Science Engineering',          7, '41 Gurgaon Sector 45, Gurugram',         '2025-08-29 14:30:00'),
('Mohit Agarwal',   'EC2021001', 'mohit.agarwal@example.com',   '8876543210', 'Male',   '2002-02-18', 'Electronics & Communication Engineering', 7, '73 Alambagh, Lucknow',                   '2025-07-22 16:45:00');
