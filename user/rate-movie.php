<?php
session_start();
include('../db/config.php');

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$movie_id = $_POST['movie_id'];
$rating = (int)$_POST['rating'];

if ($rating < 1 || $rating > 10) {
    die("Invalid rating.");
}

$stmt = $conn->prepare("REPLACE INTO ratings (user_id, movie_id, rating) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $user_id, $movie_id, $rating);
$stmt->execute();

header("Location: dashboard.php");
exit;
