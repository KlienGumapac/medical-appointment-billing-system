<?php
header('Content-Type: application/json');
require '../database.php'; 

$events = [];

$sql_leaves = "SELECT leave_date, reason FROM doctor_leaves";
$result_leaves = $conn->query($sql_leaves);

if ($result_leaves->num_rows > 0) {
    while ($row = $result_leaves->fetch_assoc()) {
        $events[] = [
            'title' => "Doctor on Leave",
            'start' => $row['leave_date'],
            'color' => 'red',
            'extendedProps' => [
                'description' => "Reason: " . $row['reason']
            ]
        ];
    }
}

session_start();
$first_name = $_SESSION['first_name'] ?? '';
$middle_name = $_SESSION['middle_name'] ?? '';
$last_name = $_SESSION['last_name'] ?? '';

$sql_appointments = "SELECT appointment_date FROM appointments WHERE first_name = ? AND middle_name = ? AND last_name = ?";
$stmt = $conn->prepare($sql_appointments);
$stmt->bind_param('sss', $first_name, $middle_name, $last_name);
$stmt->execute();
$result_appointments = $stmt->get_result();

if ($result_appointments->num_rows > 0) {
    while ($row = $result_appointments->fetch_assoc()) {
        $events[] = [
            'title' => "Scheduled Appointment",
            'start' => $row['appointment_date'],
            'color' => 'green',
            'extendedProps' => [
                'description' => ""
            ]
        ];
    }
}

echo json_encode($events);
?>
