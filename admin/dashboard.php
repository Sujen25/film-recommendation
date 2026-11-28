<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sujen Movies</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            min-height: 100vh;
            background-color: #141414;
            color: white;
        }
        .sidebar {
            width: 250px;
            background-color: #1f1f1f;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            border-right: 2px solid #e50914;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 15px 25px;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 14px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #e50914;
            color: white;
            padding-left: 35px;
        }
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #000;
            padding: 15px 30px;
            border-bottom: 2px solid #e50914;
        }
        .navbar h2 {
            color: #e50914;
            font-size: 22px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .navbar .profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .navbar .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #e50914;
        }
        .navbar .logout-btn {
            background-color: #e50914;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 700;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }
        .navbar .logout-btn:hover {
            background-color: #b20710;
            transform: translateY(-2px);
        }
        .content {
            padding: 40px;
        }
        .content h2 {
            color: #e50914;
            margin-bottom: 20px;
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .content p {
            color: #aaa;
            font-size: 15px;
            line-height: 1.6;
        }
        @media (max-width: 768px) {
            .sidebar { display: none; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="manage_movies.php">Movies</a>
        <a href="manage_users.php">Manage Users</a>
        <a href="user_ratings.php">Users' Ratings</a>
        <a href="add_movie.php"> Add Movie </a>

    </div>

    <div class="main">
        <div class="navbar">
            <h2>Sujen Movies Admin</h2>
            <div class="profile">
                <img src="https://via.placeholder.com/35" alt="Admin">
                <span style="margin-right: 20px;">Admin</span>
                <form method="POST" action="logout.php">
                    <button class="logout-btn" type="submit">Logout</button>
                </form>
            </div>
        </div>
        <div class="content">
            <h2>Welcome to Admin Dashboard</h2>
            <p>Select an option from the sidebar to manage the system.</p>
        </div>
    </div>
</body>
</html>

