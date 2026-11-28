<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include('../db/config.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h2 style='color:red; text-align:center;'>Invalid movie ID</h2>";
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$movie = $result->fetch_assoc();

if (!$movie) {
    echo "<h2 style='color:red; text-align:center;'>Movie not found</h2>";
    exit;
}

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $description = $_POST['description'];
    $trailer_url = $_POST['trailer_url'];

    // Optional new image
    $image = $movie['image'];
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $temp = $_FILES['image']['tmp_name'];
        move_uploaded_file($temp, "../assets/images/" . $image);
    }

    $stmt = $conn->prepare("UPDATE movies SET title=?, genre=?, description=?, image=?, trailer_url=? WHERE id=?");
    $stmt->bind_param("sssssi", $title, $genre, $description, $image, $trailer_url, $id);
    $stmt->execute();

    $msg = "Movie updated successfully.";
    header("refresh:1;url=manage_movies.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Movie</title>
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
            padding: 40px 20px;
            min-height: 100vh;
        }
        .form-box {
            max-width: 700px;
            margin: auto;
            background-color: #1f1f1f;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 8px 32px rgba(229, 9, 20, 0.2), 0 0 20px rgba(0, 0, 0, 0.8);
            border: 1px solid #333;
        }
        h2 {
            color: #e50914;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="text"],
        input[type="url"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 18px;
            border: 1px solid #333;
            border-radius: 4px;
            background-color: #2f2f2f;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        input[type="text"]:focus,
        input[type="url"]:focus,
        input[type="file"]:focus,
        textarea:focus {
            outline: none;
            border-color: #e50914;
            box-shadow: 0 0 8px rgba(229, 9, 20, 0.3);
        }
        input[type="text"]::placeholder,
        input[type="url"]::placeholder,
        textarea::placeholder {
            color: #999;
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        input[type="file"] {
            padding: 10px;
            color: #aaa;
        }
        input[type="file"]::file-selector-button {
            background-color: #e50914;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            margin-right: 10px;
            transition: background-color 0.3s ease;
        }
        input[type="file"]::file-selector-button:hover {
            background-color: #b20710;
        }
        small {
            color: #aaa;
            display: block;
            margin-bottom: 15px;
            font-size: 12px;
        }
        input[type="submit"] {
            background-color: #e50914;
            color: white;
            cursor: pointer;
            border: none;
            padding: 14px;
            font-weight: 700;
            font-size: 15px;
            border-radius: 4px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(229, 9, 20, 0.3);
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: #b20710;
            box-shadow: 0 6px 20px rgba(229, 9, 20, 0.5);
            transform: translateY(-2px);
        }
        a {
            color: #e50914;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
            display: inline-block;
            margin-top: 20px;
        }
        a:hover {
            color: #ff6b6b;
            text-decoration: underline;
        }
        .success-message {
            background-color: #0a4a1a;
            color: #88ff88;
            padding: 14px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #00ff99;
            font-weight: 500;
        }
    </style>
</head>
<body>
<div class="form-box">
    <h2>Edit Movie</h2>
    
    <?php if (!empty($msg)): ?>
        <div class="success-message"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($movie['title']) ?>" required>

        <label>Genre:</label>
        <input type="text" name="genre" value="<?= htmlspecialchars($movie['genre']) ?>" required placeholder="e.g., Action, Horror, Comedy">

        <label>Description:</label>
        <textarea name="description" required placeholder="Enter movie description..."><?= htmlspecialchars($movie['description']) ?></textarea>

        <label>Trailer URL:</label>
        <input type="url" name="trailer_url" placeholder="https://www.youtube.com/embed/..." value="<?= htmlspecialchars($movie['trailer_url'] ?? '') ?>">

        <label>Poster Image:</label>
        <input type="file" name="image" accept="image/*">
        <small>Current: <?= htmlspecialchars($movie['image']) ?></small>

        <input type="submit" value="Update Movie">
    </form>

    <p><a href="manage_movies.php">← Back to Manage Movies</a></p>
</div>
</body>
</html>
