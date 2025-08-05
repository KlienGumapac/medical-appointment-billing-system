<?php
session_start();
include '../database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $selected_user_type = $_POST['user_type'];

    if (empty($selected_user_type)) {
        echo "<script>alert('Please select a role before logging in!'); window.location.href='../login.php';</script>";
        exit();
    }

    // Prepare query to match both email and selected user_type
    $sql = "SELECT * FROM account WHERE email = ? AND user_type = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ss", $email, $selected_user_type);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            if ($password === $row['password']) {
                // Login success
                $_SESSION['user_id'] = $row['id']; // Admin ID will be here if Admin logs in
                $_SESSION['first_name'] = $row['first_name'];
                $_SESSION['middle_name'] = $row['middle_name'];
                $_SESSION['last_name'] = $row['last_name'];
                $_SESSION['contact'] = $row['contact'];
                $_SESSION['age'] = $row['age'];
                $_SESSION['sex'] = $row['sex'];
                $_SESSION['user_type'] = $row['user_type'];

                echo "<script>alert('Login Successful!');</script>";

                // Redirect based on role
                if ($selected_user_type === "Guest") {
                    echo "<script>window.location.href='../guest.php';</script>";
                } elseif ($selected_user_type === "User") {
                    echo "<script>window.location.href='../appointment.php';</script>";
                } elseif ($selected_user_type === "Admin") {
                    echo "<script>window.location.href='../doctor.php';</script>";
                }
                exit();
            } else {
                echo "<script>alert('Incorrect password!'); window.location.href='../login.php';</script>";
            }
        } else {
            echo "<script>alert('User not found or role mismatch!'); window.location.href='../login.php';</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Database error!'); window.location.href='../login.php';</script>";
    }
    $conn->close();
}
