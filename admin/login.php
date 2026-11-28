<?php
session_start();
include('../db/config.php');

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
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
        }
        .login-container {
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
        input[type="email"]::placeholder,
        input[type="password"]::placeholder {
            color: #999;
        }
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
        .divider {
            color: #555;
            margin: 20px 0;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <p class="subtitle">Manage Your Film Recommendation System</p>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="email" name="email" placeholder="Enter your email" required>
            <input type="password" name="password" placeholder="Enter your password" required>
            <button type="submit">Login</button>
        </form>

        <div class="divider">OR</div>

        <a href="./signup.php">Don't have an account? Admin Signup</a>
        <a href="../index.php">← Back to Home</a>
    </div>
</body>
</html>
