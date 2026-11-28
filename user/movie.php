<?php
include('../db/config.php');
session_start();
$user_id = $_SESSION['user_id'] ?? null;
$username = $_SESSION['name'] ?? 'Guest';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h2 style='color:red; text-align:center;'>Invalid movie ID</h2>";
    exit;
}

$movie_id = intval($_GET['id']);

// Fetch movie info
$stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$result = $stmt->get_result();
$movie = $result->fetch_assoc();
if (!$movie) {
    echo "<h2 style='color:red; text-align:center;'>Movie not found</h2>";
    exit;
}

// Check existing rating
$existing_rating = null;
if ($user_id) {
    $stmt = $conn->prepare("SELECT rating FROM ratings WHERE user_id = ? AND movie_id = ?");
    $stmt->bind_param("ii", $user_id, $movie_id);
    $stmt->execute();
    $stmt->bind_result($existing_rating);
    $stmt->fetch();
    $stmt->close();
}

// Handle rating
if ($user_id && $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['rate'])) {
    $rating = intval($_POST['rate']);
    if ($rating >= 1 && $rating <= 10) {
        if ($existing_rating !== null) {
            $stmt = $conn->prepare("UPDATE ratings SET rating = ? WHERE user_id = ? AND movie_id = ?");
            $stmt->bind_param("iii", $rating, $user_id, $movie_id);
        } else {
            $stmt = $conn->prepare("INSERT INTO ratings (user_id, movie_id, rating) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $user_id, $movie_id, $rating);
        }
        $stmt->execute();
        header("Location: movie.php?id=$movie_id");
        exit;
    }
}

// Watchlist check
$in_watchlist = false;
if ($user_id) {
    $stmt = $conn->prepare("SELECT id FROM watchlist WHERE user_id = ? AND movie_id = ?");
    $stmt->bind_param("ii", $user_id, $movie_id);
    $stmt->execute();
    $stmt->store_result();
    $in_watchlist = $stmt->num_rows > 0;
    $stmt->close();

    if (isset($_POST['add_watchlist']) && !$in_watchlist) {
        $stmt = $conn->prepare("INSERT INTO watchlist (user_id, movie_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $movie_id);
        $stmt->execute();
        header("Location: movie.php?id=$movie_id");
        exit;
    }
}

// ✅ Handle "Already Watched" button
$already_watched = false;
if ($user_id) {
    $stmt = $conn->prepare("SELECT id FROM watched_movies WHERE user_id = ? AND movie_id = ?");
    $stmt->bind_param("ii", $user_id, $movie_id);
    $stmt->execute();
    $stmt->store_result();
    $already_watched = $stmt->num_rows > 0;
    $stmt->close();

    if (isset($_POST['mark_watched']) && !$already_watched) {
        $stmt = $conn->prepare("INSERT INTO watched_movies (user_id, movie_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $movie_id);
        $stmt->execute();
        header("Location: movie.php?id=$movie_id");
        exit;
    }
}

// Average rating
$avg_stmt = $conn->prepare("SELECT AVG(rating) FROM ratings WHERE movie_id = ?");
$avg_stmt->bind_param("i", $movie_id);
$avg_stmt->execute();
$avg_stmt->bind_result($avg_rating);
$avg_stmt->fetch();
$avg_stmt->close();
$avg_rating = $avg_rating ? round($avg_rating, 1) : 'N/A';

// Similar movies
$similar_movies = [];
$genres = explode(',', $movie['genre']);
$genre_like = implode("|", array_map('trim', $genres));
$stmt = $conn->prepare("SELECT m.*, AVG(r.rating) as avg_rating 
    FROM movies m 
    LEFT JOIN ratings r ON m.id = r.movie_id 
    WHERE m.id != ? AND m.genre REGEXP ? 
    GROUP BY m.id 
    ORDER BY avg_rating DESC 
    LIMIT 6");
$stmt->bind_param("is", $movie_id, $genre_like);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $similar_movies[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($movie['title']) ?></title>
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
            max-width: 1200px;
            margin: auto;
            padding: 30px 20px;
        }
        .movie-card {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            background-color: #1f1f1f;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.8);
            border: 1px solid #333;
            margin-bottom: 40px;
        }
        .movie-card img {
            max-width: 300px;
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(229, 9, 20, 0.4);
        }
        .movie-details {
            flex: 1;
        }
        .movie-details h2 {
            font-size: 32px;
            margin-bottom: 15px;
            color: white;
            font-weight: bold;
        }
        .label {
            color: #e50914;
            font-weight: bold;
            font-size: 14px;
        }
        .movie-details p {
            margin-bottom: 12px;
            line-height: 1.6;
            color: #aaa;
        }
        form {
            margin: 20px 0;
        }
        form select, button {
            padding: 12px 15px;
            border-radius: 4px;
            border: 1px solid #333;
            margin-right: 10px;
            font-size: 14px;
            color: white;
            background-color: #2f2f2f;
            transition: all 0.3s;
        }
        form select {
            margin-bottom: 15px;
        }
        form select:focus {
            outline: none;
            border-color: #e50914;
        }
        form select option {
            background-color: #2f2f2f;
            color: white;
        }
        .btn-submit {
            background-color: #e50914;
            color: white;
            cursor: pointer;
            border: none !important;
            font-weight: bold;
        }
        .btn-submit:hover {
            background-color: #b20710;
        }
        .btn-submit:disabled {
            background-color: #333;
            cursor: not-allowed;
            opacity: 0.6;
        }
        .watchlist {
            margin-top: 15px;
        }
        .trailer {
            margin-top: 40px;
        }
        .trailer h3 {
            color: #e50914;
            margin-bottom: 20px;
            font-size: 20px;
        }
        .trailer iframe {
            width: 100%;
            height: 450px;
            border: none;
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(229, 9, 20, 0.3);
        }
        .similar {
            margin-top: 50px;
        }
        .similar h3 {
            color: #e50914;
            margin-bottom: 20px;
            font-size: 20px;
        }
        .movie-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .card {
            background: #1f1f1f;
            border-radius: 8px;
            padding: 10px;
            width: 180px;
            border: 1px solid #333;
            transition: all 0.3s;
        }
        .card:hover {
            border-color: #e50914;
            box-shadow: 0 8px 16px rgba(229, 9, 20, 0.4);
            transform: scale(1.05);
        }
        .card img {
            width: 100%;
            height: 270px;
            object-fit: cover;
            border-radius: 4px;
        }
        .card h4 {
            margin: 12px 0 5px 0;
            font-size: 15px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: white;
        }
        .card a {
            color: #e50914;
            text-decoration: none;
            font-weight: bold;
        }
        .card a:hover {
            color: #ff6b6b;
        }
        .card p {
            color: #ffcc00;
            font-size: 13px;
        }
        a.back-link {
            color: #e50914;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-top: 20px;
            transition: color 0.3s;
        }
        a.back-link:hover {
            color: #ff6b6b;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="movie-card">
        <img src="../assets/images/<?= htmlspecialchars($movie['image']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
        <div class="movie-details">
            <h2><?= htmlspecialchars($movie['title']) ?></h2>
            <p><span class="label">Genre:</span> <?= htmlspecialchars($movie['genre']) ?></p>
            <p><span class="label">Description:</span><br><?= nl2br(htmlspecialchars($movie['description'])) ?></p>
            <p><span class="label">Average Rating:</span> <?= $avg_rating ?>/10</p>
            
            <?php if ($user_id): ?>
                <form method="POST">
                    <label class="label">Your Rating:</label>
                    <select name="rate" required>
                        <option value="">Select</option>
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?= $i ?>" <?= $existing_rating == $i ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                    <button type="submit" class="btn-submit">Submit</button>
                </form>
                <?php if ($existing_rating): ?>
                    <p style="margin-top:10px; color: #ffcc00;">You rated this movie <?= $existing_rating ?>/10</p>
                <?php endif; ?>

                <div class="watchlist">
                    <form method="POST">
                        <button type="submit" name="add_watchlist" class="btn-submit" <?= $in_watchlist ? 'disabled' : '' ?>>
                            <?= $in_watchlist ? 'Added to Watchlist' : 'Add to Watchlist' ?>
                        </button>
                    </form>
                </div>

                <div class="watchlist" style="margin-top:10px;">
                    <form method="POST">
                        <button type="submit" name="mark_watched" class="btn-submit" <?= $already_watched ? 'disabled' : '' ?>>
                            <?= $already_watched ? 'Watched' : 'Mark as Watched' ?>
                        </button>
                    </form>
                </div>

            <?php else: ?>
                <p><a href="login.php" style="color:#00bfff;">Login</a> to rate, watch, or add to watchlist.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Trailer -->
    <div class="trailer">
        <h3>Watch Trailer</h3>
        <?php if (!empty($movie['trailer'])): ?>
            <iframe src="<?= htmlspecialchars($movie['trailer']) ?>" frameborder="0" allowfullscreen></iframe>
        <?php else: ?>
            <p>No trailer available</p>
        <?php endif; ?>
    </div>

    <!-- Similar Movies -->
    <?php if (!empty($similar_movies)): ?>
        <div class="similar">
            <h3>You May Also Like</h3>
            <div class="movie-grid">
                <?php foreach ($similar_movies as $sm): ?>
                    <div class="card">
                        <a href="movie.php?id=<?= $sm['id'] ?>">
                            <img src="../assets/images/<?= htmlspecialchars($sm['image']) ?>" alt="<?= htmlspecialchars($sm['title']) ?>">
                            <h4><?= htmlspecialchars($sm['title']) ?></h4>
                        </a>
                        <p style="color:#ffcc00;">★ <?= round($sm['avg_rating'], 1) ?>/10</p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
     <p><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</body>
</html>
