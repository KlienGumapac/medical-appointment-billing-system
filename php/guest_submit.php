<?php
include '../database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['firstName'];
    $middle_name = $_POST['middleName'];
    $last_name = $_POST['lastName'];
    $contact = $_POST['contact'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $service = $_POST['service'];
    $date = $_POST['date'];

    $leaveCheckSql = "SELECT COUNT(*) as count FROM doctor_leaves WHERE leave_date = ?";
    if ($stmt = $conn->prepare($leaveCheckSql)) {
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row['count'] > 0) {
            echo "<script>alert('The doctor is on leave on this date. Please select another date.'); window.location.href='../guest.php';</script>";
            exit;
        }
    }

    $appointmentCheckSql = "SELECT COUNT(*) as count FROM pending_appointment WHERE first_name = ? AND middle_name = ? AND last_name = ? AND appointment_date = ?";
    if ($stmt = $conn->prepare($appointmentCheckSql)) {
        $stmt->bind_param("ssss", $first_name, $middle_name, $last_name, $date);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row['count'] > 0) {
            echo "<script>alert('You have already booked an appointment on this date. Please choose another date.'); window.location.href='../guest.php';</script>";
            exit;
        }
    }

    $sql = "INSERT INTO pending_appointment (first_name, middle_name, last_name, contact, age, sex, service, appointment_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssssisss", $first_name, $middle_name, $last_name, $contact, $age, $sex, $service, $date);
        
        if ($stmt->execute()) {
            echo "<script>alert('Appointment request submitted successfully!'); window.location.href='../guest.php';</script>";
        } else {
            echo "<script>alert('Error submitting appointment request. Please try again.'); window.location.href='../guest.php';</script>";
        }
        
        $stmt->close();
    } else {
        echo "<script>alert('Database error! Please try again later.'); window.location.href='../guest.php';</script>";
    }
    
    $conn->close();
} else {
    echo "<script>alert('Invalid request method!'); window.location.href='../guest.php';</script>";
} 
?>
