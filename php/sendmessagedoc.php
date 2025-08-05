<?php
session_start();
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_id = $_POST['sender_id'];
    $receiver_id = $_POST['receiver_id'];
    $message = trim($_POST['message']);

    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $sender_id, $receiver_id, $message);
        $stmt->execute();
        $stmt->close();

        // Redirect with success message
        echo "<script>alert('Message sent successfully!'); window.location.href = '../message.php';</script>";
        exit();
    } else {
        echo "<script>alert('Message cannot be empty!'); window.history.back();</script>";
        exit();
    }
}
