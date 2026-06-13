<?php
require_once './config/db.php';
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard_p.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($email) || empty($password)) {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
        $message = "Password must be at least 8 characters long and contain at least one uppercase letter, one number, and one special character.";
    } else {
        $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $message = "Username or email already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $password);

            if ($stmt->execute()) {
                header("Location: login.php?signup=success");
                exit();
            } else {
                $message = "An error occurred. Please try again.";
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Finance Tracker - Signup</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #000000;
            --primary-hover: #333333;
            --bg: #f9fafb;
            --text-main: #111827;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --input-bg: #f3f4f6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-main);
            padding: 20px;
        }

        .auth-container {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 3rem 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            border: 1px solid rgba(0,0,0,0.05);
            animation: slideUp 0.5s ease-out forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .auth-header img {
            width: 48px;
            height: 48px;
            margin-bottom: 1rem;
        }

        .auth-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }

        .auth-header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.25rem;
            background: var(--input-bg);
            border: 1px solid transparent;
            border-radius: 12px;
            font-size: 1rem;
            color: var(--text-main);
            transition: all 0.2s ease;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .form-input:focus {
            outline: none;
            background: #ffffff;
            border-color: #d1d5db;
            box-shadow: 0 0 0 4px rgba(0, 0, 0, 0.05);
        }

        .password-toggle {
            position: absolute;
            right: 1.25rem;
            top: 20%;
            transform: translateY(-50%);
            color: #9ca3af;
            cursor: pointer;
            transition: color 0.2s;
        }

        .password-toggle:hover {
            color: var(--text-muted);
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 0.5rem;
        }

        .btn-submit:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .auth-footer {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.95rem;
            color: var(--text-muted);
        }

        .auth-footer a {
            color: var(--text-main);
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            text-align: center;
        }

        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* Spinner CSS */
        .spinner {
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top: 2px solid #fff;
            width: 20px;
            height: 20px;
            animation: spin 0.8s linear infinite;
            display: none;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .password-requirements {
            margin-top: 8px;
            font-size: 0.85rem;
            color: var(--text-muted);
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-left: 4px;
            text-align: left;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s ease;
        }

        .requirement i {
            font-size: 0.75rem;
        }

        .requirement.valid {
            color: #15803d;
        }

        .requirement.valid i {
            color: #15803d;
        }

        .requirement.invalid {
            color: #b91c1c;
        }

        .requirement.invalid i {
            color: #b91c1c;
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <div class="auth-header">
            <a href="index.php">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path>
                    <path d="M12 6v2"></path>
                    <path d="M12 16v2"></path>
                </svg>
            </a>
            <h1>Create Account</h1>
            <p>Join us today to manage your finances.</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-error"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="signup.php" method="POST" id="authForm">
            <div class="form-group">
                <input class="form-input" type="text" name="username" placeholder="Username" required>
            </div>

            <div class="form-group">
                <input class="form-input" type="email" name="email" placeholder="Email" required>
            </div>
            
            <div class="form-group">
                <input type="password" class="form-input" id="password" name="password" placeholder="Password" required>
                <i class="fa-solid fa-eye password-toggle" id="togglePassword"></i>
                <div class="password-requirements" id="passwordRequirements">
                    <div class="requirement" id="req-length"><i class="fa-solid fa-circle-dot"></i> Minimum 8 characters</div>
                    <div class="requirement" id="req-uppercase"><i class="fa-solid fa-circle-dot"></i> At least one uppercase letter</div>
                    <div class="requirement" id="req-number"><i class="fa-solid fa-circle-dot"></i> At least one number</div>
                    <div class="requirement" id="req-special"><i class="fa-solid fa-circle-dot"></i> At least one special character</div>
                </div>
            </div>

            <input type="hidden" name="submit" value="Sign Up">
            <button type="submit" class="btn-submit" id="submitBtn">
                <span class="btn-text">Sign Up</span>
                <div class="spinner" id="btnSpinner"></div>
            </button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="login.php">Sign in</a>
        </div>
    </div>

    <script>
        // Remove alert messages on page refresh
        if (window.performance && window.performance.getEntriesByType) {
            const navs = window.performance.getEntriesByType("navigation");
            if (navs.length > 0 && navs[0].type === "reload") {
                document.querySelectorAll('.alert').forEach(el => el.remove());
            }
        }

        // Internal JS for password toggle
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        
        if (togglePassword) {
            togglePassword.addEventListener('click', function () {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                if (type === 'password') {
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye');
                } else {
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash');
                }
            });
        }

        // Live password validation
        const reqLength = document.getElementById('req-length');
        const reqUppercase = document.getElementById('req-uppercase');
        const reqNumber = document.getElementById('req-number');
        const reqSpecial = document.getElementById('req-special');

        function validateCriterion(el, isValid) {
            const icon = el.querySelector('i');
            if (isValid) {
                el.classList.add('valid');
                el.classList.remove('invalid');
                icon.className = 'fa-solid fa-circle-check';
            } else {
                el.classList.remove('valid');
                if (password.value.length > 0) {
                    el.classList.add('invalid');
                    icon.className = 'fa-solid fa-circle-xmark';
                } else {
                    el.classList.remove('invalid');
                    icon.className = 'fa-solid fa-circle-dot';
                }
            }
        }

        password.addEventListener('input', function() {
            const val = this.value;
            validateCriterion(reqLength, val.length >= 8);
            validateCriterion(reqUppercase, /[A-Z]/.test(val));
            validateCriterion(reqNumber, /[0-9]/.test(val));
            validateCriterion(reqSpecial, /[^A-Za-z0-9]/.test(val));
        });

        // Internal JS for loading spinner
        const form = document.getElementById('authForm');
        const btn = document.getElementById('submitBtn');
        const btnText = document.querySelector('.btn-text');
        const spinner = document.getElementById('btnSpinner');

        form.addEventListener('submit', function(e) {
            const val = password.value;
            const isStrong = val.length >= 8 && /[A-Z]/.test(val) && /[0-9]/.test(val) && /[^A-Za-z0-9]/.test(val);
            if (!isStrong) {
                e.preventDefault();
                alert('Please satisfy all password strength requirements.');
                return;
            }
            btn.disabled = true;
            btnText.style.display = 'none';
            spinner.style.display = 'block';
        });
    </script>
</body>
</html>
