<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Strong password validation
    if (strlen($password) < 8 || !preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $error = "❌ Password must be at least 8 characters long and include at least one uppercase letter and one number.";
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Prevent duplicate email registration
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "❌ Email is already registered!";
        } else {
            // Ensure users cannot manually set "admin" role
            if ($role !== 'customer' && $role !== 'pharmacist') {
                $role = 'customer'; // Default to customer if tampered
            }

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $passwordHash, $role);

            if ($stmt->execute()) {
                echo "<script>alert('✅ Registration successful! Please login.'); window.location.href='login.php';</script>";
                exit();
            } else {
                $error = "❌ Error: " . $stmt->error;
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
    <title>Register - Pharmacy System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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

        .register-container {
            max-width: 550px;
            padding: 40px 30px;
            background: rgba(0, 0, 0, 0.5); /* Match dark background style */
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
        }

        input, select {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    border-radius: 5px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    appearance: none; /* optional: removes native arrow for full styling */
}

select option {
    background-color: #000; /* dark background for dropdown */
    color: white;           /* white text for visibility */
}



        input::placeholder,
        select::placeholder {
            color: rgba(255, 255, 255, 0.7); /* Slightly lighter placeholder text */
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 50px;
            transition: 0.3s;
            font-weight: bold;
        }

        .btn:hover {
            background: #218838;
            transform: scale(1.05);
        }

        .error {
            color: #ff4b2b;
            font-weight: bold;
            margin-bottom: 15px;
        }

        a {
            color: #00c6ff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>REGISTER</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    
    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password (8+ chars, 1 uppercase, 1 number)" required>
        <select name="role">
            <option value="customer">Customer</option>
            <option value="pharmacist">Pharmacist</option>
        </select>
        <button type="submit" class="btn">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>
