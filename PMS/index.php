<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            text-align: center;
            background: url('uploads/bk.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
    max-width: 550px;
    padding: 40px 30px;
    background: rgba(0, 0, 0, 0.5); /* Match dark parts of background */
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
    text-align: center;
    backdrop-filter: blur(6px); /* Glass blur effect */
    border: 1px solid rgba(255, 255, 255, 0.1);
}

        .welcome {
            font-size: 28px;
            font-weight: bold;
            background: linear-gradient(to right, #ff416c, #ff4b2b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }
        .btn-custom {
            display: block;
            width: 100%;
            margin: 10px 0;
            padding: 12px;
            font-size: 20px;
            text-transform: uppercase;
            font-weight: bold;
            text-decoration: none;
            border-radius: 50px;
            transition: 0.3s;
            letter-spacing: 1px;
        }
        .btn-login {
            background: #ff4b2b;
            color: white;
        }
        .btn-register {
            background: #00c6ff;
            color: white;
        }
        .btn-login:hover {
            background: #d43f1b;
            transform: scale(1.05);
        }
        .btn-register:hover {
            background: #0094cc;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="welcome">Welcome to Pharmacy Management</h2>
    <p>Manage medicines, orders, and users efficiently.</p>
    <a href="login.php" class="btn btn-custom btn-login"><i class="fas fa-sign-in-alt"></i> LOGIN</a>
    <a href="register.php" class="btn btn-custom btn-register"><i class="fas fa-user-plus"></i> REGISTER</a>
</div>


</body>
</html>
