<?php
include '../database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $contact = $_POST['contact'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $user_type = "Guest";
    
    $sql = "INSERT INTO account (email, password, first_name, middle_name, last_name, contact, age, sex, user_type) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssssssiss", $email, $password, $first_name, $middle_name, $last_name, $contact, $age, $sex, $user_type);
        
        if ($stmt->execute()) {
            echo "<script>alert('Registration successful!'); window.location.href='../login.php';</script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "'); window.history.back();</script>";
        }
        
        $stmt->close();
    } else {
        echo "<script>alert('Error: " . $conn->error . "'); window.history.back();</script>";
    }
    
    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.history.back();</script>";
}