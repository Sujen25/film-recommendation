<?php
session_start();
include '../db/config.php';

$err = $success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (strlen($password) < 5) {
        $err = "Password must be at least 5 characters long.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $err = "Email already exists!";
        } else {
            // Insert admin
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hashed_password);
            if ($stmt->execute()) {
                $success = "Admin registered successfully. You can now <a href='login.php'>login</a>.";
            } else {
                $err = "Something went wrong. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Signup</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #141414 0%, #1a1a1a 50%, #0a0a0a 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 20px;
        }
        .signup-container {
            width: 100%;
            max-width: 450px;
            background-color: #1f1f1f;
            padding: 50px 40px;
            border-radius: 8px;
            box-shadow: 0 8px 32px rgba(229, 9, 20, 0.2), 0 0 20px rgba(0, 0, 0, 0.8);
            border: 1px solid #333;
            text-align: center;
        }
        h2 {
            margin-bottom: 10px;
            font-size: 32px;
            color: #e50914;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .subtitle {
            color: #aaa;
            font-size: 13px;
            margin-bottom: 30px;
            font-weight: 300;
        }
        form {
            margin-bottom: 20px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 16px;
            border: 1px solid #333;
            border-radius: 4px;
            background-color: #2f2f2f;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        input[type="text"]::placeholder,
        input[type="email"]::placeholder,
        input[type="password"]::placeholder {
            color: #999;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #e50914;
            box-shadow: 0 0 8px rgba(229, 9, 20, 0.3);
        }
        button[type="submit"] {
            width: 100%;
            background-color: #e50914;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 4px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(229, 9, 20, 0.3);
        }
        button[type="submit"]:hover {
            background-color: #b20710;
            box-shadow: 0 6px 20px rgba(229, 9, 20, 0.5);
            transform: translateY(-2px);
        }
        .error {
            background-color: #420a0a;
            padding: 12px 16px;
            border-radius: 4px;
            color: #ff8888;
            margin-bottom: 20px;
            border: 1px solid #e50914;
            font-size: 13px;
            font-weight: 500;
        }
        .success {
            background-color: #0a4a1a;
            padding: 12px 16px;
            border-radius: 4px;
            color: #88ff88;
            margin-bottom: 20px;
            border: 1px solid #00ff99;
            font-size: 13px;
            font-weight: 500;
        }
        .success a {
            color: #e50914;
            font-weight: 600;
        }
        a {
            display: block;
            margin-top: 16px;
            color: #e50914;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        a:hover {
            color: #ff6b6b;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Admin Signup</h2>
        <p class="subtitle">Create Your Admin Account</p>
        
        <?php if ($err): ?>
            <div class="error"><?= htmlspecialchars($err) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Enter your email" required>
            <input type="password" name="password" placeholder="Password (min 5 characters)" required>
            <button type="submit">Create Account</button>
        </form>

        <a href="login.php">Already have an account? Login here</a>
        <a href="../index.php">← Back to Home</a>
    </div>
</body>
</html>
