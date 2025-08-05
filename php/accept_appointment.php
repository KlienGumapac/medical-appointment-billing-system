<?php
include '../database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $sql = "SELECT * FROM pending_appointment WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc();

    if ($appointment) {
 
        $sql = "INSERT INTO appointments (first_name, middle_name, last_name, contact, age, sex, service, appointment_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssisss", 
            $appointment['first_name'], 
            $appointment['middle_name'], 
            $appointment['last_name'], 
            $appointment['contact'], 
            $appointment['age'], 
            $appointment['sex'], 
            $appointment['service'], 
            $appointment['appointment_date']
        );

        if ($stmt->execute()) {
        
            $sql = "DELETE FROM pending_appointment WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();

            echo "Appointment accepted successfully!";
        } else {
            echo "Error moving appointment.";
        }
    } else {
        echo "Appointment not found.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
