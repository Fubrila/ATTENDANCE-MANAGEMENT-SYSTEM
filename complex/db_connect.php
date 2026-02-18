<?php
// db_connect.php - Database connection file for Student Attendance Management System

class Database {
    private $host = 'localhost:3308';
    private $db_name = 'student_attendance_system';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    public $pdo;
    
    public function __construct() {
        $this->connect();
    }
    
    private function connect() {
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->pdo = new PDO($dsn, $this->username, $this->password);
            
            // Set PDO error mode to exception
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
            // Test connection
            $this->pdo->query("SELECT 1");
            
        } catch (PDOException $e) {
            // Log error and display user-friendly message
            error_log("Database Connection Error: " . $e->getMessage());
            $this->handleConnectionError($e);
        }
    }
    
    private function handleConnectionError($exception) {
        // You can customize this based on your environment
        if (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) {
            // Development environment - show detailed error
            die("Database Connection Failed: " . $exception->getMessage());
        } else {
            // Production environment - show generic error
            die("System temporarily unavailable. Please try again later.");
        }
    }
    
    public function getConnection() {
        // Ensure connection is still alive
        try {
            $this->pdo->query("SELECT 1");
        } catch (PDOException $e) {
            $this->connect(); // Reconnect if needed
        }
        return $this->pdo;
    }
    
    public function createDatabaseIfNotExists() {
        try {
            // Connect without selecting database
            $temp_pdo = new PDO("mysql:host=" . $this->host, $this->username, $this->password);
            $temp_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create database if it doesn't exist
            $sql = "CREATE DATABASE IF NOT EXISTS " . $this->db_name . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            $temp_pdo->exec($sql);
            
            // Now connect to the specific database
            $this->connect();
            
            return true;
        } catch (PDOException $e) {
            error_log("Database Creation Error: " . $e->getMessage());
            return false;
        }
    }
    
    public function createTables() {
        try {
            $sql = "
            -- Users Table (Base table for all system users)
            CREATE TABLE IF NOT EXISTS users (
                user_id INT PRIMARY KEY AUTO_INCREMENT,
                username VARCHAR(50) UNIQUE NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                first_name VARCHAR(50) NOT NULL,
                last_name VARCHAR(50) NOT NULL,
                phone VARCHAR(20),
                date_of_birth DATE,
                gender ENUM('Male', 'Female', 'Other'),
                profile_picture VARCHAR(255),
                user_type ENUM('student', 'lecturer', 'admin', 'class_captain', 'dean') NOT NULL,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            -- Departments Table
            CREATE TABLE IF NOT EXISTS departments (
                department_id INT PRIMARY KEY AUTO_INCREMENT,
                department_name VARCHAR(100) UNIQUE NOT NULL,
                department_code VARCHAR(10) UNIQUE NOT NULL,
                description TEXT,
                head_of_department INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (head_of_department) REFERENCES users(user_id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            -- Programs Table
            CREATE TABLE IF NOT EXISTS programs (
                program_id INT PRIMARY KEY AUTO_INCREMENT,
                program_name VARCHAR(100) NOT NULL,
                program_code VARCHAR(20) UNIQUE NOT NULL,
                department_id INT NOT NULL,
                duration_years INT DEFAULT 4,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (department_id) REFERENCES departments(department_id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            -- Students Table (Extends users)
            CREATE TABLE IF NOT EXISTS students (
                student_id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT UNIQUE NOT NULL,
                student_reg_number VARCHAR(20) UNIQUE NOT NULL,
                program_id INT NOT NULL,
                enrollment_year YEAR NOT NULL,
                current_semester INT DEFAULT 1,
                status ENUM('active', 'suspended', 'graduated', 'withdrawn') DEFAULT 'active',
                total_attendance_hours INT DEFAULT 0,
                warning_count INT DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
                FOREIGN KEY (program_id) REFERENCES programs(program_id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            -- Lecturers Table (Extends users)
            CREATE TABLE IF NOT EXISTS lecturers (
                lecturer_id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT UNIQUE NOT NULL,
                employee_id VARCHAR(20) UNIQUE NOT NULL,
                department_id INT NOT NULL,
                qualification VARCHAR(100),
                specialization TEXT,
                office_location VARCHAR(50),
                is_hod BOOLEAN DEFAULT FALSE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
                FOREIGN KEY (department_id) REFERENCES departments(department_id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            -- Courses Table
            CREATE TABLE IF NOT EXISTS courses (
                course_id INT PRIMARY KEY AUTO_INCREMENT,
                course_code VARCHAR(20) UNIQUE NOT NULL,
                course_name VARCHAR(100) NOT NULL,
                description TEXT,
                credits INT DEFAULT 3,
                department_id INT NOT NULL,
                lecturer_id INT,
                semester INT DEFAULT 1,
                academic_year YEAR,
                max_students INT DEFAULT 50,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (department_id) REFERENCES departments(department_id) ON DELETE CASCADE,
                FOREIGN KEY (lecturer_id) REFERENCES lecturers(lecturer_id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            -- Course Enrollment Table
            CREATE TABLE IF NOT EXISTS course_enrollments (
                enrollment_id INT PRIMARY KEY AUTO_INCREMENT,
                student_id INT NOT NULL,
                course_id INT NOT NULL,
                enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                enrollment_status ENUM('enrolled', 'dropped', 'completed') DEFAULT 'enrolled',
                final_grade DECIMAL(4,2),
                attendance_rate DECIMAL(5,2) DEFAULT 0.00,
                UNIQUE KEY unique_enrollment (student_id, course_id),
                FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
                FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            -- Warning System Tables
            CREATE TABLE IF NOT EXISTS warning_levels (
                level_id INT PRIMARY KEY AUTO_INCREMENT,
                level_name VARCHAR(50) NOT NULL,
                attendance_threshold DECIMAL(5,2) NOT NULL,
                description TEXT,
                action_required TEXT,
                is_active BOOLEAN DEFAULT TRUE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

            -- System Settings Table
            CREATE TABLE IF NOT EXISTS system_settings (
                setting_id INT PRIMARY KEY AUTO_INCREMENT,
                setting_key VARCHAR(100) UNIQUE NOT NULL,
                setting_value TEXT NOT NULL,
                setting_type ENUM('string', 'integer', 'boolean', 'json') DEFAULT 'string',
                description TEXT,
                updated_by INT,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (updated_by) REFERENCES users(user_id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ";
            
            $this->pdo->exec($sql);
            return true;
        } catch (PDOException $e) {
            error_log("Table Creation Error: " . $e->getMessage());
            return false;
        }
    }
    
    public function insertSampleData() {
        try {
            // Insert departments
            $departments = [
                ['Software Engineering', 'SE', 'Department of Software Engineering and Development'],
                ['Network and Security', 'NS', 'Department of Network Infrastructure and Cybersecurity'],
                ['Banking and Finance', 'BF', 'Department of Banking, Finance and Economics'],
                ['Marketing', 'MKT', 'Department of Marketing and Business Communications'],
                ['Accounting', 'ACC', 'Department of Accounting and Auditing'],
                ['Management', 'MGT', 'Department of Business Management and Leadership'],
                ['Insurance', 'INS', 'Department of Insurance and Risk Management']
            ];
            
            $stmt = $this->pdo->prepare("INSERT IGNORE INTO departments (department_name, department_code, description) VALUES (?, ?, ?)");
            foreach ($departments as $dept) {
                $stmt->execute($dept);
            }
            
            // Insert programs
            $programs = [
                ['Bachelor of Software Engineering', 'BSE-SE', 1],
                ['Bachelor of Network Security', 'BNS-NS', 2],
                ['Bachelor of Banking and Finance', 'BBF-BF', 3],
                ['Bachelor of Marketing', 'BMK-MKT', 4],
                ['Bachelor of Accounting', 'BAC-ACC', 5],
                ['Bachelor of Business Management', 'BBM-MGT', 6],
                ['Bachelor of Insurance', 'BIN-INS', 7]
            ];
            
            $stmt = $this->pdo->prepare("INSERT IGNORE INTO programs (program_name, program_code, department_id) VALUES (?, ?, ?)");
            foreach ($programs as $program) {
                $stmt->execute($program);
            }
            
            // Insert default admin user
            $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("INSERT IGNORE INTO users (username, email, password_hash, first_name, last_name, user_type) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute(['admin', 'admin@edutrack.com', $admin_password, 'System', 'Administrator', 'admin']);
            
            // Insert warning levels
            $warning_levels = [
                ['Level 1 - Warning', 85.00, 'First attendance warning', 'Student counseled and parents notified'],
                ['Level 2 - Serious Warning', 75.00, 'Second attendance warning', 'Academic probation and mandatory meetings'],
                ['Level 3 - Final Warning', 65.00, 'Final attendance warning', 'Suspension considered, dean meeting required'],
                ['Level 4 - Suspension', 50.00, 'Attendance below acceptable level', 'Immediate suspension for one semester'],
                ['Level 5 - Dismissal', 40.00, 'Chronic attendance issues', 'Permanent dismissal from program']
            ];
            
            $stmt = $this->pdo->prepare("INSERT IGNORE INTO warning_levels (level_name, attendance_threshold, description, action_required) VALUES (?, ?, ?, ?)");
            foreach ($warning_levels as $level) {
                $stmt->execute($level);
            }
            
            // Insert system settings
            $settings = [
                ['system_name', 'EduTrack Pro', 'Name of the student management system'],
                ['academic_year', '2023-2024', 'Current academic year'],
                ['attendance_threshold_warning', '85', 'Attendance percentage threshold for first warning'],
                ['attendance_threshold_suspension', '50', 'Attendance percentage threshold for suspension'],
                ['max_absent_days_consecutive', '5', 'Maximum consecutive absent days before warning'],
                ['semester', '1', 'Current academic semester'],
                ['grade_pass_percentage', '50', 'Minimum percentage required to pass a course']
            ];
            
            $stmt = $this->pdo->prepare("INSERT IGNORE INTO system_settings (setting_key, setting_value, description) VALUES (?, ?, ?)");
            foreach ($settings as $setting) {
                $stmt->execute($setting);
            }
            
            return true;
        } catch (PDOException $e) {
            error_log("Sample Data Insertion Error: " . $e->getMessage());
            return false;
        }
    }
    
    public function initializeDatabase() {
        $this->createDatabaseIfNotExists();
        $this->createTables();
        $this->insertSampleData();
    }
}

// Create database instance and connection
try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    // Uncomment the line below to automatically initialize database on first run
    // $database->initializeDatabase();
    
} catch (Exception $e) {
    die("Database initialization failed: " . $e->getMessage());
}

// Helper functions
function getSetting($key, $default = null) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : $default;
    } catch (PDOException $e) {
        error_log("Setting retrieval error: " . $e->getMessage());
        return $default;
    }
}

function updateSetting($key, $value) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        return $stmt->execute([$key, $value, $value]);
    } catch (PDOException $e) {
        error_log("Setting update error: " . $e->getMessage());
        return false;
    }
}

// Export the PDO connection for use in other files
return $pdo;
?>