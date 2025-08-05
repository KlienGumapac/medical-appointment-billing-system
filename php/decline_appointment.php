<?php
include '../database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM pending_appointment WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Appointment request deleted successfully.');
                window.location.href = '../appointment.php'; // Change to your actual page
              </script>";
    } else {
        echo "<script>
                alert('Error deleting appointment request.');
                window.location.href = '../appointment.php'; // Change to your actual page
              </script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>
            alert('Invalid request.');
            window.location.href = '../appointment.php'; // Change to your actual page
          </script>";
}
?>
