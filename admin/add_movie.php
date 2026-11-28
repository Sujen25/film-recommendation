<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include('../db/config.php');

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $genre = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $trailer_url = trim($_POST['trailer_url']);

    // File Upload
    $image = $_FILES['image'];
    $image_name = basename($image['name']);
    $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];

    // Ensure folder exists
    $upload_dir = "../assets/images/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (in_array($image_ext, $allowed_ext)) {
        $unique_name = uniqid("poster_", true) . '.' . $image_ext;
        $target_path = $upload_dir . $unique_name;

        if (move_uploaded_file($image['tmp_name'], $target_path)) {
            $stmt = $conn->prepare("INSERT INTO movies (title, genre, description, image, trailer) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $title, $genre, $description, $unique_name, $trailer_url);
            $stmt->execute();
            $msg = "✅ Movie added successfully!";
        } else {
            $msg = "❌ Failed to upload image.";
        }
    } else {
        $msg = "❌ Invalid image format. Only JPG, PNG, JPEG, WEBP allowed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Movie</title>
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
        .container {
            padding: 40px;
            max-width: 700px;
            margin: auto;
            background-color: #1f1f1f;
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
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        input[type="submit"] {
            width: 100%;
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
        }
        input[type="submit"]:hover {
            background-color: #b20710;
            box-shadow: 0 6px 20px rgba(229, 9, 20, 0.5);
            transform: translateY(-2px);
        }
        .message {
            padding: 14px 16px;
            margin-top: 20px;
            border-radius: 4px;
            font-weight: 500;
        }
        .success {
            background-color: #0a4a1a;
            color: #88ff88;
            border: 1px solid #00ff99;
        }
        .error {
            background-color: #420a0a;
            color: #ff8888;
            border: 1px solid #e50914;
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
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Movie</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Title:</label>
            <input type="text" name="title" required>

            <label>Genre (comma-separated):</label>
            <input type="text" name="genre" required>

            <label>Description:</label>
            <textarea name="description" rows="4" required></textarea>

            <label>Trailer URL:</label>
            <input type="url" name="trailer_url">

            <label>Poster Image:</label>
            <input type="file" name="image" accept="image/*" required>

            <input type="submit" value="Add Movie">
        </form>

        <?php if ($msg): ?>
            <div class="message <?= str_contains($msg, 'successfully') ? 'success' : 'error' ?>">
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <p><a href="dashboard.php">← Back to Dashboard</a></p>
    </div>
</body>
</html>
