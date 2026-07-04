<?php
/**
 * User Registration System
 * Gas Monitoring System - Registration Page
 * 
 * @package GasMonitoringSystem
 * @version 1.0.0
 */

require_once __DIR__ . '/config.php';
initSession();

if (isUserLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

// Initialize variables
$errorMessage = '';
$successMessage = '';
$formData = [];

/**
 * Validate registration input
 * 
 * @param array $data Form data
 * @return array Validation errors
 */
function validateRegistrationData($data) {
    $errors = [];
    
    // Username validation
    if (empty($data['username'])) {
        $errors[] = "Username is required.";
    } elseif (strlen($data['username']) < 3) {
        $errors[] = "Username must be at least 3 characters long.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $data['username'])) {
        $errors[] = "Username can only contain letters, numbers, and underscores.";
    }
    
    // Email validation
    if (empty($data['email'])) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    
    // Password validation
    if (empty($data['password'])) {
        $errors[] = "Password is required.";
    } elseif (strlen($data['password']) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }
    
    // Confirm password validation
    if (empty($data['confirm_password'])) {
        $errors[] = "Please confirm your password.";
    } elseif ($data['password'] !== $data['confirm_password']) {
        $errors[] = "Passwords do not match.";
    }
    
    return $errors;
}

/**
 * Check if username or email already exists
 * 
 * @param PDO $pdo Database connection
 * @param string $username Username to check
 * @param string $email Email to check
 * @return array Existing fields
 */
function checkExistingUser($pdo, $username, $email, $deviceId = '') {
    $existing = [];
    
    // Check username
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    if ($stmt->fetch()) {
        $existing[] = "Username already exists.";
    }
    
    // Check email
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        $existing[] = "Email address already registered.";
    }
    
    // Check device ID (each device can only be linked to one account)
    if ($deviceId !== '') {
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE device_id = :device_id LIMIT 1");
        $stmt->execute([':device_id' => $deviceId]);
        if ($stmt->fetch()) {
            $existing[] = "This device ID is already registered to another account. Leave it blank or use a different device ID.";
        }
    }
    
    return $existing;
}

/**
 * Register new user
 * 
 * @param PDO $pdo Database connection
 * @param array $data User data
 * @return bool Success status
 */
function registerUser($pdo, $data) {
    $passwordHash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
    
    $stmt = $pdo->prepare(
        "INSERT INTO users (username, email, password_hash, device_id, created_at) 
         VALUES (:username, :email, :password_hash, :device_id, NOW())"
    );
    
    return $stmt->execute([
        ':username' => $data['username'],
        ':email' => $data['email'],
        ':password_hash' => $passwordHash,
        ':device_id' => $data['device_id'] ?: null
    ]);
}

// Process registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Sanitize input data
        $formData = [
            'username' => trim($_POST['username'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? '',
            'device_id' => trim($_POST['device_id'] ?? '')
        ];
        
        // Validate input
        $validationErrors = validateRegistrationData($formData);
        
        if (!empty($validationErrors)) {
            $errorMessage = implode('<br>', $validationErrors);
        } else {
            $pdo = getDatabaseConnection();
            
            // Check for existing username or email
            $existingErrors = checkExistingUser($pdo, $formData['username'], $formData['email'], $formData['device_id']);
            
            if (!empty($existingErrors)) {
                $errorMessage = implode('<br>', $existingErrors);
            } else {
                // Register user
                if (registerUser($pdo, $formData)) {
                    $username = $formData['username']; // Store for logging
                    $successMessage = "Registration successful! You can now <a href='login.php' style='color: #22543d; font-weight: 600;'>login to your account</a>.";
                    error_log("New user registered: " . $username);
                    
                    // Redirect to login page after 2 seconds
                    header("refresh:2;url=login.php");
                    $formData = []; // Clear form data on success
                } else {
                    $errorMessage = "Registration failed. Please try again.";
                }
            }
        }
    } catch (PDOException $e) {
        if ($e->getCode() === '23000' && str_contains($e->getMessage(), 'device_id')) {
            $errorMessage = "This device ID is already registered to another account. Leave it blank or use a different device ID.";
        } elseif ($e->getCode() === '23000' && str_contains($e->getMessage(), 'username')) {
            $errorMessage = "Username already exists.";
        } elseif ($e->getCode() === '23000' && str_contains($e->getMessage(), 'email')) {
            $errorMessage = "Email address already registered.";
        } else {
            $errorMessage = "A system error occurred. Please contact support if the problem persists.";
        }
        error_log("Registration Error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gas Monitoring System - User Registration">
    <title>Register | Gas Monitoring System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .registration-container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 480px;
            padding: 40px;
        }
        
        .registration-header {
            text-align: center;
            margin-bottom: 32px;
        }
        
        .registration-header h1 {
            color: #1a202c;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .registration-header p {
            color: #718096;
            font-size: 14px;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .alert-error {
            background-color: #fee;
            color: #c53030;
            border: 1px solid #feb2b2;
        }
        
        .alert-success {
            background-color: #f0fff4;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            color: #2d3748;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .form-label .optional {
            color: #718096;
            font-weight: 400;
            font-size: 12px;
        }
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            font-size: 14px;
            border: 1px solid #cbd5e0;
            border-radius: 6px;
            transition: all 0.3s ease;
            outline: none;
        }
        
        .form-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-input.error {
            border-color: #fc8181;
        }
        
        .form-hint {
            font-size: 12px;
            color: #718096;
            margin-top: 4px;
        }
        
        .btn-register {
            width: 100%;
            padding: 12px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-top: 8px;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-register:active {
            transform: translateY(0);
        }
        
        .form-footer {
            margin-top: 24px;
            text-align: center;
        }
        
        .form-footer a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        
        .form-footer a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .divider {
            margin: 24px 0;
            text-align: center;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e2e8f0;
        }
        
        .divider span {
            position: relative;
            background: #ffffff;
            padding: 0 12px;
            color: #718096;
            font-size: 12px;
        }
        
        .password-strength {
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s ease, background-color 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="registration-container">
        <div class="registration-header">
            <h1>Create Account</h1>
            <p>Join the Gas Monitoring System</p>
        </div>
        
        <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-error" role="alert">
                <?php echo $errorMessage; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success" role="alert">
                <?php echo $successMessage; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="on">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="form-input" 
                    placeholder="Choose a unique username"
                    autocomplete="username"
                    required
                    value="<?php echo htmlspecialchars($formData['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                >
                <p class="form-hint">At least 3 characters, letters, numbers, and underscores only</p>
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-input" 
                    placeholder="you@example.com"
                    autocomplete="email"
                    required
                    value="<?php echo htmlspecialchars($formData['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-input" 
                    placeholder="Create a strong password"
                    autocomplete="new-password"
                    required
                >
                <p class="form-hint">Minimum 6 characters</p>
            </div>
            
            <div class="form-group">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    class="form-input" 
                    placeholder="Re-enter your password"
                    autocomplete="new-password"
                    required
                >
            </div>
            
            <div class="form-group">
                <label for="device_id" class="form-label">
                    Device ID <span class="optional">(Optional)</span>
                </label>
                <input 
                    type="text" 
                    id="device_id" 
                    name="device_id" 
                    class="form-input" 
                    placeholder="Enter your device ID if available"
                    value="<?php echo htmlspecialchars($formData['device_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                >
                <p class="form-hint">You can add this later in your account settings</p>
            </div>
            
            <button type="submit" class="btn-register">Create Account</button>
        </form>
        
        <div class="divider">
            <span>Already have an account?</span>
        </div>
        
        <div class="form-footer">
            <a href="login.php">Sign in to your account</a>
        </div>
    </div>
</body>
</html>