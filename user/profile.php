<?php
session_start();
include('../db/config.php');

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit;
}

// Handle updates
$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update'])) {
    $new_name = trim($_POST['name']);
    $new_genres = implode(', ', $_POST['preferred_genres']);
    if (strlen($new_name) > 0 && strlen($new_genres) > 0) {
        $stmt = $conn->prepare("UPDATE users SET name = ?, preferred_genres = ? WHERE id = ?");
        $stmt->bind_param("ssi", $new_name, $new_genres, $user_id);
        $stmt->execute();
        $_SESSION['name'] = $new_name;
        $msg = "Profile updated successfully!";
    } else {
        $msg = "Name and genres cannot be empty.";
    }
}

// Get user data
$stmt = $conn->prepare("SELECT name, preferred_genres FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $preferred_genres);
$stmt->fetch();
$stmt->close();

// Ratings
$rating_count = 0;
$genres_watched = [];
$ratings = [];

$stmt = $conn->prepare("SELECT r.rating, m.title, m.genre, m.image, m.id FROM ratings r JOIN movies m ON r.movie_id = m.id WHERE r.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $rating_count++;
    $ratings[] = $row;
    foreach (explode(',', $row['genre']) as $g) {
        $genres_watched[trim($g)] = true;
    }
}
$stmt->close();

// Watchlist
$watchlist = [];
$stmt = $conn->prepare("SELECT m.id, m.title, m.image FROM watchlist w JOIN movies m ON w.movie_id = m.id WHERE w.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$watchlist_result = $stmt->get_result();
while ($row = $watchlist_result->fetch_assoc()) {
    $watchlist[] = $row;
}
$stmt->close();

// Watched Movies
$watched_movies = [];
$stmt = $conn->prepare("SELECT m.id, m.title, m.image FROM watched_movies w JOIN movies m ON w.movie_id = m.id WHERE w.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$watched_result = $stmt->get_result();
while ($row = $watched_result->fetch_assoc()) {
    $watched_movies[] = $row;
}
$stmt->close();

// Genre stats
$user_genres = array_map('trim', explode(',', $preferred_genres));
$watched_percentage = count($user_genres) > 0 ? round((count(array_intersect($user_genres, array_keys($genres_watched))) / count($user_genres)) * 100) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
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
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 960px;
            margin: auto;
            padding: 40px 20px;
        }
        h2 {
            color: #e50914;
            margin-bottom: 20px;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        h3 {
            color: #e50914;
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 18px;
        }
        label {
            display: block;
            margin: 15px 0 8px 0;
            color: white;
            font-weight: 500;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #333;
            background-color: #2f2f2f;
            color: white;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, textarea:focus {
            outline: none;
            border-color: #e50914;
        }
        input[type="submit"] {
            padding: 12px 25px;
            background-color: #e50914;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #b20710;
        }
        .movie-card {
            background-color: #1f1f1f;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 20px;
            border: 1px solid #333;
            transition: transform 0.3s;
        }
        .movie-card:hover {
            transform: translateX(5px);
            border-color: #e50914;
        }
        .movie-card img {
            width: 100px;
            height: 150px;
            object-fit: cover;
            border-radius: 4px;
        }
        .movie-card h4 {
            color: white;
            font-size: 16px;
            margin-bottom: 8px;
        }
        .movie-card p {
            color: #aaa;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .remove-btn {
            padding: 8px 12px;
            background-color: #e50914;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        .remove-btn:hover {
            background-color: #b20710;
        }
        a {
            color: #e50914;
            text-decoration: none;
            transition: color 0.3s;
            font-weight: bold;
            display: inline-block;
            margin-top: 20px;
        }
        a:hover {
            color: #ff6b6b;
        }
        .success {
            color: #00ff99;
            background-color: #0a4a1a;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #00ff99;
        }
        #genreDropdown {
            width: 100%;
            padding: 12px 15px;
            border-radius: 4px;
            background-color: #2f2f2f;
            color: white;
            border: 1px solid #333;
            cursor: pointer;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        #genreDropdown:focus {
            outline: none;
            border-color: #e50914;
        }
        #genreDropdown option {
            background-color: #2f2f2f;
            color: white;
            padding: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>👤 My Profile</h2>

    <?php if (!empty($msg)): ?>
        <p class="success"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Your Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>

        <label>Preferred Genres:</label>
        <select id="genreDropdown" name="preferred_genres[]" multiple size="1" required>
            <?php
            $all_genres = ['Action', 'Horror', 'Thriller', 'Sci-Fi', 'Romance', 'Comedy', 'Drama'];
            $user_selected = array_map('trim', explode(',', $preferred_genres));
            foreach ($all_genres as $genre):
                $selected = in_array($genre, $user_selected) ? 'selected' : '';
            ?>
                <option value="<?= $genre ?>" <?= $selected ?>><?= $genre ?></option>
            <?php endforeach; ?>
        </select>

        <script>
            const dropdown = document.getElementById('genreDropdown');
            let expanded = false;
            dropdown.addEventListener('click', function () {
                dropdown.setAttribute('size', expanded ? '1' : '7');
                expanded = !expanded;
            });
            dropdown.addEventListener('blur', function () {
                dropdown.setAttribute('size', '1');
                expanded = false;
            });
        </script>

        <style>
            #genreDropdown {
                width: 100%;
                padding: 10px;
                border-radius: 6px;
                background-color: #132c4e;
                color: white;
                border: none;
                cursor: pointer;
                font-size: 16px;
            }
            #genreDropdown option {
                padding: 8px;
            }
        </style>

        <input type="submit" name="update" value="Update Profile">
    </form>

    <h3>🎯 Stats</h3>
    <p><strong>Movies Rated:</strong> <?= $rating_count ?></p>
    <p><strong>Genres Watched:</strong> <?= count($genres_watched) ?></p>
    <p><strong>Genres Watched (as % of preferred):</strong> <?= $watched_percentage ?>%</p>

    <h3>⭐ Rated Movies</h3>
    <?php foreach ($ratings as $rate): ?>
        <div class="movie-card">
            <img src="../assets/images/<?= htmlspecialchars($rate['image']) ?>" alt="<?= htmlspecialchars($rate['title']) ?>">
            <div>
                <a href="movie.php?id=<?= $rate['id'] ?>"><h4><?= htmlspecialchars($rate['title']) ?></h4></a>
                <p>Rating Given: <?= $rate['rating'] ?>/10</p>
                <p>Genres: <?= htmlspecialchars($rate['genre']) ?></p>
            </div>
        </div>
    <?php endforeach; ?>

    <h3>🎬 Watchlist</h3>
    <?php foreach ($watchlist as $movie): ?>
        <div class="movie-card">
            <img src="../assets/images/<?= htmlspecialchars($movie['image']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
            <div>
                <a href="movie.php?id=<?= $movie['id'] ?>"><h4><?= htmlspecialchars($movie['title']) ?></h4></a>
                <form method="POST" action="remove_watchlist.php">
                    <input type="hidden" name="movie_id" value="<?= $movie['id'] ?>">
                    <button type="submit" class="remove-btn">Remove</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <h3>✅ Watched Movies</h3>
    <?php foreach ($watched_movies as $movie): ?>
        <div class="movie-card">
            <img src="../assets/images/<?= htmlspecialchars($movie['image']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
            <div>
                <a href="movie.php?id=<?= $movie['id'] ?>"><h4><?= htmlspecialchars($movie['title']) ?></h4></a>
            </div>
        </div>
    <?php endforeach; ?>

    <p><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</body>
</html>
