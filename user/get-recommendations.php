<?php
session_start();
header('Content-Type: application/json');
include('../db/config.php');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Call Python script
$command = escapeshellcmd("python ../python/recommend.py $user_id");
$output = shell_exec($command);

echo $output; // Expected to be a valid JSON array
?>
