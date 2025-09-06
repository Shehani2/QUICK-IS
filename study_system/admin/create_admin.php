<?php
include('../config/db.php');

$name = "Admin";
$email = "admin@example.com";
$plain_password = "admin123";
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

// Prevent duplicate admin
$check = $conn->prepare("SELECT * FROM admins WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    $stmt = $conn->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed_password);
    if ($stmt->execute()) {
        echo "✅ Admin created. You can now log in.";
    } else {
        echo "❌ Failed to create admin.";
    }
} else {
    echo "⚠️ Admin already exists.";
}
