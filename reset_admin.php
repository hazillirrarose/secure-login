<?php
require 'db.php';

$username = 'admin01';
$new_password = 'Admin123!';

$hash = password_hash(
    $new_password,
    PASSWORD_DEFAULT
);

$stmt = $conn->prepare(
    "UPDATE users
     SET password_hash = ?,
         failed_attempts = 0,
         locked_until = NULL
     WHERE username = ? AND role = 'admin'"
);

$stmt->bind_param("ss", $hash, $username);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Admin password and lockout reset successful!";
    } else {
        echo "No admin account updated. Check username and database.";
    }
} else {
    echo "Database error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>