<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include('../db/config.php');
$result = $conn->query("SELECT * FROM movies");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Movies</title>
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
            top: 0; left: 0;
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

        .sidebar a.active, .sidebar a:hover {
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
            background-color: #2f2f2f;
            border-bottom: 1px solid #333;
            text-align: center;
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
            background-color: #3f3f3f;
        }

        .btn {
            padding: 8px 14px;
            background-color: #e50914;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            text-transform: uppercase;
        }

        .btn:hover {
            background-color: #b20710;
            transform: translateY(-2px);
        }

        .poster {
            max-width: 80px;
            border-radius: 4px;
            border: 2px solid #e50914;
        }

        iframe {
            width: 160px;
            height: 90px;
            border-radius: 4px;
            border: 1px solid #333;
        }

        .action-btns form {
            display: inline-block;
        }

        .topbar a.btn {
            background-color: #e50914;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
        }

        .topbar a.btn:hover {
            background-color: #b20710;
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
    <a href="manage_movies.php" class="active">Movies</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="user_ratings.php">Users' Ratings</a>
    <a href="add_movie.php">Add Movie</a>
</div>

<div class="topbar">
    <div style="display:flex; align-items:center;">
        <img src="https://via.placeholder.com/40" alt="Admin">
        <span>Super Admin</span>
    </div>
    <a href="../logout.php" class="btn">Logout</a>
</div>

<div class="container">
    <h2>Manage Movies</h2>

    <table>
        <thead>
            <tr>
                <th>S.No.</th>
                <th>Movie</th>
                <th>Poster</th>
                <th>Trailer</th>
                <th>Genre</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $sn = 1; while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $sn++ ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><img class="poster" src="../assets/images/<?= htmlspecialchars($row['image']) ?>" alt="Poster"></td>
                <td>
                    <?php if (!empty($row['trailer_url'])): ?>
                        <iframe src="<?= htmlspecialchars($row['trailer_url']) ?>" allowfullscreen></iframe>
                    <?php else: ?>
                        No trailer
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['genre']) ?></td>
                <td class="action-btns">
                    <a href="edit_movie.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
                    <form method="POST" action="delete_movie.php" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <a href="delete_movie.php?id=<?= $row['id'] ?>" class="btn">Delete</a>

                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
