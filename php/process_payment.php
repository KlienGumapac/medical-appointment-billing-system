<?php
include '../database.php';

$data = json_decode(file_get_contents('php://input'), true);

$first_name = $data['first_name'];
$middle_name = $data['middle_name'];
$last_name = $data['last_name'];
$contact = $data['contact'];
$age = $data['age'];
$sex = $data['sex'];
$service = $data['service'];
$appointment_date = $data['appointment_date'];
$total_amount = $data['total_amount'];
$payment_method = $data['payment_method'];

$insert_sql = "INSERT INTO paid_appointments (first_name, middle_name, last_name, contact, age, sex, service, appointment_date, total_amount, payment_method)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($insert_sql);
$stmt->bind_param("ssssssssss", $first_name, $middle_name, $last_name, $contact, $age, $sex, $service, $appointment_date, $total_amount, $payment_method);

if ($stmt->execute()) {
   
    $update_sql = "UPDATE pending_billing SET status = 'Paid' WHERE first_name = ? AND middle_name = ? AND last_name = ? AND contact = ? AND age = ? AND sex = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssss", $first_name, $middle_name, $last_name, $contact, $age, $sex);
    $update_stmt->execute();

    echo json_encode(['success' => true]);
} else {
   
    echo json_encode(['success' => false]);
}

$stmt->close();
$update_stmt->close();
$conn->close();
?>
