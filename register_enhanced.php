<?php
require_once 'includes/config.php';
require_once 'includes/database.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $agreeTerms = isset($_POST['agree_terms']) ? true : false;
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = 'Please fill in all required fields';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long';
    } elseif (strlen($username) > 50) {
        $error = 'Username must be less than 50 characters';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username can only contain letters, numbers, and underscores';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/', $password)) {
        $error = 'Password must contain at least one uppercase letter, one lowercase letter, and one number';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (!$agreeTerms) {
        $error = 'You must agree to the Terms of Service';
    } else {
        try {
            if (createUser($pdo, $username, $email, $password)) {
                $success = 'Account created successfully! You can now sign in.';
                // Clear form
                $username = $email = $firstName = $lastName = '';
            } else {
                $error = 'Failed to create account. Please try again.';
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Username or email already exists';
            } else {
                $error = 'An error occurred. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - YouTube Clone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
            padding: 20px;
        }
        
        .auth-card {
            background-color: #272727;
            padding: 40px;
            border-radius: 12px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .auth-header .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: bold;
            color: #ff0000;
            margin-bottom: 20px;
        }
        
        .auth-header .logo i {
            margin-right: 8px;
        }
        
        .auth-header h2 {
            color: #f1f1f1;
            margin-bottom: 8px;
            font-size: 24px;
        }
        
        .auth-header p {
            color: #aaaaaa;
            font-size: 14px;
        }
        
        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        
        .form-group {
            position: relative;
        }
        
        .form-group label {
            display: block;
            color: #f1f1f1;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #303030;
            background-color: #121212;
            color: #f1f1f1;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.2s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #3ea6ff;
            background-color: #1a1a1a;
        }
        
        .form-group input::placeholder {
            color: #606060;
        }
        
        .password-strength {
            margin-top: 6px;
            height: 4px;
            background-color: #303030;
            border-radius: 2px;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        
        .strength-weak { background-color: #ff4444; width: 33%; }
        .strength-medium { background-color: #ffaa00; width: 66%; }
        .strength-strong { background-color: #4caf50; width: 100%; }
        
        .form-hint {
            font-size: 12px;
            color: #666;
            margin-top: 4px;
        }
        
        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin: 16px 0;
        }
        
        .checkbox-group input[type="checkbox"] {
            margin-top: 2px;
            width: auto;
        }
        
        .checkbox-group label {
            color: #aaaaaa;
            font-size: 14px;
            line-height: 1.4;
            margin-bottom: 0;
        }
        
        .checkbox-group a {
            color: #3ea6ff;
            text-decoration: none;
        }
        
        .checkbox-group a:hover {
            text-decoration: underline;
        }
        
        .btn-primary {
            padding: 14px 24px;
            background-color: #3ea6ff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            transform: translateY(-1px);
        }
        
        .btn-primary:disabled {
            background-color: #555;
            cursor: not-allowed;
            transform: none;
        }
        
        .auth-divider {
            text-align: center;
            margin: 24px 0;
            position: relative;
        }
        
        .auth-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background-color: #303030;
        }
        
        .auth-divider span {
            background-color: #272727;
            padding: 0 16px;
            color: #aaaaaa;
            font-size: 14px;
        }
        
        .social-login {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .btn-social {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #303030;
            background-color: #121212;
            color: #f1f1f1;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
        }
        
        .btn-social:hover {
            background-color: #303030;
            transform: translateY(-1px);
        }
        
        .btn-google:hover {
            border-color: #4285f4;
            color: #4285f4;
        }
        
        .btn-facebook:hover {
            border-color: #1877f2;
            color: #1877f2;
        }
        
        .auth-footer {
            text-align: center;
            margin-top: 20px;
        }
        
        .auth-footer p {
            color: #aaaaaa;
            font-size: 14px;
        }
        
        .auth-footer a {
            color: #3ea6ff;
            text-decoration: none;
            font-weight: 500;
        }
        
        .auth-footer a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background-color: #ff4444;
            color: white;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .success-message {
            background-color: #4caf50;
            color: white;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .requirements {
            background-color: #1a1a1a;
            padding: 12px;
            border-radius: 6px;
            margin: 8px 0;
            font-size: 12px;
            color: #aaaaaa;
        }
        
        .requirements ul {
            margin: 8px 0;
            padding-left: 20px;
        }
        
        .requirements li {
            margin: 4px 0;
        }
        
        .requirements li.valid {
            color: #4caf50;
        }
        
        .requirements li.invalid {
            color: #ff4444;
        }
        
        @media (max-width: 600px) {
            .auth-card {
                padding: 30px 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .social-login {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo">
                    <i class="fab fa-youtube"></i>
                    <span>YouTube</span>
                </div>
                <h2>Create Account</h2>
                <p>Join the YouTube Clone community</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success); ?>
                    <br><br>
                    <a href="pages/login.php" style="color: white; text-decoration: underline;">Sign In Now</a>
                </div>
            <?php else: ?>
                <form method="POST" class="auth-form" id="registrationForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" 
                                   value="<?php echo htmlspecialchars($firstName); ?>"
                                   placeholder="John">
                        </div>
                        
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" 
                                   value="<?php echo htmlspecialchars($lastName); ?>"
                                   placeholder="Doe">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" required
                               value="<?php echo htmlspecialchars($username); ?>"
                               placeholder="johndoe123"
                               pattern="^[a-zA-Z0-9_]{3,50}$"
                               title="Username must be 3-50 characters, letters, numbers, and underscores only">
                        <div class="form-hint">Choose a unique username (3-50 characters)</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required
                               value="<?php echo htmlspecialchars($email); ?>"
                               placeholder="john@example.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" required
                               placeholder="Create a strong password"
                               oninput="checkPasswordStrength(this.value)">
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                        <div class="requirements">
                            <strong>Password must contain:</strong>
                            <ul id="passwordRequirements">
                                <li id="req-length">At least 8 characters</li>
                                <li id="req-uppercase">One uppercase letter</li>
                                <li id="req-lowercase">One lowercase letter</li>
                                <li id="req-number">One number</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required
                               placeholder="Re-enter your password">
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="agree_terms" name="agree_terms" required>
                        <label for="agree_terms">
                            I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn-primary" id="submitBtn">
                        <i class="fas fa-user-plus"></i>
                        Create Account
                    </button>
                </form>
                
                <div class="auth-divider">
                    <span>OR</span>
                </div>
                
                <div class="social-login">
                    <button type="button" class="btn-social btn-google">
                        <i class="fab fa-google"></i>
                        Google
                    </button>
                    <button type="button" class="btn-social btn-facebook">
                        <i class="fab fa-facebook-f"></i>
                        Facebook
                    </button>
                </div>
            <?php endif; ?>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="pages/login.php">Sign In</a></p>
            </div>
        </div>
    </div>

    <script>
        function checkPasswordStrength(password) {
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /\d/.test(password)
            };
            
            // Update requirement indicators
            document.getElementById('req-length').className = requirements.length ? 'valid' : 'invalid';
            document.getElementById('req-uppercase').className = requirements.uppercase ? 'valid' : 'invalid';
            document.getElementById('req-lowercase').className = requirements.lowercase ? 'valid' : 'invalid';
            document.getElementById('req-number').className = requirements.number ? 'valid' : 'invalid';
            
            // Update strength bar
            const strengthBar = document.getElementById('passwordStrengthBar');
            const validCount = Object.values(requirements).filter(Boolean).length;
            
            strengthBar.className = 'password-strength-bar';
            
            if (validCount <= 1) {
                strengthBar.classList.add('strength-weak');
            } else if (validCount <= 3) {
                strengthBar.classList.add('strength-medium');
            } else {
                strengthBar.classList.add('strength-strong');
            }
        }
        
        // Form validation
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            // Check password strength
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /\d/.test(password)
            };
            
            const validCount = Object.values(requirements).filter(Boolean).length;
            if (validCount < 4) {
                e.preventDefault();
                alert('Please meet all password requirements!');
                return false;
            }
        });
        
        // Real-time validation feedback
        document.getElementById('username').addEventListener('input', function(e) {
            const username = e.target.value;
            if (username.length > 0 && username.length < 3) {
                e.target.setCustomValidity('Username must be at least 3 characters');
            } else if (!/^[a-zA-Z0-9_]+$/.test(username)) {
                e.target.setCustomValidity('Username can only contain letters, numbers, and underscores');
            } else {
                e.target.setCustomValidity('');
            }
        });
    </script>
</body>
</html>
