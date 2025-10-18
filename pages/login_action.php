<?php
session_start();
include 'db_connect.php'; // ✅ fixed include

// Get form data
$email = $_POST['email'];
$password = $_POST['password'];

// Prepare and execute the query
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Verify password
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];

        header("Location: homepage.php");
        exit();
    } else {
        echo "<script>alert('Invalid password'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Email not found'); window.history.back();</script>";
}
?>
