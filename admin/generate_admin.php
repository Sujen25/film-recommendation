<?php
include('../db/config.php');

// Admin credentials
$email = "admin@example.com";
$password = "admin123";

$sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)";
$conn->query($sql);

// Check if admin already exists
$stmt = $conn->prepare("SELECT id FROM admins WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert admin
    $insert = $conn->prepare("INSERT INTO admins (email, password) VALUES (?, ?)");
    $insert->bind_param("ss", $email, $hashed_password);

    if ($insert->execute()) {
        echo "✅ Admin created successfully.<br>";
        echo "Email: <b>$email</b><br>Password: <b>$password</b>";
    } else {
        echo "❌ Failed to insert admin.";
    }
} else {
    echo "⚠️ Admin already exists. No changes made.";
}

$stmt->close();
$conn->close();
?>
