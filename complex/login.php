<?php
session_start();
require_once 'db_connect.php';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_role'] = $user['user_type'];
            $_SESSION['user_email'] = $user['email'];
            
            // Redirect based on user role
            switch($user['user_type']) {
                case 'student':
                    header("Location: student_dashboard.php");
                    break;
                case 'lecturer':
                    header("Location: lecturer_dashboard.php");
                    break;
                case 'admin':
                    header("Location: admin_dashboard.php");
                    break;
                case 'class_captain':
                    header("Location: captain_dashboard.php");
                    break;
                case 'dean':
                    header("Location: dean_dashboard.php");
                    break;
                default:
                    header("Location: dashboard.php");
            }
            exit();
        } else {
            $login_error = "Invalid email or password";
        }
    } catch(PDOException $e) {
        $login_error = "Login failed: " . $e->getMessage();
    }
}

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $user_type = $_POST['user_type'];
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : null;
    $department = isset($_POST['department']) ? $_POST['department'] : null;
    
    // Validate inputs
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($user_type)) {
        $register_error = "All required fields must be filled";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $register_error = "Invalid email format";
    } elseif (strlen($password) < 6) {
        $register_error = "Password must be at least 6 characters long";
    } elseif (($user_type === 'student' || $user_type === 'lecturer') && empty($department)) {
        $register_error = "Department is required for students and lecturers";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $register_error = "Email already registered";
            } else {
                // Generate username from first name and last name
                $username = strtolower($first_name . '.' . $last_name);
                $base_username = $username;
                $counter = 1;
                
                // Ensure username is unique
                while (true) {
                    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
                    $stmt->execute([$username]);
                    if ($stmt->rowCount() === 0) {
                        break;
                    }
                    $username = $base_username . $counter;
                    $counter++;
                }
                
                // Hash password and insert user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, first_name, last_name, phone, user_type, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$username, $email, $hashed_password, $first_name, $last_name, $phone, $user_type]);
                
                $new_user_id = $pdo->lastInsertId();
                
                // Handle role-specific data insertion
                if ($user_type === 'student') {
                    // Generate student registration number
                    $current_year = date('Y');
                    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM students WHERE enrollment_year = ?");
                    $stmt->execute([$current_year]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    $student_count = $result['count'] + 1;
                    
                    $student_reg_number = 'STU-' . $current_year . '-' . str_pad($student_count, 4, '0', STR_PAD_LEFT);
                    
                    // Get department ID
                    $stmt = $pdo->prepare("SELECT department_id FROM departments WHERE department_name LIKE ?");
                    $stmt->execute(['%' . $department . '%']);
                    $dept_result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($dept_result) {
                        $department_id = $dept_result['department_id'];
                        
                        // Get first program in department
                        $stmt = $pdo->prepare("SELECT program_id FROM programs WHERE department_id = ? LIMIT 1");
                        $stmt->execute([$department_id]);
                        $program_result = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        if ($program_result) {
                            $program_id = $program_result['program_id'];
                            
                            $stmt = $pdo->prepare("INSERT INTO students (user_id, student_reg_number, program_id, enrollment_year) VALUES (?, ?, ?, ?)");
                            $stmt->execute([$new_user_id, $student_reg_number, $program_id, $current_year]);
                        }
                    }
                } elseif ($user_type === 'lecturer') {
                    // Generate employee ID
                    $current_year = date('Y');
                    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM lecturers");
                    $stmt->execute();
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    $lecturer_count = $result['count'] + 1;
                    
                    $employee_id = 'EMP-' . str_pad($lecturer_count, 3, '0', STR_PAD_LEFT);
                    
                    // Get department ID
                    $stmt = $pdo->prepare("SELECT department_id FROM departments WHERE department_name LIKE ?");
                    $stmt->execute(['%' . $department . '%']);
                    $dept_result = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($dept_result) {
                        $department_id = $dept_result['department_id'];
                        
                        $stmt = $pdo->prepare("INSERT INTO lecturers (user_id, employee_id, department_id) VALUES (?, ?, ?)");
                        $stmt->execute([$new_user_id, $employee_id, $department_id]);
                    }
                }
                
                $register_success = "Registration successful! You can now login.";
                
                // Clear form data
                $_POST = array();
            }
        } catch(PDOException $e) {
            $register_error = "Registration failed: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduTrack</title>
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --info: #4895ef;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        .auth-container {
            display: flex;
            width: 100%;
            max-width: 900px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.9) 0%, rgba(58, 12, 163, 0.9) 100%), url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,128C960,128,1056,192,1152,197.3C1248,203,1344,149,1392,122.7L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .auth-left h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .auth-left p {
            opacity: 0.9;
            margin-bottom: 2rem;
        }
        
        .features-list {
            list-style: none;
        }
        
        .features-list li {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }
        
        .features-list i {
            margin-right: 0.8rem;
            font-size: 1.2rem;
        }
        
        .auth-right {
            flex: 1;
            padding: 3rem;
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .auth-header h2 {
            color: var(--dark);
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .auth-header p {
            color: var(--gray);
        }
        
        .auth-tabs {
            display: flex;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }
        
        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 1rem;
            cursor: pointer;
            font-weight: 600;
            color: var(--gray);
            transition: all 0.3s;
        }
        
        .auth-tab.active {
            color: var(--primary);
            border-bottom: 3px solid var(--primary);
        }
        
        .auth-form {
            display: none;
        }
        
        .auth-form.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            outline: none;
        }
        
        .select-group {
            position: relative;
        }
        
        .select-group select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
        }
        
        .btn {
            width: 100%;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 1rem;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--gray);
        }
        
        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .department-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        
        .department-option {
            padding: 0.5rem;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .department-option:hover {
            border-color: var(--primary);
        }
        
        .department-option.selected {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .password-container {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
            }
            
            .auth-left {
                display: none;
            }
            
            .auth-right {
                padding: 2rem;
            }
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Password Strength Meter */
        .password-strength {
            margin-top: 0.5rem;
            height: 5px;
            border-radius: 5px;
            background-color: #e9ecef;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 5px;
        }
        
        .password-strength-text {
            font-size: 0.8rem;
            margin-top: 0.3rem;
            font-weight: 500;
        }
        
        .strength-weak {
            background-color: #f72585;
            width: 25%;
        }
        
        .strength-fair {
            background-color: #f8961e;
            width: 50%;
        }
        
        .strength-good {
            background-color: #4cc9f0;
            width: 75%;
        }
        
        .strength-strong {
            background-color: #38b000;
            width: 100%;
        }
        
        .text-weak { color: #f72585; }
        .text-fair { color: #f8961e; }
        .text-good { color: #4cc9f0; }
        .text-strong { color: #38b000; }
        
        .form-row {
            display: flex;
            gap: 1rem;
        }
        
        .form-row .form-group {
            flex: 1;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <h1>Welcome to EduTrack</h1>
            <p>Your comprehensive student attendance management system with advanced features for educational institutions.</p>
            <ul class="features-list">
                <li><i class="fas fa-check-circle"></i> Smart Attendance Tracking</li>
                <li><i class="fas fa-check-circle"></i> Automated Warning System</li>
                <li><i class="fas fa-check-circle"></i> Multi-Department Support</li>
                <li><i class="fas fa-check-circle"></i> Timetable Management</li>
                <li><i class="fas fa-check-circle"></i> Assignment & Quiz System</li>
            </ul>
        </div>
        <div class="auth-right">
            <div class="auth-header">
                <h2>Welcome Back</h2>
                <p>Sign in to access your account</p>
            </div>
            
            <div class="auth-tabs">
                <div class="auth-tab active" data-tab="login">Login</div>
                <div class="auth-tab" data-tab="register">Register</div>
            </div>
            
            <!-- Login Form -->
            <form class="auth-form active" id="login-form" method="POST">
                <?php if (isset($login_error)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($login_error); ?></div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="login-email">Email Address</label>
                    <input type="email" id="login-email" name="email" class="form-control" placeholder="Enter your email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <div class="password-container">
                        <input type="password" id="login-password" name="password" class="form-control" placeholder="Enter your password" required>
                        <span class="password-toggle" id="login-toggle">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                
                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <input type="checkbox" id="remember-me" name="remember">
                        <label for="remember-me">Remember me</label>
                    </div>
                    <a href="#" style="color: var(--primary); text-decoration: none;">Forgot Password?</a>
                </div>
                
                <button type="submit" name="login" class="btn btn-primary">Sign In</button>
                
                <div class="auth-footer">
                    <p>Don't have an account? <a href="#" id="switch-to-register">Sign Up</a></p>
                </div>
            </form>
            
            <!-- Registration Form -->
            <form class="auth-form" id="register-form" method="POST">
                <?php if (isset($register_error)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($register_error); ?></div>
                <?php endif; ?>
                <?php if (isset($register_success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($register_success); ?></div>
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="register-first-name">First Name</label>
                        <input type="text" id="register-first-name" name="first_name" class="form-control" placeholder="First Name" required value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label for="register-last-name">Last Name</label>
                        <input type="text" id="register-last-name" name="last_name" class="form-control" placeholder="Last Name" required value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="register-email">Email Address</label>
                    <input type="email" id="register-email" name="email" class="form-control" placeholder="Enter your email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="register-phone">Phone Number (Optional)</label>
                    <input type="tel" id="register-phone" name="phone" class="form-control" placeholder="Enter your phone number" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="register-password">Password</label>
                    <div class="password-container">
                        <input type="password" id="register-password" name="password" class="form-control" placeholder="Create a password" required>
                        <span class="password-toggle" id="register-toggle">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <div class="password-strength">
                        <div class="password-strength-bar" id="password-strength-bar"></div>
                    </div>
                    <div class="password-strength-text" id="password-strength-text">Password strength</div>
                </div>
                
                <div class="form-group">
                    <label for="register-role">Account Type</label>
                    <div class="select-group">
                        <select id="register-role" name="user_type" class="form-control" required>
                            <option value="">Select your role</option>
                            <option value="student" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'student') ? 'selected' : ''; ?>>Student</option>
                            <option value="lecturer" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'lecturer') ? 'selected' : ''; ?>>Lecturer</option>
                            <option value="admin" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'admin') ? 'selected' : ''; ?>>Administrator</option>
                            <option value="class_captain" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'class_captain') ? 'selected' : ''; ?>>Class Captain</option>
                            <option value="dean" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] === 'dean') ? 'selected' : ''; ?>>Dean</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group" id="department-group" style="display: none;">
                    <label>Department</label>
                    <div class="department-grid">
                        <div class="department-option" data-dept="Software Engineering">Software Engineering</div>
                        <div class="department-option" data-dept="Marketing">Marketing</div>
                        <div class="department-option" data-dept="Banking and Finance">Banking & Finance</div>
                        <div class="department-option" data-dept="Network and Security">Network & Security</div>
                        <div class="department-option" data-dept="Accounting">Accounting</div>
                        <div class="department-option" data-dept="Management">Management</div>
                        <div class="department-option" data-dept="Insurance">Insurance</div>
                    </div>
                    <input type="hidden" id="selected-department" name="department" value="<?php echo isset($_POST['department']) ? htmlspecialchars($_POST['department']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <input type="checkbox" id="agree-terms" name="agree_terms" required <?php echo (isset($_POST['agree_terms'])) ? 'checked' : ''; ?>>
                    <label for="agree-terms">I agree to the <a href="#" style="color: var(--primary);">Terms of Service</a> and <a href="#" style="color: var(--primary);">Privacy Policy</a></label>
                </div>
                
                <button type="submit" name="register" class="btn btn-primary">Create Account</button>
                
                <div class="auth-footer">
                    <p>Already have an account? <a href="#" id="switch-to-login">Sign In</a></p>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab switching functionality
            const tabs = document.querySelectorAll('.auth-tab');
            const forms = document.querySelectorAll('.auth-form');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabName = this.getAttribute('data-tab');
                    
                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show corresponding form
                    forms.forEach(form => {
                        form.classList.remove('active');
                        if (form.id === `${tabName}-form`) {
                            form.classList.add('active');
                        }
                    });
                });
            });
            
            // Switch between login and register forms
            document.getElementById('switch-to-register').addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector('.auth-tab[data-tab="register"]').click();
            });
            
            document.getElementById('switch-to-login').addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector('.auth-tab[data-tab="login"]').click();
            });
            
            // Password toggle functionality
            function setupPasswordToggle(toggleId, passwordId) {
                const toggle = document.getElementById(toggleId);
                const password = document.getElementById(passwordId);
                
                toggle.addEventListener('click', function() {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    
                    // Toggle eye icon
                    this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
                });
            }
            
            setupPasswordToggle('login-toggle', 'login-password');
            setupPasswordToggle('register-toggle', 'register-password');
            
            // Department selection
            const departmentOptions = document.querySelectorAll('.department-option');
            const departmentInput = document.getElementById('selected-department');
            const departmentGroup = document.getElementById('department-group');
            
            departmentOptions.forEach(option => {
                option.addEventListener('click', function() {
                    departmentOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    departmentInput.value = this.getAttribute('data-dept');
                });
            });
            
            // Show department selection based on role
            const roleSelect = document.getElementById('register-role');
            roleSelect.addEventListener('change', function() {
                if (this.value === 'student' || this.value === 'lecturer') {
                    departmentGroup.style.display = 'block';
                } else {
                    departmentGroup.style.display = 'none';
                    departmentInput.value = '';
                    departmentOptions.forEach(opt => opt.classList.remove('selected'));
                }
            });
            
            // Initialize department visibility based on current role selection
            if (roleSelect.value === 'student' || roleSelect.value === 'lecturer') {
                departmentGroup.style.display = 'block';
            }
            
            // Pre-select department if returning from failed registration
            const currentDept = departmentInput.value;
            if (currentDept) {
                departmentOptions.forEach(option => {
                    if (option.getAttribute('data-dept') === currentDept) {
                        option.classList.add('selected');
                    }
                });
            }
            
            // Password strength checker
            const passwordInput = document.getElementById('register-password');
            const strengthBar = document.getElementById('password-strength-bar');
            const strengthText = document.getElementById('password-strength-text');
            
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const strength = checkPasswordStrength(password);
                
                // Update strength bar
                strengthBar.className = 'password-strength-bar';
                strengthBar.classList.add(`strength-${strength.level}`);
                
                // Update strength text
                strengthText.textContent = strength.message;
                strengthText.className = 'password-strength-text';
                strengthText.classList.add(`text-${strength.level}`);
            });
            
            function checkPasswordStrength(password) {
                let score = 0;
                let message = '';
                let level = 'weak';
                
                if (!password) {
                    return { level: 'weak', message: 'Password strength' };
                }
                
                // Length check
                if (password.length >= 8) score += 1;
                if (password.length >= 12) score += 1;
                
                // Character variety checks
                if (/[a-z]/.test(password)) score += 1; // lowercase
                if (/[A-Z]/.test(password)) score += 1; // uppercase
                if (/[0-9]/.test(password)) score += 1; // numbers
                if (/[^a-zA-Z0-9]/.test(password)) score += 1; // special characters
                
                // Determine strength level
                if (score <= 2) {
                    level = 'weak';
                    message = 'Weak password';
                } else if (score <= 4) {
                    level = 'fair';
                    message = 'Fair password';
                } else if (score <= 6) {
                    level = 'good';
                    message = 'Good password';
                } else {
                    level = 'strong';
                    message = 'Strong password';
                }
                
                return { level, message };
            }
            
            // Form validation for registration
            const registerForm = document.getElementById('register-form');
            registerForm.addEventListener('submit', function(e) {
                const password = document.getElementById('register-password').value;
                const role = document.getElementById('register-role').value;
                const department = document.getElementById('selected-department').value;
                
                // Check password strength
                const strength = checkPasswordStrength(password);
                if (strength.level === 'weak' && password.length > 0) {
                    e.preventDefault();
                    alert('Please choose a stronger password. Your password is too weak.');
                    return false;
                }
                
                // Check department selection for students and lecturers
                if ((role === 'student' || role === 'lecturer') && !department) {
                    e.preventDefault();
                    alert('Please select a department.');
                    return false;
                }
            });
        });
    </script>
</body>
</html>