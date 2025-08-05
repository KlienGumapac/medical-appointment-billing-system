<?php
include '../database.php'; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $conn->begin_transaction();

    $sql_insert = "INSERT INTO record (id, first_name, middle_name, last_name, contact, age, sex, service, appointment_date) 
                   SELECT id, first_name, middle_name, last_name, contact, age, sex, service, appointment_date FROM appointments WHERE id = ?";
    
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("i", $id);

    $sql_delete = "DELETE FROM appointments WHERE id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $id);

    if ($stmt_insert->execute() && $stmt_delete->execute()) {
        $conn->commit(); 
        echo "<script>alert('Appointment marked as done!'); window.location.href='../doctor.php';</script>";
    } else {
        $conn->rollback(); 
        echo "<script>alert('Error updating record!'); window.location.href='../doctor.php';</script>";
    }

    $stmt_insert->close();
    $stmt_delete->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request!'); window.location.href='../doctor.php';</script>";
}
?>
