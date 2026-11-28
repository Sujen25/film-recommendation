<?php
include('../db/config.php');

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    echo "<h2 style='color: red; text-align:center;'>Invalid request: Movie ID is missing or incorrect.</h2>";
    exit;
}

$movie_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT title, trailer_url FROM movies WHERE id = ?");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$stmt->bind_result($title, $trailer_url);
$stmt->fetch();
$stmt->close();

if (!$title) {
    echo "<h2 style='color: red; text-align:center;'>Movie not found.</h2>";
    exit;
}


$movie_id = $_GET['id'];

$stmt = $conn->prepare("SELECT title, trailer_url FROM movies WHERE id = ?");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$stmt->bind_result($title, $trailer_url);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title) ?> - Trailer</title>
    <style>
        body {
            background-color: #0c1e38;
            color: white;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 40px;
        }
        h2 {
            margin-bottom: 20px;
        }
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            max-width: 800px;
            margin: auto;
            border-radius: 10px;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 10px;
        }
        a.back {
            display: inline-block;
            margin-top: 30px;
            background-color: #00bfff;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }
        a.back:hover {
            background-color: #008ccc;
        }
    </style>
</head>
<body>
    <h2><?= htmlspecialchars($title) ?> - Trailer</h2>

    <?php if (!empty($trailer_url) && filter_var($trailer_url, FILTER_VALIDATE_URL)): ?>
        <div class="video-container">
<iframe src="<?= htmlspecialchars($movie['trailer_url']) ?>" allowfullscreen></iframe>
        </div>
    <?php else: ?>
        <p>Trailer not available for this movie.</p>
    <?php endif; ?>

    <a class="back" href="dashboard.php">← Back to Dashboard</a>
</body>
</html>
