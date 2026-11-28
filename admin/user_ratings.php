<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include('../db/config.php');

// Get all ratings with user and movie info
$query = "SELECT r.id, u.name, u.preferred_genres, m.title, r.rating 
          FROM ratings r
          JOIN users u ON r.user_id = u.id
          JOIN movies m ON r.movie_id = m.id
          ORDER BY u.name, m.title";

$ratings = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Ratings</title>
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
        }
        .container {
            margin-left: 250px;
            padding: 30px;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100%;
            background-color: #1f1f1f;
            padding-top: 20px;
            border-right: 2px solid #e50914;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #e50914;
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 13px;
        }
        .sidebar a.active,
        .sidebar a:hover {
            background-color: #e50914;
            padding-left: 30px;
        }
        .topbar {
            background-color: #000;
            padding: 15px 20px;
            position: fixed;
            left: 250px;
            right: 0;
            top: 0;
            height: 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #e50914;
        }
        .topbar img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            margin-right: 10px;
            border: 2px solid #e50914;
        }
        .topbar a {
            background-color: #e50914;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
        }
        .topbar a:hover {
            background-color: #b20710;
        }
        table {
            width: 100%;
            margin-top: 80px;
            border-collapse: collapse;
            background-color: #1f1f1f;
            border: 1px solid #333;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #333;
            font-size: 13px;
        }
        th {
            background-color: #1f1f1f;
            color: #e50914;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: sticky;
            top: 60px;
        }
        tr:hover {
            background-color: #2f2f2f;
        }
        .rating {
            color: #ffcc00;
            font-weight: bold;
        }
        h2 {
            color: #e50914;
            font-size: 26px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🎬 Admin Panel</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_movies.php">Movies</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="user_ratings.php" class="active">Users' Ratings</a>
    <a href="add_movie.php">Add Movie</a>
</div>

<div class="topbar">
    <div style="display:flex; align-items:center;">
        <img src="https://via.placeholder.com/35" alt="Admin">
        <span>Admin</span>
    </div>
    <a href="logout.php" style="background-color: #00bfff; color: white; padding: 8px 16px; border-radius: 4px; text-decoration: none;">Logout</a>
</div>

<div class="container">
    <h2>User Ratings</h2>
    
    <?php if ($ratings->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Preferred Genres</th>
                    <th>Movie</th>
                    <th>Rating</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $ratings->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['preferred_genres']) ?></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td class="rating"><?= htmlspecialchars($row['rating']) ?>/5</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No ratings found in the database.</p>
    <?php endif; ?>
</div>

</body>
</html>