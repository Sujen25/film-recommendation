<?php
include('../db/config.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid request.";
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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background-color: #141414;
            color: white;
            font-family: 'Poppins', sans-serif;
            text-align: center;
            padding: 40px 20px;
            min-height: 100vh;
        }
        h2 {
            margin-bottom: 30px;
            color: #e50914;
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            max-width: 900px;
            margin: auto;
            border-radius: 8px;
            border: 2px solid #e50914;
            box-shadow: 0 8px 32px rgba(229, 9, 20, 0.3);
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        a.back {
            display: inline-block;
            margin-top: 30px;
            background-color: #e50914;
            color: white;
            padding: 12px 25px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        a.back:hover {
            background-color: #b20710;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(229, 9, 20, 0.4);
        }
    </style>
</head>
<body>
    <h2><?= htmlspecialchars($title) ?> - Trailer</h2>

    <?php if (!empty($trailer_url) && filter_var($trailer_url, FILTER_VALIDATE_URL)): ?>
        <div class="video-container">
            <iframe src="<?= htmlspecialchars($trailer_url) ?>" allowfullscreen></iframe>
        </div>
    <?php else: ?>
        <p>Trailer not available for this movie.</p>
    <?php endif; ?>

    <a class="back" href="dashboard.php">← Back to Dashboard</a>
</body>
</html>
