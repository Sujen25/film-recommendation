<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include('../db/config.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Invalid movie ID";
    header("Location: manage_movies.php");
    exit;
}

$id = intval($_GET['id']);

try {
    $conn->query("DELETE FROM ratings WHERE movie_id = $id");
    
    // Get image filename to delete the file
    $result = $conn->query("SELECT image FROM movies WHERE id = $id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image_path = "../assets/images/" . $row['image'];
        
        if ($conn->query("DELETE FROM movies WHERE id = $id")) {
            // Delete the image file if it exists
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            $_SESSION['success'] = "Movie deleted successfully";
        } else {
            $_SESSION['error'] = "Error deleting movie";
        }
    } else {
        $_SESSION['error'] = "Movie not found";
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Error: " . $e->getMessage();
}

header("Location: manage_movies.php");
exit;
?>