<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
include('../db/config.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Delete user ratings first (foreign key constraint safe)
    $conn->query("DELETE FROM ratings WHERE user_id = $id");
    $conn->query("DELETE FROM users WHERE id = $id");
}
header("Location: manage_users.php");
exit;
?>
