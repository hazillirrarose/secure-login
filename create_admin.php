<?php
require_once 'db.php';

// Admin account details
$username = 'admin01';
$email = 'admin01@gmail.com';
$password = 'Admin123!';

// Check if username already exists
$check = $conn->prepare(
    "SELECT id FROM users WHERE username = ?"
);

$check->bind_param("s", $username);
$check->execute();

$result = $check->get_result();

if ($result->num_rows > 0) {
    exit("Admin username already exists.");
}

$check->close();

// Hash the password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Create Admin account
$stmt = $conn->prepare(
    "INSERT INTO users
    (username, email, password_hash, role)
    VALUES (?, ?, ?, 'admin')"
);

$stmt->bind_param(
    "sss",
    $username,
    $email,
    $hash
);

if ($stmt->execute()) {
    echo "Admin account successfully created!";
} else {
    echo "Failed to create Admin account.";
}

$stmt->close();
$conn->close();
?>