<?php
session_start();
include('../db/config.php');

$user_id = $_SESSION['user_id'] ?? null;
$search = $_GET['search'] ?? '';

// TMDb API Key
$tmdb_api_key = "3d504b1da73b2544faf121f774d89473";

// Function to fetch TMDb data
function fetch_tmdb($url) {
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Accept: application/json']
    ]);
    $response = curl_exec($curl);
    curl_close($curl);
    return json_decode($response, true);
}

// TMDb URLs
$trending_url = "https://api.themoviedb.org/3/trending/movie/day?api_key=$tmdb_api_key";
$upcoming_url = "https://api.themoviedb.org/3/movie/upcoming?api_key=$tmdb_api_key&region=US";

// Fetch data
$trending_movies = fetch_tmdb($trending_url)['results'] ?? [];
$upcoming_movies = fetch_tmdb($upcoming_url)['results'] ?? [];

// Get preferred genres
$stmt = $conn->prepare("SELECT preferred_genres FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($preferred_genres);
$stmt->fetch();
$stmt->close();

$preferred_genres_array = array_map('trim', explode(',', $preferred_genres));

// Get watched movie IDs
$watched_ids = [];
$stmt = $conn->prepare("SELECT movie_id FROM watched_movies WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $watched_ids[] = $row['movie_id'];
}
$stmt->close();

// Get average ratings
$ratings = [];
$rating_result = $conn->query("SELECT movie_id, AVG(rating) as avg_rating FROM ratings GROUP BY movie_id");
while ($r = $rating_result->fetch_assoc()) {
    $ratings[$r['movie_id']] = round($r['avg_rating'], 1);
}

// Get all movies grouped by genre
if ($search) {
    $search_param = "%$search%";
    $stmt = $conn->prepare("SELECT * FROM movies WHERE title LIKE ? ORDER BY genre, title");
    $stmt->bind_param("s", $search_param);
} else {
    $stmt = $conn->prepare("SELECT * FROM movies ORDER BY genre, title");
}
$stmt->execute();
$result = $stmt->get_result();

$movies_by_genre = [];
while ($row = $result->fetch_assoc()) {
    $genres = explode(',', $row['genre']);
    foreach ($genres as $genre) {
        $genre = trim($genre);
        $movies_by_genre[$genre][] = $row;
    }
}
$stmt->close();

// Recommendations
$recommended_movies = [];
$shown_ids = [];

if (!empty($preferred_genres_array)) {
    // Collaborative
    $placeholders = implode(' OR ', array_fill(0, count($preferred_genres_array), 'u.preferred_genres LIKE ?'));
    $sql = "SELECT m.*, AVG(r.rating) as avg_rating, 'Collaborative-Based' AS source
            FROM ratings r
            JOIN movies m ON r.movie_id = m.id
            JOIN users u ON r.user_id = u.id
            WHERE ($placeholders) AND r.rating >= 7 AND u.id != ?
            GROUP BY m.id
            ORDER BY avg_rating DESC
            LIMIT 10";

    $stmt = $conn->prepare($sql);
    $types = str_repeat('s', count($preferred_genres_array)) . 'i';
    $params = array_map(fn($g) => "%$g%", $preferred_genres_array);
    $params[] = $user_id;
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        if (!in_array($row['id'], $watched_ids)) {
            $recommended_movies[] = $row;
            $shown_ids[] = $row['id'];
        }
    }
    $stmt->close();

    // Content-Based (fallback)
    $placeholders = implode(' OR ', array_fill(0, count($preferred_genres_array), 'genre LIKE ?'));
    $exclude_watched = !empty($watched_ids) ? 'AND m.id NOT IN (' . implode(',', array_fill(0, count($watched_ids), '?')) . ')' : '';
    $exclude_shown = !empty($shown_ids) ? 'AND m.id NOT IN (' . implode(',', array_fill(0, count($shown_ids), '?')) . ')' : '';

    $sql2 = "SELECT m.*, IFNULL(AVG(r.rating), 0) as avg_rating, 'Content-Based' AS source
             FROM movies m
             LEFT JOIN ratings r ON m.id = r.movie_id
             WHERE ($placeholders) $exclude_watched $exclude_shown
             GROUP BY m.id
             ORDER BY avg_rating DESC
             LIMIT 10";

    $stmt2 = $conn->prepare($sql2);
    $types2 = str_repeat('s', count($preferred_genres_array)) . str_repeat('i', count($watched_ids) + count($shown_ids));
    $params2 = array_merge($preferred_genres_array, $watched_ids, $shown_ids);
    $stmt2->bind_param($types2, ...$params2);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    while ($row = $result2->fetch_assoc()) {
        $recommended_movies[] = $row;
    }
    $stmt2->close();
}
?>

<!-- The rest of your HTML remains unchanged -->


<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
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
            overflow-x: hidden;
        }
        h2 {
            margin-left: 30px;
            color: #e50914;
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .genre-section {
            margin: 40px 0;
        }
        .carousel {
            display: flex;
            overflow-x: auto;
            scroll-behavior: smooth;
            gap: 15px;
            padding: 20px 30px;
            scrollbar-width: none;
        }
        .carousel::-webkit-scrollbar {
            display: none;
        }
        .movie-card {
            min-width: 180px;
            background-color: #1f1f1f;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0,0,0,0.8);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .movie-card:hover {
            transform: scale(1.08);
            border-color: #e50914;
            box-shadow: 0 8px 20px rgba(229, 9, 20, 0.6);
        }
        .movie-card img {
            width: 100%;
            height: 270px;
            object-fit: cover;
        }
        .movie-card h4, .movie-card p {
            margin: 12px;
            font-size: 14px;
            color: white;
        }
        .movie-card h4 {
            font-weight: 600;
            font-size: 15px;
        }
        .movie-card a {
            display: block;
            margin: 10px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .movie-card a:hover {
            color: #e50914;
        }
        .search-bar {
            text-align: center;
            padding: 30px 20px;
            background: linear-gradient(180deg, rgba(20,20,20,0.8) 0%, rgba(20,20,20,0.4) 100%);
        }
        .search-bar input[type="text"] {
            padding: 12px 20px;
            width: 350px;
            border-radius: 4px;
            border: 2px solid #333;
            background-color: #333;
            color: white;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .search-bar input[type="text"]:focus {
            outline: none;
            border-color: #e50914;
        }
        .search-bar input[type="text"]::placeholder {
            color: #999;
        }
        .search-bar button {
            padding: 12px 25px;
            background-color: #e50914;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 10px;
            font-weight: bold;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .search-bar button:hover {
            background-color: #b20710;
        }
        footer {
            text-align: center;
            padding: 40px 20px;
            background-color: #000;
            margin-top: 60px;
            font-size: 13px;
            color: #808080;
            border-top: 1px solid #333;
        }
    </style>
</head>
<body>

<div style="display: flex; justify-content: space-between; align-items: center; background-color: #000; padding: 15px 30px; border-bottom: 2px solid #e50914;">
    <h2 style="margin: 0; color: #e50914; font-size: 28px; text-transform: uppercase; letter-spacing: 2px;">🎬 SMovies</h2>
    <div style="display: flex; gap: 15px;">
        
        <form action="profile.php" method="get">
            <button style="padding: 10px 20px; background-color: #e50914; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; transition: background-color 0.3s;" onmouseover="this.style.backgroundColor='#b20710'" onmouseout="this.style.backgroundColor='#e50914'">
                Profile
            </button>
        </form>
        <form action="logout.php" method="post">
            <button type="submit" style="padding: 10px 20px; background-color: #333; color: white; border: 2px solid #e50914; border-radius: 4px; cursor: pointer; font-weight: bold; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#e50914'" onmouseout="this.style.backgroundColor='#333'">
                Logout
            </button>
        </form>
    </div>
</div>


<div class="search-bar">
    <form method="GET">
        <input type="text" name="search" placeholder="Search movies by title..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
    </form>
</div>


<?php if (!empty($recommended_movies)): ?>
    <div class="genre-section">
        <h2>Recommended for You</h2>
        <div class="carousel">
            <?php foreach ($recommended_movies as $rec): ?>
                <a href="movie.php?id=<?= $rec['id'] ?>">
                    <div class="movie-card">
                        <img src="../assets/images/<?= htmlspecialchars($rec['image']) ?>" alt="<?= htmlspecialchars($rec['title']) ?>">
                        <p><?= htmlspecialchars($rec['title']) ?></p>
                        <p style="color: #ffcc00;">★ <?= $ratings[$rec['id']] ?? number_format($rec['avg_rating'],1) ?>/10</p>
                        <p style="color: #00bfff;"><em><?= $rec['source'] ?></em></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($trending_movies)): ?>
    <div class="genre-section">
        <h2>🔥 Trending Today</h2>
        <div class="carousel">
            <?php foreach ($trending_movies as $movie): ?>
                <a href="https://www.themoviedb.org/movie/<?= $movie['id'] ?>" target="_blank">
                    <div class="movie-card">
                        <img src="https://image.tmdb.org/t/p/w500<?= $movie['poster_path'] ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                        <p><?= htmlspecialchars($movie['title']) ?></p>
                        <p>Rating: <?= number_format($movie['vote_average'], 1) ?>/10</p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($now_playing_movies)): ?>
    <div class="genre-section">
        <h2>🎬 Now Playing</h2>
        <div class="carousel">
            <?php foreach ($now_playing_movies as $movie): ?>
                <a href="https://www.themoviedb.org/movie/<?= $movie['id'] ?>" target="_blank">
                    <div class="movie-card">
                        <img src="https://image.tmdb.org/t/p/w500<?= $movie['poster_path'] ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                        <p><?= htmlspecialchars($movie['title']) ?></p>
                        <p>Rating: <?= number_format($movie['vote_average'], 1) ?>/10</p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($upcoming_movies)): ?>
    <div class="genre-section">
        <h2>📅 Upcoming Movies</h2>
        <div class="carousel">
            <?php foreach ($upcoming_movies as $movie): ?>
                <a href="https://www.themoviedb.org/movie/<?= $movie['id'] ?>" target="_blank">
                    <div class="movie-card">
                        <img src="https://image.tmdb.org/t/p/w500<?= $movie['poster_path'] ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                        <p><?= htmlspecialchars($movie['title']) ?></p>
                        <p>Release: <?= htmlspecialchars($movie['release_date']) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php foreach ($movies_by_genre as $genre => $movies): ?>
    <div class="genre-section">
        <h2><?= htmlspecialchars($genre) ?></h2>
        <div class="carousel">
            <?php foreach ($movies as $movie): ?>
                <a href="movie.php?id=<?= $movie['id'] ?>">
                    <div class="movie-card">
                        <img src="../assets/images/<?= htmlspecialchars($movie['image']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                        <p><?= htmlspecialchars($movie['title']) ?></p>
                        <p>Rating: <?= $ratings[$movie['id']] ?? 'N/A' ?>/10</p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>

<footer>
    All rights reserved by SMovies. <br> <br>
    
</footer>

</body>
</html>