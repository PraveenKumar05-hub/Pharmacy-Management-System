<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } elseif ($row['role'] == 'pharmacist') {
                header("Location: pharmacist_dashboard.php");
            } else {
                header("Location: customer_dashboard.php");
            }
            exit();
        } else {
            $error = "❌ Invalid password!";
        }
    } else {
        $error = "❌ User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pharmacy System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <style>
body {
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: white;
    background: url('uploads/bk.jpg') no-repeat center center fixed;
    background-size: cover;
    position: relative;
}

.login-container {
    max-width: 550px;
    padding: 40px 30px;
    background: rgba(0, 0, 0, 0.5); /* Match dark parts of background */
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
    text-align: center;
    backdrop-filter: blur(6px); /* Glass blur effect */
    border: 1px solid rgba(255, 255, 255, 0.1);
}

        h2 {
            background: linear-gradient(to right, #ff416c, #ff4b2b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }
        .input-group {
            margin-bottom: 15px;
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .btn-custom {
            display: inline-block;
            width: 100%;
            padding: 12px;
            font-size: 18px;
            text-transform: uppercase;
            font-weight: bold;
            border-radius: 50px;
            transition: 0.3s;
            background: #ff4b2b;
            color: white;
            border: none;
        }
        .btn-custom:hover {
            background: #d43f1b;
            transform: scale(1.05);
        }
        .error {
            color: #ff4b2b;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .forgot-password {
            display: block;
            margin-top: 10px;
            color: #00c6ff;
            text-decoration: none;
        }
        .forgot-password:hover {
            text-decoration: underline;
        }
        .register-link {
            margin-top: 10px;
        }
        .register-link a {
            color: #00c6ff;
            text-decoration: none;
            font-weight: bold;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>LOGIN</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    
    <form method="POST">
        <div class="input-group">
            <input type="email" name="email" placeholder="Enter Email" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>
        <button type="submit" class="btn-custom">Login</button>
    </form>

    <a href="forgot_password.php" class="forgot-password">Forgot Password?</a>
    <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>
</div>

</body>
</html>
