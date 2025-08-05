<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit();
}

$first_name = $_SESSION['first_name'] ?? '';
$middle_name = $_SESSION['middle_name'] ?? '';
$last_name = $_SESSION['last_name'] ?? '';
$contact = $_SESSION['contact'] ?? '';
$age = $_SESSION['age'] ?? '';
$sex = $_SESSION['sex'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>MEDICAL SYSTEM</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <div id="wrapper">

        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-text mx-3">MEDICAL SYSTEM</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item active">
                <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Manage Appointment:</h6>
                        <a class="collapse-item active" href="guest.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar-week" viewBox="0 0 16 16">
                                <path d="M11 6.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-5 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5z" />
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                            </svg>
                            Appointment
                        </a>

                        <a class="collapse-item" href="guest_payment.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-credit-card-2-back" viewBox="0 0 16 16">
                                <path d="M11 5.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5z" />
                                <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zm13 2v5H1V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1m-1 9H2a1 1 0 0 1-1-1v-1h14v1a1 1 0 0 1-1 1" />
                            </svg>
                            Payment
                        </a>
                        <a class="collapse-item" href="message.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chat-dots" viewBox="0 0 16 16">
                                <path d="M5 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0m4 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0m3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2" />
                                <path d="m2.165 15.803.02-.004c1.83-.363 2.948-.842 3.468-1.105A9 9 0 0 0 8 15c4.418 0 8-3.134 8-7s-3.582-7-8-7-8 3.134-8 7c0 1.76.743 3.37 1.97 4.6a10.4 10.4 0 0 1-.524 2.318l-.003.011a11 11 0 0 1-.244.637c-.079.186.074.394.273.362a22 22 0 0 0 .693-.125m.8-3.108a1 1 0 0 0-.287-.801C1.618 10.83 1 9.468 1 8c0-3.192 3.004-6 7-6s7 2.808 7 6-3.004 6-7 6a8 8 0 0 1-2.088-.272 1 1 0 0 0-.711.074c-.387.196-1.24.57-2.634.893a11 11 0 0 0 .398-2" />
                            </svg>
                            Message
                        </a>
                    </div>
                </div>
            </li>

            <hr class="sidebar-divider">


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
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Guest</span>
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
                                    <h6 class="m-0 font-weight-bold text-primary">Send Appointment</h6>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title">Send Appointment Request</h5>
                                    <form action="php/guest_submit.php" method="POST">
                                        <div class="mb-3">
                                            <label for="firstName" class="form-label">First Name</label>
                                            <input type="text" class="form-control" id="firstName" name="firstName" value="<?php echo htmlspecialchars($first_name); ?>" required readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="middleName" class="form-label">Middle Name</label>
                                            <input type="text" class="form-control" id="middleName" name="middleName" value="<?php echo htmlspecialchars($middle_name); ?>" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="lastName" class="form-label">Last Name</label>
                                            <input type="text" class="form-control" id="lastName" name="lastName" value="<?php echo htmlspecialchars($last_name); ?>" required readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="contact" class="form-label">Contact</label>
                                            <input type="text" class="form-control" id="contact" name="contact" value="<?php echo htmlspecialchars($contact); ?>" required readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="age" class="form-label">Age</label>
                                            <input type="number" class="form-control" id="age" name="age" value="<?php echo htmlspecialchars($age); ?>" required readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="sex" class="form-label">Sex</label>
                                            <select class="form-select" id="sex" name="sex_display" disabled>
                                                <option value="Male" <?php echo ($sex === 'Male') ? 'selected' : ''; ?>>Male</option>
                                                <option value="Female" <?php echo ($sex === 'Female') ? 'selected' : ''; ?>>Female</option>
                                                <option value="Other" <?php echo ($sex === 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                            <input type="hidden" name="sex" value="<?php echo $sex; ?>">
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
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </form>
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

                                <script>
                                    document.getElementById('date').setAttribute('min', new Date().toISOString().split('T')[0]);
                                </script>



                            </div>


                        </div>

                        <div class="col-lg-6">

                            <?php
                            include 'database.php';


                            $loggedInFirstName = $_SESSION['first_name'] ?? '';
                            $loggedInMiddleName = $_SESSION['middle_name'] ?? '';
                            $loggedInLastName = $_SESSION['last_name'] ?? '';

                            $sql = "SELECT * FROM pending_appointment 
        WHERE first_name = ? 
        AND middle_name = ? 
        AND last_name = ? 
        ORDER BY appointment_date DESC";

                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("sss", $loggedInFirstName, $loggedInMiddleName, $loggedInLastName);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            ?>

                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Appointment Requests</h6>
                                </div>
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
                                                                <a href="php/guest_delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this appointment?');">
                                                                    <i class="fas fa-trash"></i>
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
                            </div>
                            <?php

                            include 'database.php';

                            $user_first_name = "";
                            $user_middle_name = "";
                            $user_last_name = "";

                            if (isset($_SESSION['user_id'])) {
                                $user_id = $_SESSION['user_id'];
                                $sql = "SELECT first_name, middle_name, last_name FROM account WHERE id = ?";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("i", $user_id);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                if ($row = $result->fetch_assoc()) {
                                    $user_first_name = $row['first_name'];
                                    $user_middle_name = $row['middle_name'];
                                    $user_last_name = $row['last_name'];
                                }
                                $stmt->close();
                            }


                            $sql = "SELECT first_name, middle_name, last_name, contact, age, sex, service, appointment_date, created_at 
        FROM appointments 
        WHERE first_name = ? AND middle_name = ? AND last_name = ? 
        ORDER BY created_at DESC 
        LIMIT 3";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("sss", $user_first_name, $user_middle_name, $user_last_name);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            ?>

                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Here are your latest 3 accepted appointments:</h6>
                                </div>
                                <div class="card-body">
                                    <?php if ($result->num_rows > 0) { ?>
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
                                    <?php } else { ?>
                                        <p class="text-center">No appointments found.</p>
                                    <?php } ?>
                                </div>
                            </div>

                            <?php

                            $stmt->close();
                            $conn->close();
                            ?>


                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Medical Calendar</h6>
                                </div>
                                <div class="card-body">
                                    <div id="calendar"></div>
                                </div>
                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    var calendarEl = document.getElementById('calendar');

                                    var calendar = new FullCalendar.Calendar(calendarEl, {
                                        initialView: 'dayGridMonth',
                                        headerToolbar: {
                                            left: 'prev,next today',
                                            center: 'title',
                                            right: 'dayGridMonth,timeGridWeek,timeGridDay'
                                        },
                                        events: 'php/get_calendar_data.php',
                                        eventClick: function(info) {
                                            var eventTitle = info.event.title;
                                            var eventDescription = info.event.extendedProps.description;

                                            alert(eventTitle + "\n" + eventDescription);
                                        },
                                        eventContent: function(arg) {
                                            let customHtml = document.createElement("div");
                                            customHtml.innerHTML = `<b>${arg.event.title}</b><br><small>${arg.event.extendedProps.description}</small>`;
                                            return {
                                                domNodes: [customHtml]
                                            };
                                        }
                                    });

                                    calendar.render();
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

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>