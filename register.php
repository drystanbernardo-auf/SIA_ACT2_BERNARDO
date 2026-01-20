<?php
require 'db.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $passwd = $_POST['passwd'];
    $confirm_passwd = $_POST['confirm_passwd'] ?? '';
    
    // Validation
    if (empty($fullname) || empty($email) || empty($username) || empty($passwd)) {
        $message = 'All fields are required.';
        $message_type = 'error';
    } elseif (strlen($passwd) < 6) {
        $message = 'Password must be at least 6 characters long.';
        $message_type = 'error';
    } elseif ($passwd !== $confirm_passwd) {
        $message = 'Passwords do not match.';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $message_type = 'error';
    } else {
        try {
            $password_hash = password_hash($passwd, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (fullname, email, username, passwd) VALUES (?, ?, ?, ?)");
            $stmt->execute([$fullname, $email, $username, $password_hash]);
            
            error_log("REGISTRATION_SUCCESS: User $username registered.");
            $message = 'Registration successful! Redirecting to login...';
            $message_type = 'success';
            
            // Redirect after 2 seconds
            header("refresh:2;url=login-form.php");
        } catch (PDOException $e) {
            error_log("REGISTRATION_FAILED: " . $e->getMessage());
            if (strpos($e->getMessage(), 'Duplicate') !== false) {
                $message = 'Username or Email already exists.';
            } else {
                $message = 'An error occurred during registration. Please try again.';
            }
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .container {
            background: white;
            padding: 30px;
            border-radius: 5px;
            width: 100%;
            max-width: 350px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        
        .message {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        input:focus {
            outline: none;
            border-color: #0066cc;
        }
        
        button {
            padding: 10px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }
        
        button:hover {
            background-color: #0052a3;
        }
        
        .login-link {
            text-align: center;
            margin-top: 15px;
            color: #666;
            font-size: 14px;
        }
        
        .login-link a {
            color: #0066cc;
            text-decoration: none;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($message_type !== 'success'): ?>
        <form action="register.php" method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="passwd" placeholder="Password" required>
            <input type="password" name="confirm_passwd" placeholder="Confirm Password" required>
            <button type="submit">Register</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login-form.php">Login</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>