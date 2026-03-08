<?php
// 1. Start the session so we can store user data
session_start();

// Include the database connection
require_once '../config/database.php';

$error = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        try {
            // 2. Fetch user from database using PDO
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // 3. Verify the user exists AND the password is correct
            if ($user && password_verify($password, $user['password'])) {
                
                // 4. Set Session Variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name']; 

                // 5. Redirect based on role
                if ($user['role'] === 'admin') {
                    header("Location: ../index.php");
                } else {
                    header("Location: ../index.php");
                }
                exit(); 
                
            } else {
                $error = "Invalid email or password.";
            }
        } catch (PDOException $e) {
            $error = "Login error: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TARIAN_Bus</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6; /* Matching the main theme background */
            display: flex; /* This helps center things */
            justify-content: center; /* Center horizontally */
            align-items: center; /* Center vertically */
            height: 100vh; /* Make it take up the full screen height */
            margin: 0;
        }

        .login-box {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1); /* Soft drop shadow */
            width: 100%;
            max-width: 400px; /* Makes the box wider but not too wide */
            border-top: 5px solid #0059b3; /* Nice blue accent line on top */
        }

        .login-box h2 {
            text-align: center;
            color: #004080;
            margin-bottom: 25px;
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Keeps padding inside the width */
            font-size: 16px; /* Bigger text */
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #0059b3;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #0073e6; /* Lighter blue on hover */
        }

        .error {
            color: #cc0000;
            background-color: #ffe6e6;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            border: 1px solid #ffcccc;
        }

        .links {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .links a {
            color: #0059b3;
            text-decoration: none;
            font-weight: bold;
        }

        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>🚌 TARCbus</h2>
        
        <?php if (!empty($error)): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <button type="submit">Log In</button>
        </form>
        
        <div class="links">
            Don't have an account? <a href="register.php">Register here</a>.
        </div>
    </div>

</body>
</html>