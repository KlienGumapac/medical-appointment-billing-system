<?php
include '../database.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $leave_date = $_POST['leave_date'];
    $reason = $_POST['reason'];

    $sql = "INSERT INTO doctor_leaves (leave_date, reason) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $leave_date, $reason);

    if ($stmt->execute()) {
        echo "<script>alert('Leave request submitted successfully!'); window.location.href='../doctor.php';</script>";
    } else {
        echo "<script>alert('Error submitting leave request.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: dashboard.php");
    exit();
}
