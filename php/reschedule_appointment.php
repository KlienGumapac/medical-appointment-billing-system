<?php
include '../database.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $new_date = $_POST['new_date'];

    if (!empty($appointment_id) && !empty($new_date)) {
    
        $query = "UPDATE appointments SET appointment_date = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $new_date, $appointment_id);

        if ($stmt->execute()) {
            echo "<script>alert('Appointment rescheduled successfully!'); window.location.href='../doctor.php';</script>";
        } else {
            echo "<script>alert('Error rescheduling appointment. Please try again.'); window.history.back();</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Invalid input. Please select a new date.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.history.back();</script>";
}

$conn->close();
?>
