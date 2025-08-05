<?php
include '../database.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $contact = $_POST['contact'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $service = $_POST['service'];
    $total_amount = $_POST['total_amount'];
    $appointment_date = $_POST['appointment_date'];  

    $check_sql = "SELECT * FROM pending_billing WHERE first_name = ? AND middle_name = ? AND last_name = ? AND contact = ? AND age = ? AND sex = ? AND service = ? AND total_amount = ? AND appointment_date = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ssssissds", $first_name, $middle_name, $last_name, $contact, $age, $sex, $service, $total_amount, $appointment_date);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
   
        echo "<script>alert('This bill has already been sent.'); window.location.href='../record.php';</script>";
    } else {
   
        $sql = "INSERT INTO pending_billing (first_name, middle_name, last_name, contact, age, sex, service, total_amount, appointment_date, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssissds", $first_name, $middle_name, $last_name, $contact, $age, $sex, $service, $total_amount, $appointment_date);

        if ($stmt->execute()) {
            echo "<script>alert('Billing successfully added!'); window.location.href='../record.php';</script>";
        } else {
            echo "<script>alert('Error adding billing. Please try again.');</script>";
        }

        $stmt->close();
    }

    $check_stmt->close();
    $conn->close();
}
