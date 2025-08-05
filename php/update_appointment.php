<?php
include '../database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $contact = $_POST['contact'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $service = $_POST['service'];
    $appointment_date = $_POST['appointment_date'];

    $sql = "UPDATE appointments SET 
                first_name = ?, 
                middle_name = ?, 
                last_name = ?, 
                contact = ?, 
                age = ?, 
                sex = ?, 
                service = ?, 
                appointment_date = ? 
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssisssi", $first_name, $middle_name, $last_name, $contact, $age, $sex, $service, $appointment_date, $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Appointment updated successfully!');
                window.location.href = '../appointment.php'; 
              </script>";
    } else {
        echo "<script>
                alert('Error updating appointment.');
                window.history.back();
              </script>";
    }

    $stmt->close();
    $conn->close();
}
