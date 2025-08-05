<?php
include '../database.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST['firstName'];
    $middleName = $_POST['middleName'];
    $lastName = $_POST['lastName'];
    $contact = $_POST['contact'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $service = $_POST['service'];
    $date = $_POST['date'];

    $check_sql = "SELECT COUNT(*) AS count FROM appointments WHERE appointment_date = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $date);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $row = $check_result->fetch_assoc();
    $appointment_count = $row['count'];

    if ($appointment_count >= 5) {
        echo "<script>alert('Date full! No more than 5 appointments per day.'); window.history.back();</script>";
    } else {
      
        $sql = "INSERT INTO appointments (first_name, middle_name, last_name, contact, age, sex, service, appointment_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssisss", $firstName, $middleName, $lastName, $contact, $age, $sex, $service, $date);

        if ($stmt->execute()) {
            echo "<script>alert('Appointment added successfully!'); window.location.href='../appointment.php';</script>";
        } else {
            echo "<script>alert('Error adding appointment!'); window.history.back();</script>";
        }

        $stmt->close();
    }

    $check_stmt->close();
    $conn->close();
}
?>
