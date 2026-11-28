<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include('../db/config.php');

// Handle password update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_password'])) {
    $user_id = $_POST['user_id'];
    $new_password = $_POST['new_password'];

    if (strlen($new_password) < 5) {
        $msg = "Password must be at least 5 characters.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $user_id);
        $stmt->execute();
        $msg = "Password updated.";
    }
}

// Handle delete user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id = $id");
    header("Location: manage_users.php");
    exit;
}

$users = $conn->query("SELECT id, name, email, preferred_genres FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #141414;
            color: white;
            padding: 40px 20px;
            min-height: 100vh;
        }
        h2 {
            color: #e50914;
            margin-bottom: 20px;
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .message-box {
            padding: 12px 16px;
            background-color: #0a4a1a;
            color: #88ff88;
            border: 1px solid #00ff99;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        table {
            width: 100%;
            background-color: #1f1f1f;
            border-collapse: collapse;
            margin-top: 30px;
            border: 1px solid #333;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #333;
            font-size: 13px;
        }
        th {
            background-color: #1f1f1f;
            color: #e50914;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        tr:hover {
            background-color: #2f2f2f;
        }
        input[type="password"] {
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid #333;
            background-color: #2f2f2f;
            color: white;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s;
        }
        input[type="password"]:focus {
            outline: none;
            border-color: #e50914;
        }
        button {
            background-color: #e50914;
            color: white;
            padding: 8px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            text-transform: uppercase;
        }
        button:hover {
            background-color: #b20710;
            transform: translateY(-2px);
        }
        .delete-btn {
            background-color: #b20710;
        }
        .delete-btn:hover {
            background-color: #8a0508;
        }
        a {
            color: #e50914;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        a:hover {
            color: #ff6b6b;
        }
    </style>
</head>
<body>
    <h2>Manage Users</h2>
    <?php if (!empty($msg)) echo "<p style='color: yellow;'>$msg</p>"; ?>

    <table>
        <thead>
            <tr>
                <th>S.No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Preferred Genres</th>
                <th>Change Password</th>
                <th>Delete User</th>
            </tr>
        </thead>
        <tbody>
            <?php $sn = 1; while ($row = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= $sn++ ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['preferred_genres']) ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                            <input type="password" name="new_password" placeholder="New password" required>
                            <button type="submit" name="update_password">Update</button>
                        </form>
                    </td>
                    <td>
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure to delete this user?')">
                            <button class="delete-btn">Delete</button>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <p><a href="dashboard.php" style="color: #00bfff;">← Back to Dashboard</a></p>
</body>
</html>
