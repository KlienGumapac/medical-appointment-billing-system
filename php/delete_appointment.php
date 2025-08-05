<?php
include '../database.php'; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment deleted successfully!'); window.location.href='../appointment.php';</script>";
    } else {
        echo "<script>alert('Error deleting appointment!'); window.location.href='../appointment.php';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request!'); window.location.href='appointments.php';</script>";
}
?>
