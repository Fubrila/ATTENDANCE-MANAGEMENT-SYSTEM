-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2025 at 07:59 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `student_attendance_system`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `CheckAndIssueWarnings` ()   BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_student_id INT;
    DECLARE v_course_id INT;
    DECLARE v_attendance_rate DECIMAL(5,2);
    DECLARE cur CURSOR FOR 
        SELECT student_id, course_id, attendance_rate 
        FROM course_enrollments 
        WHERE attendance_rate IS NOT NULL;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN cur;
    
    read_loop: LOOP
        FETCH cur INTO v_student_id, v_course_id, v_attendance_rate;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Check if student already has an active warning for this course
        IF NOT EXISTS (
            SELECT 1 FROM student_warnings 
            WHERE student_id = v_student_id AND course_id = v_course_id AND status = 'active'
        ) THEN
            -- Issue warning based on attendance rate
            IF v_attendance_rate < 50 THEN
                INSERT INTO student_warnings (student_id, course_id, warning_level_id, warning_date, issued_by)
                VALUES (v_student_id, v_course_id, 5, CURDATE(), 1);
            ELSEIF v_attendance_rate < 65 THEN
                INSERT INTO student_warnings (student_id, course_id, warning_level_id, warning_date, issued_by)
                VALUES (v_student_id, v_course_id, 4, CURDATE(), 1);
            ELSEIF v_attendance_rate < 75 THEN
                INSERT INTO student_warnings (student_id, course_id, warning_level_id, warning_date, issued_by)
                VALUES (v_student_id, v_course_id, 3, CURDATE(), 1);
            ELSEIF v_attendance_rate < 85 THEN
                INSERT INTO student_warnings (student_id, course_id, warning_level_id, warning_date, issued_by)
                VALUES (v_student_id, v_course_id, 2, CURDATE(), 1);
            END IF;
        END IF;
    END LOOP;
    
    CLOSE cur;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `GetLecturerDashboard` (IN `p_lecturer_id` INT)   BEGIN
    -- Lecturer courses
    SELECT 
        c.course_id,
        c.course_code,
        c.course_name,
        COUNT(ce.student_id) AS enrolled_students,
        AVG(ce.attendance_rate) AS avg_attendance
    FROM courses c
    LEFT JOIN course_enrollments ce ON c.course_id = ce.course_id AND ce.enrollment_status = 'enrolled'
    WHERE c.lecturer_id = p_lecturer_id AND c.is_active = TRUE
    GROUP BY c.course_id;
    
    -- Pending assignments to grade
    SELECT 
        a.assignment_id,
        a.title,
        c.course_code,
        COUNT(asub.submission_id) AS submissions_to_grade
    FROM assignments a
    JOIN courses c ON a.course_id = c.course_id
    LEFT JOIN assignment_submissions asub ON a.assignment_id = asub.assignment_id AND asub.status = 'submitted'
    WHERE c.lecturer_id = p_lecturer_id AND a.is_published = TRUE
    GROUP BY a.assignment_id;
    
    -- Today's schedule
    SELECT 
        cs.day_of_week,
        cs.start_time,
        cs.end_time,
        c.course_code,
        c.course_name,
        cs.room_number
    FROM class_schedules cs
    JOIN courses c ON cs.course_id = c.course_id
    WHERE c.lecturer_id = p_lecturer_id
    AND cs.day_of_week = DAYNAME(CURDATE())
    ORDER BY cs.start_time;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `GetStudentDashboard` (IN `p_student_id` INT)   BEGIN
    -- Student basic info
    SELECT 
        s.student_id,
        u.first_name,
        u.last_name,
        s.student_reg_number,
        p.program_name,
        d.department_name
    FROM students s
    JOIN users u ON s.user_id = u.user_id
    JOIN programs p ON s.program_id = p.program_id
    JOIN departments d ON p.department_id = d.department_id
    WHERE s.student_id = p_student_id;
    
    -- Current courses with attendance
    SELECT 
        c.course_id,
        c.course_code,
        c.course_name,
        ce.attendance_rate,
        CONCAT(u.first_name, ' ', u.last_name) AS lecturer_name
    FROM course_enrollments ce
    JOIN courses c ON ce.course_id = c.course_id
    JOIN lecturers l ON c.lecturer_id = l.lecturer_id
    JOIN users u ON l.user_id = u.user_id
    WHERE ce.student_id = p_student_id AND ce.enrollment_status = 'enrolled';
    
    -- Pending assignments
    SELECT 
        a.assignment_id,
        a.title,
        c.course_code,
        a.due_date,
        DATEDIFF(a.due_date, NOW()) AS days_remaining
    FROM assignments a
    JOIN courses c ON a.course_id = c.course_id
    JOIN course_enrollments ce ON c.course_id = ce.course_id
    WHERE ce.student_id = p_student_id 
    AND a.is_published = TRUE
    AND a.due_date > NOW()
    AND NOT EXISTS (
        SELECT 1 FROM assignment_submissions asub 
        WHERE asub.assignment_id = a.assignment_id 
        AND asub.student_id = p_student_id
    );
    
    -- Recent announcements
    SELECT 
        a.title,
        a.content,
        a.publish_date,
        CONCAT(u.first_name, ' ', u.last_name) AS published_by
    FROM announcements a
    JOIN users u ON a.published_by = u.user_id
    WHERE a.is_published = TRUE
    AND (a.target_audience = 'all' 
         OR (a.target_audience = 'students')
         OR (a.target_audience = 'specific_course' AND a.target_course_id IN (
             SELECT course_id FROM course_enrollments WHERE student_id = p_student_id
         )))
    AND a.publish_date <= NOW()
    AND (a.expiry_date IS NULL OR a.expiry_date >= NOW())
    ORDER BY a.publish_date DESC
    LIMIT 5;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `MarkAttendance` (IN `p_session_id` INT, IN `p_student_id` INT, IN `p_status` ENUM('present','absent','late','excused'), IN `p_marked_by_user_id` INT, IN `p_notes` TEXT)   BEGIN
    INSERT INTO attendance_records (session_id, student_id, attendance_status, marked_by_user_id, notes)
    VALUES (p_session_id, p_student_id, p_status, p_marked_by_user_id, p_notes)
    ON DUPLICATE KEY UPDATE
        attendance_status = p_status,
        marked_by_user_id = p_marked_by_user_id,
        notes = p_notes,
        recorded_at = CURRENT_TIMESTAMP;
    
    -- Update session statistics
    UPDATE attendance_sessions 
    SET 
        total_present = (SELECT COUNT(*) FROM attendance_records WHERE session_id = p_session_id AND attendance_status = 'present'),
        total_absent = (SELECT COUNT(*) FROM attendance_records WHERE session_id = p_session_id AND attendance_status = 'absent'),
        total_late = (SELECT COUNT(*) FROM attendance_records WHERE session_id = p_session_id AND attendance_status = 'late')
    WHERE session_id = p_session_id;
    
    -- Update student's course attendance rate
    UPDATE course_enrollments ce
    SET attendance_rate = (
        SELECT ROUND((COUNT(CASE WHEN ar.attendance_status = 'present' THEN 1 END) / COUNT(*)) * 100, 2)
        FROM attendance_records ar
        JOIN attendance_sessions ass ON ar.session_id = ass.session_id
        WHERE ar.student_id = p_student_id AND ass.course_id = ce.course_id
    )
    WHERE ce.student_id = p_student_id AND ce.course_id = (
        SELECT course_id FROM attendance_sessions WHERE session_id = p_session_id
    );
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `announcement_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `announcement_type` enum('general','course','department','urgent') DEFAULT 'general',
  `target_audience` enum('all','students','lecturers','specific_course','specific_department') DEFAULT 'all',
  `target_course_id` int(11) DEFAULT NULL,
  `target_department_id` int(11) DEFAULT NULL,
  `published_by` int(11) NOT NULL,
  `is_published` tinyint(1) DEFAULT 1,
  `publish_date` datetime DEFAULT current_timestamp(),
  `expiry_date` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `assignment_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `assignment_type` enum('homework','project','lab','quiz','exam') DEFAULT 'homework',
  `total_points` decimal(5,2) DEFAULT 100.00,
  `due_date` datetime NOT NULL,
  `submission_type` enum('file','text','both') DEFAULT 'file',
  `max_attempts` int(11) DEFAULT 1,
  `is_published` tinyint(1) DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`assignment_id`, `course_id`, `title`, `description`, `assignment_type`, `total_points`, `due_date`, `submission_type`, `max_attempts`, `is_published`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'Binary Search Tree Implementation', 'Implement a BST with insertion, deletion and traversal methods', 'project', 100.00, '2023-11-15 23:59:00', 'file', 1, 1, 1, '2025-11-18 13:02:48', '2025-11-18 13:02:48'),
(2, 2, 'Database Normalization Exercise', 'Normalize the given database schema to 3NF', 'homework', 50.00, '2023-11-10 23:59:00', 'file', 1, 0, 2, '2025-11-18 13:02:48', '2025-11-18 13:02:48'),
(3, 3, 'React Todo Application', 'Create a todo app using React hooks and components', 'project', 100.00, '2023-11-20 23:59:00', 'file', 1, 0, 2, '2025-11-18 13:02:48', '2025-11-18 13:02:48'),
(4, 1, 'Binary Search Tree Implementation', 'Implement a BST with insertion, deletion and traversal methods', 'project', 100.00, '2023-11-15 23:59:00', 'file', 1, 0, 1, '2025-11-18 13:02:52', '2025-11-18 13:02:52'),
(5, 2, 'Database Normalization Exercise', 'Normalize the given database schema to 3NF', 'homework', 50.00, '2023-11-10 23:59:00', 'file', 1, 0, 2, '2025-11-18 13:02:52', '2025-11-18 13:02:52'),
(6, 3, 'React Todo Application', 'Create a todo app using React hooks and components', 'project', 100.00, '2023-11-20 23:59:00', 'file', 1, 0, 2, '2025-11-18 13:02:52', '2025-11-18 13:02:52');

--
-- Triggers `assignments`
--
DELIMITER $$
CREATE TRIGGER `after_assignment_publish` AFTER UPDATE ON `assignments` FOR EACH ROW BEGIN
    IF NEW.is_published = TRUE AND OLD.is_published = FALSE THEN
        -- Create notifications for all enrolled students
        INSERT INTO notifications (user_id, title, message, notification_type, related_id)
        SELECT 
            s.user_id,
            'New Assignment Published',
            CONCAT('New assignment "', NEW.title, '" is now available for ', c.course_name),
            'assignment',
            NEW.assignment_id
        FROM course_enrollments ce
        JOIN students s ON ce.student_id = s.student_id
        JOIN courses c ON ce.course_id = c.course_id
        WHERE ce.course_id = NEW.course_id 
        AND ce.enrollment_status = 'enrolled';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `assignment_submissions`
--

CREATE TABLE `assignment_submissions` (
  `submission_id` int(11) NOT NULL,
  `assignment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `submission_text` text DEFAULT NULL,
  `submitted_file_path` varchar(255) DEFAULT NULL,
  `submission_date` datetime DEFAULT current_timestamp(),
  `attempt_number` int(11) DEFAULT 1,
  `grade` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `graded_by` int(11) DEFAULT NULL,
  `graded_at` datetime DEFAULT NULL,
  `status` enum('submitted','graded','late','missing') DEFAULT 'submitted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance_records`
--

CREATE TABLE `attendance_records` (
  `record_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `attendance_status` enum('present','absent','late','excused') NOT NULL,
  `marked_by` enum('lecturer','class_captain','system') DEFAULT 'lecturer',
  `marked_by_user_id` int(11) DEFAULT NULL,
  `verification_status` enum('pending','verified','disputed') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance_sessions`
--

CREATE TABLE `attendance_sessions` (
  `session_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `session_date` date NOT NULL,
  `period_number` int(11) DEFAULT 1,
  `lecturer_id` int(11) NOT NULL,
  `class_captain_id` int(11) DEFAULT NULL,
  `total_present` int(11) DEFAULT 0,
  `total_absent` int(11) DEFAULT 0,
  `total_late` int(11) DEFAULT 0,
  `session_status` enum('scheduled','ongoing','completed','cancelled') DEFAULT 'scheduled',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `class_schedules`
--

CREATE TABLE `class_schedules` (
  `schedule_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `day_of_week` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room_number` varchar(20) DEFAULT NULL,
  `class_type` enum('lecture','lab','tutorial','seminar') DEFAULT 'lecture',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_schedules`
--

INSERT INTO `class_schedules` (`schedule_id`, `course_id`, `day_of_week`, `start_time`, `end_time`, `room_number`, `class_type`, `created_at`) VALUES
(1, 1, 'Monday', '09:00:00', '10:30:00', 'LAB-302', 'lecture', '2025-11-18 12:56:03'),
(2, 1, 'Wednesday', '09:00:00', '10:30:00', 'LAB-302', 'lab', '2025-11-18 12:56:03'),
(3, 2, 'Tuesday', '11:00:00', '12:30:00', 'ROOM-105', 'lecture', '2025-11-18 12:56:03'),
(4, 2, 'Thursday', '11:00:00', '12:30:00', 'LAB-401', 'lab', '2025-11-18 12:56:03'),
(5, 3, 'Monday', '14:00:00', '15:30:00', 'LAB-302', 'lecture', '2025-11-18 12:56:03'),
(6, 4, 'Wednesday', '14:00:00', '15:30:00', 'LAB-401', 'lecture', '2025-11-18 12:56:03'),
(7, 5, 'Friday', '10:00:00', '11:30:00', 'ROOM-201', 'lecture', '2025-11-18 12:56:03');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `credits` int(11) DEFAULT 3,
  `department_id` int(11) NOT NULL,
  `lecturer_id` int(11) DEFAULT NULL,
  `semester` int(11) DEFAULT 1,
  `academic_year` year(4) DEFAULT NULL,
  `max_students` int(11) DEFAULT 50,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_code`, `course_name`, `description`, `credits`, `department_id`, `lecturer_id`, `semester`, `academic_year`, `max_students`, `is_active`, `created_at`) VALUES
(1, 'CS301', 'Data Structures and Algorithms', 'Fundamental data structures and algorithm analysis', 4, 1, 1, 3, NULL, 50, 1, '2025-11-18 12:56:03'),
(2, 'CS302', 'Database Systems', 'Relational database design and SQL programming', 3, 1, 2, 3, NULL, 50, 1, '2025-11-18 12:56:03'),
(3, 'CS401', 'Web Development', 'Modern web development with frontend and backend technologies', 4, 1, 2, 4, NULL, 50, 1, '2025-11-18 12:56:03'),
(4, 'NS405', 'Network Security', 'Principles of network security and cryptography', 3, 2, 3, 4, NULL, 50, 1, '2025-11-18 12:56:03'),
(5, 'BF301', 'Financial Accounting', 'Principles of financial accounting and reporting', 3, 3, 4, 3, NULL, 50, 1, '2025-11-18 12:56:03');

-- --------------------------------------------------------

--
-- Table structure for table `course_enrollments`
--

CREATE TABLE `course_enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `enrollment_status` enum('enrolled','dropped','completed') DEFAULT 'enrolled',
  `final_grade` decimal(4,2) DEFAULT NULL,
  `attendance_rate` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_enrollments`
--

INSERT INTO `course_enrollments` (`enrollment_id`, `student_id`, `course_id`, `enrolled_at`, `enrollment_status`, `final_grade`, `attendance_rate`) VALUES
(1, 1, 1, '2025-11-18 12:56:03', 'enrolled', NULL, 0.00),
(2, 1, 2, '2025-11-18 12:56:03', 'enrolled', NULL, 0.00),
(3, 1, 3, '2025-11-18 12:56:03', 'enrolled', NULL, 0.00),
(4, 2, 1, '2025-11-18 12:56:03', 'enrolled', NULL, 0.00),
(5, 2, 2, '2025-11-18 12:56:03', 'enrolled', NULL, 0.00),
(6, 2, 3, '2025-11-18 12:56:03', 'enrolled', NULL, 0.00),
(7, 3, 4, '2025-11-18 12:56:03', 'enrolled', NULL, 0.00),
(8, 4, 5, '2025-11-18 12:56:03', 'enrolled', NULL, 0.00),
(9, 5, 1, '2025-11-18 12:56:03', 'enrolled', NULL, 0.00),
(10, 5, 2, '2025-11-18 12:56:03', 'enrolled', NULL, 0.00);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_performance`
-- (See below for the actual view)
--
CREATE TABLE `course_performance` (
`course_id` int(11)
,`course_code` varchar(20)
,`course_name` varchar(100)
,`total_students` bigint(21)
,`avg_attendance` decimal(9,6)
,`avg_grade` decimal(8,6)
,`lecturer_name` varchar(101)
);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `department_code` varchar(10) NOT NULL,
  `description` text DEFAULT NULL,
  `head_of_department` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `department_name`, `department_code`, `description`, `head_of_department`, `created_at`) VALUES
(1, 'Software Engineering', 'SE', 'Department of Software Engineering and Development', 1, '2025-11-18 12:56:03'),
(2, 'Network and Security', 'NS', 'Department of Network Infrastructure and Cybersecurity', 3, '2025-11-18 12:56:03'),
(3, 'Banking and Finance', 'BF', 'Department of Banking, Finance and Economics', 4, '2025-11-18 12:56:03'),
(4, 'Marketing', 'MKT', 'Department of Marketing and Business Communications', NULL, '2025-11-18 12:56:03'),
(5, 'Accounting', 'ACC', 'Department of Accounting and Auditing', NULL, '2025-11-18 12:56:03'),
(6, 'Management', 'MGT', 'Department of Business Management and Leadership', NULL, '2025-11-18 12:56:03'),
(7, 'Insurance', 'INS', 'Department of Insurance and Risk Management', NULL, '2025-11-18 12:56:03');

-- --------------------------------------------------------

--
-- Table structure for table `lecturers`
--

CREATE TABLE `lecturers` (
  `lecturer_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `employee_id` varchar(20) NOT NULL,
  `department_id` int(11) NOT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `specialization` text DEFAULT NULL,
  `office_location` varchar(50) DEFAULT NULL,
  `is_hod` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lecturers`
--

INSERT INTO `lecturers` (`lecturer_id`, `user_id`, `employee_id`, `department_id`, `qualification`, `specialization`, `office_location`, `is_hod`, `created_at`) VALUES
(1, 2, 'EMP-001', 1, 'PhD in Computer Science', 'Software Engineering, Algorithms', NULL, 0, '2025-11-18 12:56:03'),
(2, 3, 'EMP-002', 1, 'MSc in Information Technology', 'Web Development, Database Systems', NULL, 0, '2025-11-18 12:56:03'),
(3, 4, 'EMP-003', 2, 'PhD in Cybersecurity', 'Network Security, Cryptography', NULL, 0, '2025-11-18 12:56:03'),
(4, 5, 'EMP-004', 3, 'MBA in Finance', 'Corporate Finance, Investment Banking', NULL, 0, '2025-11-18 12:56:03'),
(11, 27, 'EMP-005', 1, NULL, NULL, NULL, 0, '2025-11-18 13:55:51');

-- --------------------------------------------------------

--
-- Stand-in structure for view `lecturer_course_overview`
-- (See below for the actual view)
--
CREATE TABLE `lecturer_course_overview` (
`lecturer_id` int(11)
,`first_name` varchar(50)
,`last_name` varchar(50)
,`course_code` varchar(20)
,`course_name` varchar(100)
,`enrolled_students` bigint(21)
,`total_sessions` bigint(21)
,`avg_attendance_rate` decimal(9,6)
);

-- --------------------------------------------------------

--
-- Table structure for table `live_sessions`
--

CREATE TABLE `live_sessions` (
  `session_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `session_url` varchar(500) DEFAULT NULL,
  `scheduled_start` datetime NOT NULL,
  `scheduled_end` datetime DEFAULT NULL,
  `actual_start` datetime DEFAULT NULL,
  `actual_end` datetime DEFAULT NULL,
  `lecturer_id` int(11) NOT NULL,
  `max_participants` int(11) DEFAULT 100,
  `status` enum('scheduled','live','completed','cancelled') DEFAULT 'scheduled',
  `recording_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `live_sessions`
--

INSERT INTO `live_sessions` (`session_id`, `course_id`, `title`, `description`, `session_url`, `scheduled_start`, `scheduled_end`, `actual_start`, `actual_end`, `lecturer_id`, `max_participants`, `status`, `recording_url`, `created_at`) VALUES
(1, 1, 'BST Implementation Workshop', 'Live coding session for binary search trees', NULL, '2023-10-18 14:00:00', '2023-10-18 15:30:00', NULL, NULL, 1, 100, 'scheduled', NULL, '2025-11-18 13:02:48'),
(2, 3, 'React Hooks Deep Dive', 'Advanced React hooks and state management', NULL, '2023-10-20 10:00:00', '2023-10-20 11:30:00', NULL, NULL, 2, 100, 'scheduled', NULL, '2025-11-18 13:02:48'),
(3, 1, 'BST Implementation Workshop', 'Live coding session for binary search trees', NULL, '2023-10-18 14:00:00', '2023-10-18 15:30:00', NULL, NULL, 1, 100, 'scheduled', NULL, '2025-11-18 13:02:52'),
(4, 3, 'React Hooks Deep Dive', 'Advanced React hooks and state management', NULL, '2023-10-20 10:00:00', '2023-10-20 11:30:00', NULL, NULL, 2, 100, 'scheduled', NULL, '2025-11-18 13:02:52');

--
-- Triggers `live_sessions`
--
DELIMITER $$
CREATE TRIGGER `before_live_session_start` BEFORE UPDATE ON `live_sessions` FOR EACH ROW BEGIN
    IF NEW.status = 'live' AND OLD.status != 'live' THEN
        INSERT INTO notifications (user_id, title, message, notification_type, related_id)
        SELECT 
            s.user_id,
            'Live Session Started',
            CONCAT('Live session "', NEW.title, '" has started for ', c.course_name),
            'announcement',
            NEW.session_id
        FROM course_enrollments ce
        JOIN students s ON ce.student_id = s.student_id
        JOIN courses c ON ce.course_id = c.course_id
        WHERE ce.course_id = NEW.course_id 
        AND ce.enrollment_status = 'enrolled';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `live_session_participants`
--

CREATE TABLE `live_session_participants` (
  `participant_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `joined_at` datetime DEFAULT current_timestamp(),
  `left_at` datetime DEFAULT NULL,
  `duration_seconds` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message_text` text NOT NULL,
  `message_type` enum('direct','course','group') DEFAULT 'direct',
  `course_id` int(11) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `notification_type` enum('attendance','assignment','quiz','warning','announcement','system') DEFAULT 'system',
  `related_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `title`, `message`, `notification_type`, `related_id`, `is_read`, `created_at`) VALUES
(1, 6, 'New Assignment Published', 'New assignment \"Binary Search Tree Implementation\" is now available for Data Structures and Algorithms', 'assignment', 1, 0, '2025-11-18 13:02:48'),
(2, 7, 'New Assignment Published', 'New assignment \"Binary Search Tree Implementation\" is now available for Data Structures and Algorithms', 'assignment', 1, 0, '2025-11-18 13:02:48'),
(3, 10, 'New Assignment Published', 'New assignment \"Binary Search Tree Implementation\" is now available for Data Structures and Algorithms', 'assignment', 1, 0, '2025-11-18 13:02:48'),
(4, 6, 'New Quiz Available', 'New quiz \"SQL Basics Quiz\" is now available for Database Systems', 'quiz', 2, 0, '2025-11-18 13:02:48'),
(5, 7, 'New Quiz Available', 'New quiz \"SQL Basics Quiz\" is now available for Database Systems', 'quiz', 2, 0, '2025-11-18 13:02:48'),
(6, 10, 'New Quiz Available', 'New quiz \"SQL Basics Quiz\" is now available for Database Systems', 'quiz', 2, 0, '2025-11-18 13:02:48');

-- --------------------------------------------------------

--
-- Stand-in structure for view `pending_assignments`
-- (See below for the actual view)
--
CREATE TABLE `pending_assignments` (
`assignment_id` int(11)
,`title` varchar(200)
,`course_code` varchar(20)
,`course_name` varchar(100)
,`due_date` datetime
,`total_students` bigint(21)
,`submissions_received` bigint(21)
,`pending_submissions` bigint(22)
);

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `program_id` int(11) NOT NULL,
  `program_name` varchar(100) NOT NULL,
  `program_code` varchar(20) NOT NULL,
  `department_id` int(11) NOT NULL,
  `duration_years` int(11) DEFAULT 4,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`program_id`, `program_name`, `program_code`, `department_id`, `duration_years`, `description`, `created_at`) VALUES
(1, 'Bachelor of Software Engineering', 'BSE-SE', 1, 4, NULL, '2025-11-18 12:56:03'),
(2, 'Bachelor of Network Security', 'BNS-NS', 2, 4, NULL, '2025-11-18 12:56:03'),
(3, 'Bachelor of Banking and Finance', 'BBF-BF', 3, 4, NULL, '2025-11-18 12:56:03'),
(4, 'Bachelor of Marketing', 'BMK-MKT', 4, 4, NULL, '2025-11-18 12:56:03'),
(5, 'Bachelor of Accounting', 'BAC-ACC', 5, 4, NULL, '2025-11-18 12:56:03'),
(6, 'Bachelor of Business Management', 'BBM-MGT', 6, 4, NULL, '2025-11-18 12:56:03'),
(7, 'Bachelor of Insurance', 'BIN-INS', 7, 4, NULL, '2025-11-18 12:56:03');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `quiz_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `quiz_type` enum('practice','graded','survey') DEFAULT 'graded',
  `total_points` decimal(5,2) DEFAULT 100.00,
  `time_limit_minutes` int(11) DEFAULT 60,
  `max_attempts` int(11) DEFAULT 1,
  `available_from` datetime DEFAULT NULL,
  `available_until` datetime DEFAULT NULL,
  `is_published` tinyint(1) DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`quiz_id`, `course_id`, `title`, `description`, `quiz_type`, `total_points`, `time_limit_minutes`, `max_attempts`, `available_from`, `available_until`, `is_published`, `created_by`, `created_at`) VALUES
(1, 1, 'Data Structures Midterm Quiz', 'Covers arrays, linked lists, and complexity analysis', 'graded', 100.00, 45, 1, '2023-10-20 09:00:00', '2023-10-20 23:59:00', 1, 1, '2025-11-18 13:02:48'),
(2, 2, 'SQL Basics Quiz', 'Basic SQL queries and database concepts', 'practice', 100.00, 30, 1, '2023-10-25 00:00:00', '2023-10-31 23:59:00', 1, 2, '2025-11-18 13:02:48'),
(3, 1, 'Data Structures Midterm Quiz', 'Covers arrays, linked lists, and complexity analysis', 'graded', 100.00, 45, 1, '2023-10-20 09:00:00', '2023-10-20 23:59:00', 1, 1, '2025-11-18 13:02:52'),
(4, 2, 'SQL Basics Quiz', 'Basic SQL queries and database concepts', 'practice', 100.00, 30, 1, '2023-10-25 00:00:00', '2023-10-31 23:59:00', 0, 2, '2025-11-18 13:02:52');

--
-- Triggers `quizzes`
--
DELIMITER $$
CREATE TRIGGER `after_quiz_publish` AFTER UPDATE ON `quizzes` FOR EACH ROW BEGIN
    IF NEW.is_published = TRUE AND OLD.is_published = FALSE THEN
        INSERT INTO notifications (user_id, title, message, notification_type, related_id)
        SELECT 
            s.user_id,
            'New Quiz Available',
            CONCAT('New quiz "', NEW.title, '" is now available for ', c.course_name),
            'quiz',
            NEW.quiz_id
        FROM course_enrollments ce
        JOIN students s ON ce.student_id = s.student_id
        JOIN courses c ON ce.course_id = c.course_id
        WHERE ce.course_id = NEW.course_id 
        AND ce.enrollment_status = 'enrolled';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_answers`
--

CREATE TABLE `quiz_answers` (
  `answer_id` int(11) NOT NULL,
  `submission_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `selected_option_id` int(11) DEFAULT NULL,
  `answer_text` text DEFAULT NULL,
  `points_earned` decimal(5,2) DEFAULT 0.00,
  `feedback` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_options`
--

CREATE TABLE `quiz_options` (
  `option_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `option_text` text NOT NULL,
  `is_correct` tinyint(1) DEFAULT 0,
  `display_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `question_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('multiple_choice','true_false','short_answer','essay') DEFAULT 'multiple_choice',
  `points` decimal(5,2) DEFAULT 1.00,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_submissions`
--

CREATE TABLE `quiz_submissions` (
  `submission_id` int(11) NOT NULL,
  `quiz_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `started_at` datetime DEFAULT current_timestamp(),
  `submitted_at` datetime DEFAULT NULL,
  `attempt_number` int(11) DEFAULT 1,
  `total_score` decimal(5,2) DEFAULT NULL,
  `time_spent_seconds` int(11) DEFAULT 0,
  `status` enum('in_progress','submitted','graded') DEFAULT 'in_progress'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `student_reg_number` varchar(20) NOT NULL,
  `program_id` int(11) NOT NULL,
  `enrollment_year` year(4) NOT NULL,
  `current_semester` int(11) DEFAULT 1,
  `status` enum('active','suspended','graduated','withdrawn') DEFAULT 'active',
  `total_attendance_hours` int(11) DEFAULT 0,
  `warning_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `user_id`, `student_reg_number`, `program_id`, `enrollment_year`, `current_semester`, `status`, `total_attendance_hours`, `warning_count`, `created_at`) VALUES
(1, 6, 'STU-2023-001', 1, '2023', 1, 'active', 0, 0, '2025-11-18 12:56:03'),
(2, 7, 'STU-2023-002', 1, '2023', 1, 'active', 0, 0, '2025-11-18 12:56:03'),
(3, 8, 'STU-2023-003', 2, '2023', 1, 'active', 0, 0, '2025-11-18 12:56:03'),
(4, 9, 'STU-2023-004', 3, '2023', 1, 'active', 0, 0, '2025-11-18 12:56:03'),
(5, 10, 'STU-2023-005', 1, '2023', 1, 'active', 0, 0, '2025-11-18 12:56:03'),
(14, 29, 'STU-2025-0001', 1, '2025', 1, 'active', 0, 0, '2025-11-18 16:57:16'),
(15, 30, 'STU-2025-0002', 1, '2025', 1, 'active', 0, 0, '2025-11-18 18:44:06');

-- --------------------------------------------------------

--
-- Stand-in structure for view `student_attendance_summary`
-- (See below for the actual view)
--
CREATE TABLE `student_attendance_summary` (
`student_id` int(11)
,`first_name` varchar(50)
,`last_name` varchar(50)
,`student_reg_number` varchar(20)
,`course_code` varchar(20)
,`course_name` varchar(100)
,`total_sessions` bigint(21)
,`present_count` decimal(22,0)
,`absent_count` decimal(22,0)
,`late_count` decimal(22,0)
,`attendance_percentage` decimal(28,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `student_warnings`
--

CREATE TABLE `student_warnings` (
  `warning_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `warning_level_id` int(11) NOT NULL,
  `warning_date` date NOT NULL,
  `reason` text DEFAULT NULL,
  `issued_by` int(11) NOT NULL,
  `status` enum('active','resolved','escalated') DEFAULT 'active',
  `resolution_date` date DEFAULT NULL,
  `resolution_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `student_warnings`
--
DELIMITER $$
CREATE TRIGGER `after_warning_insert` AFTER INSERT ON `student_warnings` FOR EACH ROW BEGIN
    UPDATE students 
    SET warning_count = warning_count + 1 
    WHERE student_id = NEW.student_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `study_materials`
--

CREATE TABLE `study_materials` (
  `material_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `material_type` enum('document','video','audio','link','presentation') DEFAULT 'document',
  `file_path` varchar(255) DEFAULT NULL,
  `file_size` bigint(20) DEFAULT NULL,
  `duration_minutes` int(11) DEFAULT NULL,
  `uploaded_by` int(11) NOT NULL,
  `is_public` tinyint(1) DEFAULT 1,
  `download_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `study_materials`
--

INSERT INTO `study_materials` (`material_id`, `course_id`, `title`, `description`, `material_type`, `file_path`, `file_size`, `duration_minutes`, `uploaded_by`, `is_public`, `download_count`, `created_at`) VALUES
(1, 1, 'Binary Trees Lecture Slides', 'Detailed slides on binary tree operations', 'presentation', NULL, NULL, NULL, 1, 1, 0, '2025-11-18 13:02:48'),
(2, 1, 'Algorithm Complexity Video', 'Video explaining time and space complexity', 'video', NULL, NULL, NULL, 1, 1, 0, '2025-11-18 13:02:48'),
(3, 2, 'SQL Cheat Sheet', 'Quick reference for SQL commands', 'document', NULL, NULL, NULL, 2, 1, 0, '2025-11-18 13:02:48'),
(4, 1, 'Binary Trees Lecture Slides', 'Detailed slides on binary tree operations', 'presentation', NULL, NULL, NULL, 1, 1, 0, '2025-11-18 13:02:52'),
(5, 1, 'Algorithm Complexity Video', 'Video explaining time and space complexity', 'video', NULL, NULL, NULL, 1, 1, 0, '2025-11-18 13:02:52'),
(6, 2, 'SQL Cheat Sheet', 'Quick reference for SQL commands', 'document', NULL, NULL, NULL, 2, 1, 0, '2025-11-18 13:02:52');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `setting_type` enum('string','integer','boolean','json') DEFAULT 'string',
  `description` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`setting_id`, `setting_key`, `setting_value`, `setting_type`, `description`, `updated_by`, `updated_at`) VALUES
(1, 'attendance_threshold_warning', '85', 'integer', 'Attendance percentage threshold for first warning', NULL, '2025-11-18 12:56:03'),
(2, 'attendance_threshold_suspension', '50', 'integer', 'Attendance percentage threshold for suspension', NULL, '2025-11-18 12:56:03'),
(3, 'max_absent_days_consecutive', '5', 'integer', 'Maximum consecutive absent days before warning', NULL, '2025-11-18 12:56:03'),
(4, 'system_name', 'EduTrack Pro', 'string', 'Name of the student management system', NULL, '2025-11-18 12:56:03'),
(5, 'academic_year', '2023-2024', 'string', 'Current academic year', NULL, '2025-11-18 12:56:03'),
(6, 'semester', '1', 'integer', 'Current academic semester', NULL, '2025-11-18 12:56:03'),
(7, 'grade_pass_percentage', '50', 'integer', 'Minimum percentage required to pass a course', NULL, '2025-11-18 12:56:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `user_type` enum('student','lecturer','admin','class_captain','dean') NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `first_name`, `last_name`, `phone`, `date_of_birth`, `gender`, `profile_picture`, `user_type`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@edutrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System', 'Administrator', NULL, NULL, NULL, NULL, 'admin', 1, '2025-11-18 12:56:03', '2025-11-18 12:56:03'),
(2, 'jsmith', 'john.smith@edutrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John', 'Smith', NULL, NULL, NULL, NULL, 'lecturer', 1, '2025-11-18 12:56:03', '2025-11-18 12:56:03'),
(3, 'mjohnson', 'mary.johnson@edutrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mary', 'Johnson', NULL, NULL, NULL, NULL, 'lecturer', 1, '2025-11-18 12:56:03', '2025-11-18 12:56:03'),
(4, 'rwilliams', 'robert.williams@edutrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Robert', 'Williams', NULL, NULL, NULL, NULL, 'lecturer', 1, '2025-11-18 12:56:03', '2025-11-18 12:56:03'),
(5, 'dbrown', 'david.brown@edutrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'David', 'Brown', NULL, NULL, NULL, NULL, 'lecturer', 1, '2025-11-18 12:56:03', '2025-11-18 12:56:03'),
(6, 'alicej', 'alice.johnson@student.edutrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Alice', 'Johnson', NULL, NULL, NULL, NULL, 'student', 1, '2025-11-18 12:56:03', '2025-11-18 12:56:03'),
(7, 'bobsmith', 'bob.smith@student.edutrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bob', 'Smith', NULL, NULL, NULL, NULL, 'student', 1, '2025-11-18 12:56:03', '2025-11-18 12:56:03'),
(8, 'carolw', 'carol.williams@student.edutrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Carol', 'Williams', NULL, NULL, NULL, NULL, 'student', 1, '2025-11-18 12:56:03', '2025-11-18 12:56:03'),
(9, 'davidb', 'david.brown@student.edutrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'David', 'Brown', NULL, NULL, NULL, NULL, 'student', 1, '2025-11-18 12:56:03', '2025-11-18 12:56:03'),
(10, 'evad', 'eva.davis@student.edutrack.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Eva', 'Davis', NULL, NULL, NULL, NULL, 'student', 1, '2025-11-18 12:56:03', '2025-11-18 12:56:03'),
(27, 'abidambe.favour', 'abidambe@gmail.com', '$2y$10$pzkeC56O43keURxWO.vcMest7I9UGDwixgpucAXMmMZAgtPfG0jO2', 'Abidambe', 'Favour', '67772323', NULL, NULL, NULL, 'lecturer', 1, '2025-11-18 13:55:51', '2025-11-18 13:55:51'),
(28, 'dimitry.janifa', 'fav@gmail.com', '$2y$10$nTRzpPs4S5gB9XdQIUK.6u7LSUcqMzqkdTsUm3XJfbFsQLmojTnPq', 'Dimitry', 'Janifa', '67738453', NULL, NULL, NULL, 'admin', 1, '2025-11-18 16:53:32', '2025-11-18 16:53:32'),
(29, 'brian.janifa', 'Brian@gmail.com', '$2y$10$z0oZ.GJuOZvW7GmFZ8nCqe0yv4JKsC6Mg3zBhr74EMF4cSzVPFq3y', 'Brian', 'Janifa', '67738453', NULL, NULL, NULL, 'student', 1, '2025-11-18 16:57:16', '2025-11-18 16:57:16'),
(30, 'gaby.favour', 'abidambefavour2@gmail.com', '$2y$10$jVW.vxfabVtB/hqGrCJrnuO5IiiPIU5HCLu4tC83RcMtKq9x9cNs.', 'gaby', 'favour', '67772323', NULL, NULL, NULL, 'student', 1, '2025-11-18 18:44:06', '2025-11-18 18:44:06');

-- --------------------------------------------------------

--
-- Table structure for table `warning_levels`
--

CREATE TABLE `warning_levels` (
  `level_id` int(11) NOT NULL,
  `level_name` varchar(50) NOT NULL,
  `attendance_threshold` decimal(5,2) NOT NULL,
  `description` text DEFAULT NULL,
  `action_required` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warning_levels`
--

INSERT INTO `warning_levels` (`level_id`, `level_name`, `attendance_threshold`, `description`, `action_required`, `is_active`) VALUES
(1, 'Level 1 - Warning', 85.00, 'First attendance warning', 'Student counseled and parents notified', 1),
(2, 'Level 2 - Serious Warning', 75.00, 'Second attendance warning', 'Academic probation and mandatory meetings', 1),
(3, 'Level 3 - Final Warning', 65.00, 'Final attendance warning', 'Suspension considered, dean meeting required', 1),
(4, 'Level 4 - Suspension', 50.00, 'Attendance below acceptable level', 'Immediate suspension for one semester', 1),
(5, 'Level 5 - Dismissal', 40.00, 'Chronic attendance issues', 'Permanent dismissal from program', 1),
(6, 'Level 1 - Warning', 85.00, 'First attendance warning', 'Student counseled and parents notified', 1),
(7, 'Level 2 - Serious Warning', 75.00, 'Second attendance warning', 'Academic probation and mandatory meetings', 1),
(8, 'Level 3 - Final Warning', 65.00, 'Final attendance warning', 'Suspension considered, dean meeting required', 1),
(9, 'Level 4 - Suspension', 50.00, 'Attendance below acceptable level', 'Immediate suspension for one semester', 1),
(10, 'Level 5 - Dismissal', 40.00, 'Chronic attendance issues', 'Permanent dismissal from program', 1),
(11, 'Level 1 - Warning', 85.00, 'First attendance warning', 'Student counseled and parents notified', 1),
(12, 'Level 2 - Serious Warning', 75.00, 'Second attendance warning', 'Academic probation and mandatory meetings', 1),
(13, 'Level 3 - Final Warning', 65.00, 'Final attendance warning', 'Suspension considered, dean meeting required', 1),
(14, 'Level 4 - Suspension', 50.00, 'Attendance below acceptable level', 'Immediate suspension for one semester', 1),
(15, 'Level 5 - Dismissal', 40.00, 'Chronic attendance issues', 'Permanent dismissal from program', 1);

-- --------------------------------------------------------

--
-- Structure for view `course_performance`
--
DROP TABLE IF EXISTS `course_performance`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `course_performance`  AS SELECT `c`.`course_id` AS `course_id`, `c`.`course_code` AS `course_code`, `c`.`course_name` AS `course_name`, count(distinct `ce`.`student_id`) AS `total_students`, avg(`ce`.`attendance_rate`) AS `avg_attendance`, avg(`ce`.`final_grade`) AS `avg_grade`, concat(`u`.`first_name`,' ',`u`.`last_name`) AS `lecturer_name` FROM (((`courses` `c` left join `course_enrollments` `ce` on(`c`.`course_id` = `ce`.`course_id`)) left join `lecturers` `l` on(`c`.`lecturer_id` = `l`.`lecturer_id`)) left join `users` `u` on(`l`.`user_id` = `u`.`user_id`)) WHERE `ce`.`enrollment_status` = 'enrolled' OR `ce`.`enrollment_status` is null GROUP BY `c`.`course_id` ;

-- --------------------------------------------------------

--
-- Structure for view `lecturer_course_overview`
--
DROP TABLE IF EXISTS `lecturer_course_overview`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `lecturer_course_overview`  AS SELECT `l`.`lecturer_id` AS `lecturer_id`, `u`.`first_name` AS `first_name`, `u`.`last_name` AS `last_name`, `c`.`course_code` AS `course_code`, `c`.`course_name` AS `course_name`, count(distinct `ce`.`student_id`) AS `enrolled_students`, count(distinct `ass`.`session_id`) AS `total_sessions`, avg(`ce`.`attendance_rate`) AS `avg_attendance_rate` FROM ((((`lecturers` `l` join `users` `u` on(`l`.`user_id` = `u`.`user_id`)) join `courses` `c` on(`l`.`lecturer_id` = `c`.`lecturer_id`)) left join `course_enrollments` `ce` on(`c`.`course_id` = `ce`.`course_id`)) left join `attendance_sessions` `ass` on(`c`.`course_id` = `ass`.`course_id`)) GROUP BY `l`.`lecturer_id`, `c`.`course_id` ;

-- --------------------------------------------------------

--
-- Structure for view `pending_assignments`
--
DROP TABLE IF EXISTS `pending_assignments`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `pending_assignments`  AS SELECT `a`.`assignment_id` AS `assignment_id`, `a`.`title` AS `title`, `c`.`course_code` AS `course_code`, `c`.`course_name` AS `course_name`, `a`.`due_date` AS `due_date`, count(distinct `ce`.`student_id`) AS `total_students`, count(distinct `asub`.`submission_id`) AS `submissions_received`, count(distinct `ce`.`student_id`) - count(distinct `asub`.`submission_id`) AS `pending_submissions` FROM (((`assignments` `a` join `courses` `c` on(`a`.`course_id` = `c`.`course_id`)) join `course_enrollments` `ce` on(`c`.`course_id` = `ce`.`course_id`)) left join `assignment_submissions` `asub` on(`a`.`assignment_id` = `asub`.`assignment_id` and `ce`.`student_id` = `asub`.`student_id`)) WHERE `a`.`due_date` > current_timestamp() AND `a`.`is_published` = 1 GROUP BY `a`.`assignment_id` ;

-- --------------------------------------------------------

--
-- Structure for view `student_attendance_summary`
--
DROP TABLE IF EXISTS `student_attendance_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `student_attendance_summary`  AS SELECT `s`.`student_id` AS `student_id`, `u`.`first_name` AS `first_name`, `u`.`last_name` AS `last_name`, `s`.`student_reg_number` AS `student_reg_number`, `c`.`course_code` AS `course_code`, `c`.`course_name` AS `course_name`, count(`ar`.`record_id`) AS `total_sessions`, sum(case when `ar`.`attendance_status` = 'present' then 1 else 0 end) AS `present_count`, sum(case when `ar`.`attendance_status` = 'absent' then 1 else 0 end) AS `absent_count`, sum(case when `ar`.`attendance_status` = 'late' then 1 else 0 end) AS `late_count`, round(sum(case when `ar`.`attendance_status` = 'present' then 1 else 0 end) / count(`ar`.`record_id`) * 100,2) AS `attendance_percentage` FROM (((((`students` `s` join `users` `u` on(`s`.`user_id` = `u`.`user_id`)) join `course_enrollments` `ce` on(`s`.`student_id` = `ce`.`student_id`)) join `courses` `c` on(`ce`.`course_id` = `c`.`course_id`)) left join `attendance_sessions` `ass` on(`c`.`course_id` = `ass`.`course_id`)) left join `attendance_records` `ar` on(`ass`.`session_id` = `ar`.`session_id` and `s`.`student_id` = `ar`.`student_id`)) GROUP BY `s`.`student_id`, `c`.`course_id` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`announcement_id`),
  ADD KEY `target_course_id` (`target_course_id`),
  ADD KEY `target_department_id` (`target_department_id`),
  ADD KEY `published_by` (`published_by`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `assignment_id` (`assignment_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `graded_by` (`graded_by`);

--
-- Indexes for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD PRIMARY KEY (`record_id`),
  ADD UNIQUE KEY `unique_attendance` (`session_id`,`student_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `marked_by_user_id` (`marked_by_user_id`);

--
-- Indexes for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `schedule_id` (`schedule_id`),
  ADD KEY `lecturer_id` (`lecturer_id`),
  ADD KEY `class_captain_id` (`class_captain_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `class_schedules`
--
ALTER TABLE `class_schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `course_code` (`course_code`),
  ADD KEY `department_id` (`department_id`),
  ADD KEY `lecturer_id` (`lecturer_id`);

--
-- Indexes for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD UNIQUE KEY `unique_enrollment` (`student_id`,`course_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`),
  ADD UNIQUE KEY `department_name` (`department_name`),
  ADD UNIQUE KEY `department_code` (`department_code`),
  ADD KEY `head_of_department` (`head_of_department`);

--
-- Indexes for table `lecturers`
--
ALTER TABLE `lecturers`
  ADD PRIMARY KEY (`lecturer_id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `employee_id` (`employee_id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `live_sessions`
--
ALTER TABLE `live_sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `lecturer_id` (`lecturer_id`);

--
-- Indexes for table `live_session_participants`
--
ALTER TABLE `live_session_participants`
  ADD PRIMARY KEY (`participant_id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`program_id`),
  ADD UNIQUE KEY `program_code` (`program_code`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`quiz_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD PRIMARY KEY (`answer_id`),
  ADD KEY `submission_id` (`submission_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `selected_option_id` (`selected_option_id`);

--
-- Indexes for table `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD PRIMARY KEY (`option_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `quiz_submissions`
--
ALTER TABLE `quiz_submissions`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `quiz_id` (`quiz_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `student_reg_number` (`student_reg_number`),
  ADD KEY `program_id` (`program_id`);

--
-- Indexes for table `student_warnings`
--
ALTER TABLE `student_warnings`
  ADD PRIMARY KEY (`warning_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `warning_level_id` (`warning_level_id`),
  ADD KEY `issued_by` (`issued_by`);

--
-- Indexes for table `study_materials`
--
ALTER TABLE `study_materials`
  ADD PRIMARY KEY (`material_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `warning_levels`
--
ALTER TABLE `warning_levels`
  ADD PRIMARY KEY (`level_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  MODIFY `submission_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `class_schedules`
--
ALTER TABLE `class_schedules`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `lecturers`
--
ALTER TABLE `lecturers`
  MODIFY `lecturer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `live_sessions`
--
ALTER TABLE `live_sessions`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `live_session_participants`
--
ALTER TABLE `live_session_participants`
  MODIFY `participant_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `program_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `quiz_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  MODIFY `answer_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quiz_options`
--
ALTER TABLE `quiz_options`
  MODIFY `option_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quiz_submissions`
--
ALTER TABLE `quiz_submissions`
  MODIFY `submission_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `student_warnings`
--
ALTER TABLE `student_warnings`
  MODIFY `warning_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `study_materials`
--
ALTER TABLE `study_materials`
  MODIFY `material_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `warning_levels`
--
ALTER TABLE `warning_levels`
  MODIFY `level_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`target_course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `announcements_ibfk_2` FOREIGN KEY (`target_department_id`) REFERENCES `departments` (`department_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `announcements_ibfk_3` FOREIGN KEY (`published_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignments_ibfk_3` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignments_ibfk_4` FOREIGN KEY (`created_by`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE CASCADE;

--
-- Constraints for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD CONSTRAINT `assignment_submissions_ibfk_1` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`assignment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignment_submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignment_submissions_ibfk_3` FOREIGN KEY (`graded_by`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `assignment_submissions_ibfk_4` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`assignment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignment_submissions_ibfk_5` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignment_submissions_ibfk_6` FOREIGN KEY (`graded_by`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE SET NULL;

--
-- Constraints for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD CONSTRAINT `attendance_records_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `attendance_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_records_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_records_ibfk_3` FOREIGN KEY (`marked_by_user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `attendance_records_ibfk_4` FOREIGN KEY (`session_id`) REFERENCES `attendance_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_records_ibfk_5` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_records_ibfk_6` FOREIGN KEY (`marked_by_user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `attendance_sessions`
--
ALTER TABLE `attendance_sessions`
  ADD CONSTRAINT `attendance_sessions_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_sessions_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `class_schedules` (`schedule_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_sessions_ibfk_3` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_sessions_ibfk_4` FOREIGN KEY (`class_captain_id`) REFERENCES `students` (`student_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `attendance_sessions_ibfk_5` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_sessions_ibfk_6` FOREIGN KEY (`schedule_id`) REFERENCES `class_schedules` (`schedule_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_sessions_ibfk_7` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_sessions_ibfk_8` FOREIGN KEY (`class_captain_id`) REFERENCES `students` (`student_id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `class_schedules`
--
ALTER TABLE `class_schedules`
  ADD CONSTRAINT `class_schedules_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_schedules_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `courses_ibfk_2` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `courses_ibfk_3` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `courses_ibfk_4` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE SET NULL;

--
-- Constraints for table `course_enrollments`
--
ALTER TABLE `course_enrollments`
  ADD CONSTRAINT `course_enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_enrollments_ibfk_3` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_enrollments_ibfk_4` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_ibfk_1` FOREIGN KEY (`head_of_department`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `departments_ibfk_2` FOREIGN KEY (`head_of_department`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `lecturers`
--
ALTER TABLE `lecturers`
  ADD CONSTRAINT `lecturers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lecturers_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lecturers_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lecturers_ibfk_4` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE CASCADE;

--
-- Constraints for table `live_sessions`
--
ALTER TABLE `live_sessions`
  ADD CONSTRAINT `live_sessions_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `live_sessions_ibfk_2` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE CASCADE;

--
-- Constraints for table `live_session_participants`
--
ALTER TABLE `live_session_participants`
  ADD CONSTRAINT `live_session_participants_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `live_sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `live_session_participants_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `programs`
--
ALTER TABLE `programs`
  ADD CONSTRAINT `programs_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `programs_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quizzes_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD CONSTRAINT `quiz_answers_ibfk_1` FOREIGN KEY (`submission_id`) REFERENCES `quiz_submissions` (`submission_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_answers_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`question_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_answers_ibfk_3` FOREIGN KEY (`selected_option_id`) REFERENCES `quiz_options` (`option_id`) ON DELETE SET NULL;

--
-- Constraints for table `quiz_options`
--
ALTER TABLE `quiz_options`
  ADD CONSTRAINT `quiz_options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`question_id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `quiz_questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`quiz_id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_submissions`
--
ALTER TABLE `quiz_submissions`
  ADD CONSTRAINT `quiz_submissions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`quiz_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`program_id`) REFERENCES `programs` (`program_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_ibfk_4` FOREIGN KEY (`program_id`) REFERENCES `programs` (`program_id`) ON DELETE CASCADE;

--
-- Constraints for table `student_warnings`
--
ALTER TABLE `student_warnings`
  ADD CONSTRAINT `student_warnings_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_warnings_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_warnings_ibfk_3` FOREIGN KEY (`warning_level_id`) REFERENCES `warning_levels` (`level_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_warnings_ibfk_4` FOREIGN KEY (`issued_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_warnings_ibfk_5` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_warnings_ibfk_6` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_warnings_ibfk_7` FOREIGN KEY (`warning_level_id`) REFERENCES `warning_levels` (`level_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_warnings_ibfk_8` FOREIGN KEY (`issued_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `study_materials`
--
ALTER TABLE `study_materials`
  ADD CONSTRAINT `study_materials_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `study_materials_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `lecturers` (`lecturer_id`) ON DELETE CASCADE;

--
-- Constraints for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD CONSTRAINT `system_settings_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
