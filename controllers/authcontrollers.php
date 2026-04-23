<?php
// authController.php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function login($email, $password) {
    global $pdo;

    try {
        // Check if user is temporarily blocked
        list($isBlocked, $remainingTime) = isUserBlocked($email);
        if ($isBlocked) {
            $minutes = ceil($remainingTime / 60);
            $seconds = $remainingTime % 60;
            return "Too many failed attempts. Please try again in " . 
                   ($minutes > 0 ? $minutes . " minute(s) " : "") . 
                   ($seconds > 0 ? $seconds . " second(s)" : "");
        }

        // Sanitize inputs
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        
        // Query to find user by email
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Reset login attempts on successful login
            resetLoginAttempts($email);
            
            // Set session with user data
            initializeSecureSession($user);
            
            // Set login success flag
            $_SESSION['login_success'] = true;
            
            // Redirect based on role
            redirectToDashboard($user['role_id']);
        } else {
            // Increment failed login attempts
            incrementLoginAttempts($email);
            return "Invalid email or password.";
        }
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        return "An error occurred during login. Please try again.";
    }
}

function isUserBlocked($email) {
    if (!isset($_SESSION['login_attempts'][$email])) {
        return [false, 0];
    }

    $attempts = $_SESSION['login_attempts'][$email]['attempts'];
    $remainingTime = getRemainingLockoutTime($email);

    if ($attempts >= MAX_LOGIN_ATTEMPTS && $remainingTime > 0) {
        return [true, $remainingTime];
    }

    if ($remainingTime <= 0) {
        resetLoginAttempts($email);
        return [false, 0];
    }

    return [false, 0];
}

function incrementLoginAttempts($email) {
    if (!isset($_SESSION['login_attempts'][$email])) {
        $_SESSION['login_attempts'][$email] = [
            'attempts' => 0,
            'last_attempt' => time()
        ];
    }

    $_SESSION['login_attempts'][$email]['attempts']++;
    $_SESSION['login_attempts'][$email]['last_attempt'] = time();
}

function resetLoginAttempts($email) {
    if (isset($_SESSION['login_attempts'][$email])) {
        unset($_SESSION['login_attempts'][$email]);
    }
}

function initializeSecureSession($user) {
    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);
    
    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role_id'] = $user['role_id'];
    $_SESSION['gambar'] = $user['gambar'];
    
    // Set additional security measures
    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
    $_SESSION['last_activity'] = time();
}

function redirectToDashboard($role_id) {
    // Base path for redirects
    $base_path = '';
    
    // Validate role_id
    $role_id = filter_var($role_id, FILTER_VALIDATE_INT);
    
    switch ($role_id) {
        case 1: // Superadmin
            header("Location: $base_path/views/superadmin/index.php");
            break;
        case 2: // Manager
            header("Location: $base_path/views/manager/index.php");
            break;
        case 3: // Karyawan
            header("Location: $base_path/views/karyawan/index.php");
            break;
        case 4: // Guest
            header("Location: $base_path/views/guest/index.php");
            break;
        default:
            header("Location: $base_path/views/login/auth-login.php");
            break;
    }
    exit;
}

function logout() {
    // Clear all session variables
    $_SESSION = array();

    // Destroy the session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    // Destroy the session
    session_destroy();

    // Redirect to login page
    header("Location: /views/login/auth-login.php");
    exit;
}

// Function to check if user is authenticated
function isAuthenticated() {
    if (!isset($_SESSION['user_id']) || 
        !isset($_SESSION['ip_address']) || 
        !isset($_SESSION['user_agent'])) {
        return false;
    }

    // Verify IP address and user agent haven't changed
    if ($_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR'] ||
        $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
        logout();
        return false;
    }

    // Check for session timeout (30 minutes)
    if (time() - $_SESSION['last_activity'] > 1800) {
        logout();
        return false;
    }

    // Update last activity time
    $_SESSION['last_activity'] = time();
    return true;
}

// Function to check if user has required role
function hasRole($required_role_id) {
    return isset($_SESSION['role_id']) && $_SESSION['role_id'] === $required_role_id;
}

// Constants for login attempts
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 300); // 5 minutes in seconds

// Function to get remaining lockout time
function getRemainingLockoutTime($email) {
    if (!isset($_SESSION['login_attempts'][$email])) {
        return 0;
    }
    
    $lastAttempt = $_SESSION['login_attempts'][$email]['last_attempt'];
    $remainingTime = ($lastAttempt + LOGIN_TIMEOUT) - time();
    
    return max(0, $remainingTime);
}

/**
 * Handle forgot password request
 * @param string $email
 * @return string Success or error message
 */
function forgotPassword($email) {
    global $pdo;

    // Sanitize email
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    try {
        // Check if user exists
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return "Email address not found.";
        }

        // Generate a random token
        $token = bin2hex(random_bytes(16));
        $expiry = time() + 3600; // Token valid for 1 hour

        // Store token and expiry in session for simplicity
        $_SESSION['password_reset'] = [
            'email' => $email,
            'token' => $token,
            'expiry' => $expiry
        ];

        // Prepare reset link (assuming auth-reset.php will handle reset)
        $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/views/login/auth-reset.php?token=" . $token;

        // Send email with reset link (assuming mail function configured)
        $subject = "Password Reset Request";
        $message = "Hello " . $user['username'] . ",\n\n";
        $message .= "To reset your password, please click the link below or copy and paste it into your browser:\n";
        $message .= $resetLink . "\n\n";
        $message .= "This link will expire in 1 hour.\n\n";
        $message .= "If you did not request a password reset, please ignore this email.\n\n";
        $message .= "Regards,\nYour Website Team";

        $headers = "From: no-reply@yourwebsite.com\r\n";

        if (mail($email, $subject, $message, $headers)) {
            return "An email with password reset instructions has been sent to your email address.";
        } else {
            return "Failed to send password reset email. Please try again later.";
        }
    } catch (Exception $e) {
        error_log("Forgot password error: " . $e->getMessage());
        return "An error occurred. Please try again.";
    }
}
