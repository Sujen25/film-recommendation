<?php
session_start();
include('../db/config.php');

if (!isset($_SESSION['user_id']) || !isset($_POST['movie_id'])) {
    header("Location: profile.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$movie_id = intval($_POST['movie_id']);

$stmt = $conn->prepare("DELETE FROM watchlist WHERE user_id = ? AND movie_id = ?");
$stmt->bind_param("ii", $user_id, $movie_id);
$stmt->execute();
$stmt->close();

header("Location: profile.php");
exit;
