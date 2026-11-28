<?php
session_start();
include('../db/config.php');

$name = $email = $password = $genres = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $genres_array = $_POST['preferred_genres'] ?? [];
    $genres = implode(', ', $genres_array);

    if (strlen($password) < 5) {
        $error = "Password must be at least 5 characters.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, preferred_genres) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashed_password, $genres);

            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['name'] = $name;
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Signup failed. Try again.";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Signup</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background-color: #141414;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            padding: 40px;
            max-width: 500px;
            background-color: #1f1f1f;
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.8);
            border: 1px solid #333;
        }
        h2 {
            color: #e50914;
            margin-bottom: 30px;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: white;
            font-weight: 500;
        }
        input[type="text"], input[type="email"], input[type="password"] {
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
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: #e50914;
        }
        input[type="text"]::placeholder, input[type="email"]::placeholder, input[type="password"]::placeholder {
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
        .error {
            color: #ff6b6b;
            margin-bottom: 15px;
            background-color: #420a0a;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #e50914;
        }
        a {
            color: #e50914;
            text-decoration: none;
            transition: color 0.3s;
        }
        a:hover {
            color: #ff6b6b;
        }
        .genre-checkboxes {
            background-color: #2f2f2f;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #333;
        }
        .genre-option {
            display: block;
            color: white;
            font-size: 14px;
            margin-bottom: 10px;
            cursor: pointer;
        }
        .genre-option input {
            margin-right: 10px;
            cursor: pointer;
            accent-color: #e50914;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>User Signup</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password (min 5 characters):</label>
        <input type="password" name="password" required>

        <label>Preferred Genres:</label>
        <div class="genre-checkboxes">
            <?php
            $all_genres = ['Action', 'Horror', 'Thriller', 'Sci-Fi', 'Romance', 'Comedy', 'Drama'];
            foreach ($all_genres as $genre):
            ?>
                <label class="genre-option">
                    <input type="checkbox" name="preferred_genres[]" value="<?= $genre ?>"> <?= $genre ?>
                </label>
            <?php endforeach; ?>
        </div>

        <input type="submit" value="Sign Up">
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
