<?php
session_start();

// Destroy all session variables
session_destroy();

// Display success message and redirect
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged Out</title>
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
            padding: 40px;
            border-radius: 5px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        
        .success-icon {
            font-size: 60px;
            margin-bottom: 20px;
            color: #28a745;
        }
        
        h2 {
            color: #28a745;
            margin-bottom: 15px;
            font-size: 24px;
        }
        
        .message {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 25px;
            border: 1px solid #c3e6cb;
        }
        
        .redirect-msg {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
        }
    </style>
    <meta http-equiv="refresh" content="2;url=login-form.php">
</head>
<body>
    <div class="container">
        <div class="success-icon">✓</div>
        <h2>Logged Out Successfully!</h2>
        
        <div class="message">
            You have been logged out successfully.
        </div>
        
        <div class="redirect-msg">
            Redirecting to login page in 2 seconds...
        </div>
    </div>
</body>
</html>
