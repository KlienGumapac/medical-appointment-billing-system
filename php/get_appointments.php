<?php
include '../database.php';

$query = "SELECT appointment_date, COUNT(*) as total FROM appointments GROUP BY appointment_date";
$result = mysqli_query($conn, $query);

$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = [
        "title" => $row["total"] . " Appointments",
        "start" => $row["appointment_date"]
    ];
}

echo json_encode($events);
?>
