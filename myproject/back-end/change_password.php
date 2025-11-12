<?php
header('Content-Type: application/json');
session_start();
include 'connect.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Not logged in."]);
    exit;
}

// Handle form POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $current_pass = trim($_POST['current_password'] ?? '');
    $new_pass = trim($_POST['new_password'] ?? '');
    $confirm_pass = trim($_POST['confirm_password'] ?? '');
    $user_id = $_SESSION['user_id'];

    // Basic validation
    if (empty($current_pass) || empty($new_pass) || empty($confirm_pass)) {
        echo json_encode(["status" => "error", "message" => "All fields are required."]);
        exit;
    }
    if ($new_pass !== $confirm_pass) {
        echo json_encode(["status" => "error", "message" => "New passwords do not match."]);
        exit;
    }

    // Get current password from DB
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "User not found."]);
        exit;
    }

    $user = $result->fetch_assoc();

    // Verify old password
    if (!password_verify($current_pass, $user['password'])) {
        echo json_encode(["status" => "error", "message" => "Current password is incorrect."]);
        exit;
    }

    // Hash new password
    $hashed = password_hash($new_pass, PASSWORD_DEFAULT);

    // Update DB
    $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $update->bind_param("si", $hashed, $user_id);

    if ($update->execute()) {
        echo json_encode(["status" => "success", "message" => "Password updated successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error. Please try again."]);
    }

    $stmt->close();
    $update->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
