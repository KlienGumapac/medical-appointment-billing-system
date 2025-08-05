<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>MEDICAL SYSTEM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-text mx-3">MEDICAL SYSTEM</div>
            </a>

            <li class="nav-item active">
                <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Manage Appointment:</h6>
                        <a class="collapse-item active" href="appointment.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar-week" viewBox="0 0 16 16">
                                <path d="M11 6.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-5 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5z" />
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                            </svg>
                            Appointment
                        </a>

                        <a class="collapse-item" href="Payment.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-credit-card-2-back" viewBox="0 0 16 16">
                                <path d="M11 5.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5z" />
                                <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zm13 2v5H1V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1m-1 9H2a1 1 0 0 1-1-1v-1h14v1a1 1 0 0 1-1 1" />
                            </svg>
                            Payment
                        </a>
                    </div>
                </div>
            </li>

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>

        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <ul class="navbar-nav ml-auto">

                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Receptionist</span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>

                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>

                <div class="container-fluid">

                    <h1 class="h3 mb-4 text-gray-800">MEDICAL SYSTEM</h1>

                    <div class="row">

                        <div class="col-lg-6">

                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Pending Appointments</h6>
                                </div>
                                <?php
                                include 'database.php';

                                $sql = "SELECT * FROM pending_appointment ORDER BY appointment_date DESC";
                                $result = $conn->query($sql);
                                ?>

                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <p class="mb-0">Pending Appointment Request</p>
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar2-plus" viewBox="0 0 16 16">
                                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M2 2a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1z" />
                                                <path d="M2.5 4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5.5 0 0 1-.5-.5zM8 8a.5.5 0 0 1 .5.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5A.5.5 0 0 1 8 8" />
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="table-responsive mt-3">
                                        <table class="table table-bordered">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>First Name</th>
                                                    <th>Middle Name</th>
                                                    <th>Last Name</th>
                                                    <th>Contact</th>
                                                    <th>Age</th>
                                                    <th>Sex</th>
                                                    <th>Service</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if ($result->num_rows > 0): ?>
                                                    <?php while ($row = $result->fetch_assoc()): ?>
                                                        <tr>
                                                            <td><?= $row['id']; ?></td>
                                                            <td><?= htmlspecialchars($row['first_name']); ?></td>
                                                            <td><?= htmlspecialchars($row['middle_name']); ?></td>
                                                            <td><?= htmlspecialchars($row['last_name']); ?></td>
                                                            <td><?= htmlspecialchars($row['contact']); ?></td>
                                                            <td><?= htmlspecialchars($row['age']); ?></td>
                                                            <td><?= htmlspecialchars($row['sex']); ?></td>
                                                            <td><?= htmlspecialchars($row['service']); ?></td>
                                                            <td><?= htmlspecialchars($row['appointment_date']); ?></td>
                                                            <td>
                                                                <button class="btn btn-success btn-sm" onclick="confirmAccept(<?= $row['id']; ?>)">
                                                                    <i class="fas fa-check"></i>
                                                                </button>
                                                                <a href="php/decline_appointment.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to decline this appointment?');">
                                                                    <i class="fas fa-times"></i>
                                                                </a>
                                                            </td>

                                                        </tr>
                                                    <?php endwhile; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="10" class="text-center">No appointment requests found.</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <?php $conn->close(); ?>
                                <script>
                                    function confirmAccept(id) {
                                        if (confirm("Do you want to accept this appointment?")) {

                                            fetch('php/accept_appointment.php', {
                                                    method: 'POST',
                                                    headers: {
                                                        'Content-Type': 'application/x-www-form-urlencoded'
                                                    },
                                                    body: 'id=' + id
                                                })
                                                .then(response => response.text())
                                                .then(data => {
                                                    alert(data);
                                                    location.reload();
                                                })
                                                .catch(error => console.error('Error:', error));
                                        }
                                    }
                                </script>

                                <div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content" style="animation: fadeIn 0.3s ease-in-out;">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="scheduleModalLabel">Schedule Appointment</h5>
                                                <button type="button" class="btn btn-sm btn-primary me-2" id="viewCalendarBtn">View Calendar</button>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="php/addappointment.php" method="POST">
                                                    <div class="mb-3">
                                                        <label for="firstName" class="form-label">First Name</label>
                                                        <input type="text" class="form-control" id="firstName" name="firstName" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="middleName" class="form-label">Middle Name</label>
                                                        <input type="text" class="form-control" id="middleName" name="middleName">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="lastName" class="form-label">Last Name</label>
                                                        <input type="text" class="form-control" id="lastName" name="lastName" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="contact" class="form-label">Contact</label>
                                                        <input type="text" class="form-control" id="contact" name="contact" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="age" class="form-label">Age</label>
                                                        <input type="number" class="form-control" id="age" name="age" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="sex" class="form-label">Sex</label>
                                                        <select class="form-select" id="sex" name="sex" required>
                                                            <option value="Male">Male</option>
                                                            <option value="Female">Female</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="service" class="form-label">Service</label>
                                                        <select class="form-select" id="service" name="service" required>
                                                            <option value="Dental Checkup">Dental Checkup</option>
                                                            <option value="General Consultation">General Consultation</option>
                                                            <option value="Eye Examination">Eye Examination</option>
                                                            <option value="Physical Therapy">Physical Therapy</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="date" class="form-label">Date</label>
                                                        <input type="date" class="form-control" id="date" name="date" required>
                                                    </div>
                                                    <div class="d-flex justify-content-center">
                                                        <button type="submit" class="btn btn-primary w-50">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg" viewBox="0 0 16 16">
                                                                <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="calendarModal" tabindex="-1" aria-labelledby="calendarModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="calendarModalLabel">Appointments Calendar</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div id="calendar"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">
                                <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
                                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                                <script>
                                    $(document).ready(function() {
                                        $("#viewCalendarBtn").click(function() {
                                            $("#calendarModal").modal("show");
                                            loadCalendar();
                                        });

                                        function loadCalendar() {
                                            $.ajax({
                                                url: "php/get_appointments.php",
                                                type: "GET",
                                                dataType: "json",
                                                success: function(data) {
                                                    var calendarEl = document.getElementById("calendar");
                                                    var calendar = new FullCalendar.Calendar(calendarEl, {
                                                        initialView: "dayGridMonth",
                                                        events: data
                                                    });
                                                    calendar.render();
                                                }
                                            });
                                        }
                                    });
                                </script>

                                <style>
                                    @keyframes fadeIn {
                                        from {
                                            opacity: 0;
                                            transform: translateY(-10px);
                                        }

                                        to {
                                            opacity: 1;
                                            transform: translateY(0);
                                        }
                                    }
                                </style>

                                <script>
                                    document.getElementById('date').setAttribute('min', new Date().toISOString().split('T')[0]);
                                </script>



                            </div>

                            <?php

                            include 'database.php';

                            $sql = "SELECT first_name, middle_name, last_name, contact, age, sex, service, appointment_date, created_at FROM appointments ORDER BY created_at DESC LIMIT 3";
                            $result = $conn->query($sql);
                            ?>

                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Here are the latest 3 appointments:</h6>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group">
                                        <?php while ($row = $result->fetch_assoc()) { ?>
                                            <li class="list-group-item">
                                                <strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']); ?></strong><br>
                                                <small>Service: <?php echo htmlspecialchars($row['service']); ?></small><br>
                                                <small>Contact: <?php echo htmlspecialchars($row['contact']); ?></small><br>
                                                <small>Age: <?php echo htmlspecialchars($row['age']); ?> | Sex: <?php echo htmlspecialchars($row['sex']); ?></small><br>
                                                <small>Appointment Date: <?php echo date("F j, Y g:i A", strtotime($row['appointment_date'])); ?></small><br>
                                                <small class="text-muted">Created at: <?php echo date("F j, Y g:i A", strtotime($row['created_at'])); ?></small>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>

                            <?php

                            $conn->close();
                            ?>

                        </div>

                        <div class="col-lg-6">

                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Appointment list</h6>
                                </div>
                                <?php
                                include 'database.php';

                                // 1. Function to send SMS using Infobip
                                function sendInfobipSMS($number, $message)
                                {
                                    $infobipApiKey = '0fb622a04612a6a50591d319cb5085fb-178610db-b36a-46c7-ba14-f51042b426fd'; // Replace with your Infobip API key
                                    $baseUrl = 'https://e5rng1.api.infobip.com'; // Replace with your base URL
                                    $sender = '447491163443'; // Replace with your approved sender ID

                                    $data = [
                                        "messages" => [
                                            [
                                                "from" => $sender,
                                                "destinations" => [
                                                    ["to" => $number]
                                                ],
                                                "text" => $message
                                            ]
                                        ]
                                    ];

                                    $ch = curl_init("$baseUrl/sms/2/text/advanced");
                                    curl_setopt($ch, CURLOPT_HTTPHEADER, [
                                        "Authorization: App $infobipApiKey",
                                        "Content-Type: application/json",
                                        "Accept: application/json"
                                    ]);
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                    curl_setopt($ch, CURLOPT_POST, true);
                                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                                    $response = curl_exec($ch);
                                    curl_close($ch);

                                    return $response;
                                }

                                date_default_timezone_set('Asia/Manila');
                                $today = date('Y-m-d');

                                $sql = "SELECT * FROM appointments ORDER BY appointment_date DESC";
                                $result = $conn->query($sql);
                                ?>

                                <div class="card-body">
                                    <div class="table-responsive mt-3">
                                        <table class="table table-bordered">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>First Name</th>
                                                    <th>Middle Name</th>
                                                    <th>Last Name</th>
                                                    <th>Contact</th>
                                                    <th>Age</th>
                                                    <th>Sex</th>
                                                    <th>Service</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if ($result->num_rows > 0): ?>
                                                    <?php while ($row = $result->fetch_assoc()): ?>
                                                        <?php
                                                        $appointmentDate = date('Y-m-d', strtotime($row['appointment_date']));
                                                        if ($appointmentDate === $today && $row['reminder_sent'] == 0) {
                                                            $contact = $row['contact'];
                                                            if (preg_match('/^09\d{9}$/', $contact)) {
                                                                // Format the contact number to international format
                                                                $number = '+63' . substr($contact, 1);
                                                                $message = "Hi {$row['first_name']}, this is a reminder that you have an appointment today ({$appointmentDate}).";

                                                                // Send SMS using Infobip API
                                                                sendInfobipSMS($number, $message);

                                                                // Update reminder_sent to 1 after sending the SMS
                                                                $conn->query("UPDATE appointments SET reminder_sent = 1 WHERE id = {$row['id']}");
                                                            }
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td><?= $row['id']; ?></td>
                                                            <td><?= $row['first_name']; ?></td>
                                                            <td><?= $row['middle_name']; ?></td>
                                                            <td><?= $row['last_name']; ?></td>
                                                            <td><?= $row['contact']; ?></td>
                                                            <td><?= $row['age']; ?></td>
                                                            <td><?= $row['sex']; ?></td>
                                                            <td><?= $row['service']; ?></td>
                                                            <td><?= $row['appointment_date']; ?></td>
                                                            <td>
                                                                <button class="btn btn-warning btn-sm edit-btn"
                                                                    data-id="<?= $row['id']; ?>"
                                                                    data-firstname="<?= $row['first_name']; ?>"
                                                                    data-middlename="<?= $row['middle_name']; ?>"
                                                                    data-lastname="<?= $row['last_name']; ?>"
                                                                    data-contact="<?= $row['contact']; ?>"
                                                                    data-age="<?= $row['age']; ?>"
                                                                    data-sex="<?= $row['sex']; ?>"
                                                                    data-service="<?= $row['service']; ?>"
                                                                    data-date="<?= $row['appointment_date']; ?>">
                                                                    <i class="fas fa-edit"></i>
                                                                </button>
                                                                <a href="php/delete_appointment.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this appointment?');">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="10" class="text-center">No appointments found.</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>


                            </div>

                            <style>
                                @keyframes fadeIn {
                                    from {
                                        opacity: 0;
                                        transform: translateY(-10px);
                                    }

                                    to {
                                        opacity: 1;
                                        transform: translateY(0);
                                    }
                                }
                            </style>

                            <div class="modal fade" id="editAppointmentModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true" style="animation: fadeIn 0.3s ease-out;">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editModalLabel">Edit Appointment</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="editAppointmentForm" action="php/update_appointment.php" method="POST">
                                                <input type="hidden" name="id" id="edit-id">
                                                <div class="form-group">
                                                    <label>First Name</label>
                                                    <input type="text" class="form-control" name="first_name" id="edit-firstname" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Middle Name</label>
                                                    <input type="text" class="form-control" name="middle_name" id="edit-middlename">
                                                </div>
                                                <div class="form-group">
                                                    <label>Last Name</label>
                                                    <input type="text" class="form-control" name="last_name" id="edit-lastname" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Contact</label>
                                                    <input type="text" class="form-control" name="contact" id="edit-contact" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Age</label>
                                                    <input type="number" class="form-control" name="age" id="edit-age" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Sex</label>
                                                    <select class="form-control" name="sex" id="edit-sex" required>
                                                        <option value="Male">Male</option>
                                                        <option value="Female">Female</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="service" class="form-label">Service</label>
                                                    <select class="form-select" id="edit-service" name="service" required>
                                                        <option value="Dental Checkup">Dental Checkup</option>
                                                        <option value="General Consultation">General Consultation</option>
                                                        <option value="Eye Examination">Eye Examination</option>
                                                        <option value="Physical Therapy">Physical Therapy</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label>Appointment Date</label>
                                                    <input type="date" class="form-control" name="appointment_date" id="edit-date" required>
                                                </div>
                                                <div class="d-flex justify-content-center mt-3">
                                                    <button type="submit" class="btn btn-primary w-50">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-arrow-repeat me-2" viewBox="0 0 16 16">
                                                            <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9" />
                                                            <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z" />
                                                        </svg>
                                                    </button>
                                                </div>



                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    const editButtons = document.querySelectorAll(".edit-btn");

                                    editButtons.forEach(button => {
                                        button.addEventListener("click", function() {
                                            const id = this.getAttribute("data-id");
                                            const firstName = this.getAttribute("data-firstname");
                                            const middleName = this.getAttribute("data-middlename");
                                            const lastName = this.getAttribute("data-lastname");
                                            const contact = this.getAttribute("data-contact");
                                            const age = this.getAttribute("data-age");
                                            const sex = this.getAttribute("data-sex");
                                            const service = this.getAttribute("data-service");
                                            const date = this.getAttribute("data-date");

                                            document.getElementById("edit-id").value = id;
                                            document.getElementById("edit-firstname").value = firstName;
                                            document.getElementById("edit-middlename").value = middleName;
                                            document.getElementById("edit-lastname").value = lastName;
                                            document.getElementById("edit-contact").value = contact;
                                            document.getElementById("edit-age").value = age;
                                            document.getElementById("edit-sex").value = sex;
                                            document.getElementById("edit-service").value = service;
                                            document.getElementById("edit-date").value = date;

                                            $("#editAppointmentModal").modal("show");
                                        });
                                    });
                                });
                            </script>


                        </div>

                    </div>

                </div>


            </div>

        </div>


    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>


    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>