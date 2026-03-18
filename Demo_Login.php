<?php
session_start();

$maxAttempts = 3;
$lockoutDuration = 60; // 5 minutes in seconds

// Initialize error message variable
$errorMsg = "";
$successMsg = "";

if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $rememberMe = isset($_POST["remember"]) ? true : false;

    require_once "Demo_DBConnection.php";

    // Check if user is locked out
    if (isset($_SESSION['last_attempt_time']) && isset($_SESSION['attempts'])) {
        if ($_SESSION['attempts'] >= $maxAttempts) {
            $timeSinceLastAttempt = time() - $_SESSION['last_attempt_time'];
            if ($timeSinceLastAttempt < $lockoutDuration) {
                $remainingTime = $lockoutDuration - $timeSinceLastAttempt;
                $minutes = floor($remainingTime / 60);
                $seconds = $remainingTime % 60;
                $errorMsg = "Too many login attempts. Please try again in " . $minutes . " min " . $seconds . " sec.";
            } else {
                // Reset attempts after lockout period
                unset($_SESSION['attempts']);
                unset($_SESSION['last_attempt_time']);
            }
        }
    }

    // Only proceed if not locked out
    if (empty($errorMsg)) {
        // Use prepared statements to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM register WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user["Password"])) {
                // Successful login
                $_SESSION["loggedin"] = true;
                $_SESSION["id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                // Set role for admin check (stored in "role" column in database)
                $_SESSION["role"] = isset($user["role"]) ? $user["role"] : "student";
                // Handle remember me
                if ($rememberMe) {
                    $token = bin2hex(random_bytes(16));
                    $expiry = time() + (30 * 24 * 60 * 60); // 30 days

                    // Store token in database (you would need a remember_tokens table)
                    // This is a simplified example
                    setcookie("remember_token", $token, $expiry, "/", "", true, true);
                }

                // Reset login attempts on successful login
                unset($_SESSION['attempts']);
                unset($_SESSION['last_attempt_time']);

                // Redirect to profile page
                header("Location: /CommunityHub/Logged/profile.php");
                exit();
            } else {
                $errorMsg = "Invalid password. Please try again.";
                incrementLoginAttempts();
            }
        } else {
            $errorMsg = "Email not found. Please check your email or register.";
            incrementLoginAttempts();
        }
    }
}

// Function to increment login attempts
function incrementLoginAttempts()
{
    if (!isset($_SESSION['attempts'])) {
        $_SESSION['attempts'] = 1;
    } else {
        $_SESSION['attempts']++;
    }
    $_SESSION['last_attempt_time'] = time();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="/CommunityHub/photos/Lagro_High_School_logo.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <title>Login - Lagro High School</title>
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Main content area - adjusted to work with header and footer */
        .main-content {
            min-height: 100vh;
            background-image: url(/CommunityHub/photos/lagrobg4.jpg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 80px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Login Container */
        .login-container {
            width: 100%;
            max-width: 450px;
            margin: 40px auto;
            animation: fadeIn 0.5s ease-in-out;
            position: relative;
            z-index: 10;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Login Card */
        .login-card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            padding: 30px;
        }

        /* Login Header */
        .login-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo {
            width: 100px;
            height: auto;
            margin-bottom: 15px;
        }

        .login-header h1 {
            color: #123524;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #666;
            font-size: 16px;
        }

        /* Alert Messages */
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            animation: slideIn 0.3s ease-in-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-error {
            background-color: #ffebee;
            color: #d32f2f;
            border-left: 4px solid #d32f2f;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }

        .alert-icon {
            margin-right: 10px;
            font-size: 18px;
        }

        /* Form Styles */
        .login-form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        .input-group {
            position: relative;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .input-group input:focus {
            border-color: #348c51;
            box-shadow: 0 0 0 2px rgba(52, 140, 81, 0.2);
            outline: none;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            font-size: 16px;
        }

        .toggle-password:hover {
            color: #348c51;
        }

        /* Form Options */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-right: 8px;
        }

        .forgot-password {
            color: #348c51;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .forgot-password:hover {
            color: #123524;
            text-decoration: underline;
        }

        /* Login Button */
        .login-button {
            background: linear-gradient(90deg, #348c51 0%, #123524 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(18, 53, 36, 0.3);
        }

        .login-button:active {
            transform: translateY(0);
        }

        /* Register Link */
        .register-link {
            text-align: center;
            margin-bottom: 15px;
            color: #666;
        }

        .register-link a {
            color: #348c51;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .register-link a:hover {
            color: #123524;
            text-decoration: underline;
        }

        /* Home Link */
        .home-link {
            text-align: center;
        }

        .home-link a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .home-link a:hover {
            color: #348c51;
        }

        /* Responsive Styles */
        @media (max-width: 576px) {
            .login-card {
                padding: 20px;
            }

            .login-header h1 {
                font-size: 24px;
            }

            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .login-button {
                padding: 12px;
            }
        }

        /* Input Error Styles */
        .input-error {
            color: #d32f2f;
            font-size: 12px;
            margin-top: 5px;
            animation: fadeIn 0.3s ease-in-out;
        }

        .input-error-border {
            border-color: #d32f2f !important;
        }


        /* Add a subtle animation for form inputs */
        .input-group input {
            transition: transform 0.2s, border-color 0.3s, box-shadow 0.3s;
        }

        .input-group input:focus {
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <?php include "includes/header.php" ?>
    <?php include "includes/loading.php" ?>

    <div class="main-content">
        <div class="login-container">
            <div class="login-card">
                <div class="login-header">
                    <img src="/CommunityHub/photos/Lagro_High_School_logo.png" alt="Lagro High School Logo" class="logo">
                    <h1>Welcome Back</h1>
                    <p>Please login to your account</p>
                </div>

                <?php if (!empty($errorMsg)): ?>
                    <div class="alert alert-error">
                        <span class="alert-icon">⚠️</span>
                        <?php echo $errorMsg; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($successMsg)): ?>
                    <div class="alert alert-success">
                        <span class="alert-icon">✓</span>
                        <?php echo $successMsg; ?>
                    </div>
                <?php endif; ?>

                <form action="Demo_Login.php" method="post" class="login-form">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-group">
                            <input type="email" id="email" name="email" placeholder="Enter your email" autocomplete="off" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                            <button type="button" id="togglePassword" class="toggle-password" aria-label="Toggle password visibility">
                                <i class="fa-solid fa-eye eye-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Remember me</label>
                        </div>
                        <a href="forgot-password.php" class="forgot-password">Forgot password?</a>
                    </div>

                    <button type="submit" name="login" class="login-button">Login</button>

                    <div class="register-link">
                        Don't have an account? <a href="Demo_Registration.php">Register</a>
                    </div>

                    <div class="home-link">
                        <a href="Demo_Index.php">Back to Home</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    
    <?php include "includes/footer.php" ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password visibility toggle
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = togglePassword ? togglePassword.querySelector('.eye-icon') : null;

            if (togglePassword && passwordInput && eyeIcon) {
                togglePassword.addEventListener('click', function() {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

                    // Toggle Font Awesome classes
                    if (isPassword) {
                        eyeIcon.classList.remove('fa-eye');
                        eyeIcon.classList.add('fa-eye-slash');
                    } else {
                        eyeIcon.classList.remove('fa-eye-slash');
                        eyeIcon.classList.add('fa-eye');
                    }
                });
            }

            // Form validation
            const loginForm = document.querySelector('.login-form');

            if (loginForm) {
                loginForm.addEventListener('submit', function(event) {
                    const emailInput = document.getElementById('email');
                    const passwordInput = document.getElementById('password');
                    let isValid = true;

                    // Simple email validation
                    if (emailInput && !isValidEmail(emailInput.value)) {
                        showInputError(emailInput, 'Please enter a valid email address');
                        isValid = false;
                    } else if (emailInput) {
                        removeInputError(emailInput);
                    }

                    // Password validation (not empty)
                    if (passwordInput && passwordInput.value.trim() === '') {
                        showInputError(passwordInput, 'Password cannot be empty');
                        isValid = false;
                    } else if (passwordInput) {
                        removeInputError(passwordInput);
                    }

                    if (!isValid) {
                        event.preventDefault();
                    }
                });
            }

            // Input focus effects
            const inputs = document.querySelectorAll('.input-group input');

            inputs.forEach(input => {
                // Add focus class to parent when input is focused
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('input-focused');
                });

                // Remove focus class when input loses focus
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('input-focused');
                });
            });

            // Helper functions
            function isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            function showInputError(input, message) {
                // Remove any existing error
                removeInputError(input);

                // Create error element
                const errorElement = document.createElement('div');
                errorElement.className = 'input-error';
                errorElement.textContent = message;

                // Add error class to input
                input.classList.add('input-error-border');

                // Insert error after input group
                input.parentElement.parentElement.appendChild(errorElement);
            }

            function removeInputError(input) {
                // Remove error class from input
                input.classList.remove('input-error-border');

                // Remove error message if it exists
                const errorElement = input.parentElement.parentElement.querySelector('.input-error');
                if (errorElement) {
                    errorElement.remove();
                }
            }

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');

            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';

                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 300);
                }, 5000);
            });
        });
    </script>
</body>

</html>