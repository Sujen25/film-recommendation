<?php
session_start();
include('../db/config.php');

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            header("Location: dashboard.php");
            exit;
        } else {
            $msg = "❌ Invalid email or password.";
        }
    } else {
        $msg = "❌ Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background-color: #141414;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-container {
            max-width: 400px;
            padding: 40px;
            background-color: #1f1f1f;
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.8);
            border: 1px solid #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #e50914;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #333;
            background-color: #333;
            color: white;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #e50914;
        }
        input[type="email"]::placeholder,
        input[type="password"]::placeholder {
            color: #999;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #e50914;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #b20710;
        }
        .msg {
            text-align: center;
            margin-top: 15px;
            padding: 12px;
            border-radius: 4px;
        }
        .error {
            background-color: #420a0a;
            color: #ff8888;
            border: 1px solid #e50914;
        }
        a {
            color: #e50914;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            transition: color 0.3s;
        }
        a:hover {
            color: #ff6b6b;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>User Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>

        <?php if ($msg): ?>
            <div class="msg error"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <a href="signup.php">Don't have an account? Sign up</a>
        <a href="index.php">← Back to Home</a>
    </div>
</body>
</html>
