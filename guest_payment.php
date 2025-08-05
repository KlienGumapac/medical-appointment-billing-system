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
                <div class="sidebar-brand-text mx-3">MEDICAL SYSTEM </div>
            </a>

            <li class="nav-item active">
                <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Manage Appointment:</h6>
                        <a class="collapse-item " href="guest.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar-week" viewBox="0 0 16 16">
                                <path d="M11 6.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-5 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5z" />
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                            </svg>
                            Appointment
                        </a>

                        <a class="collapse-item active" href="guest_payment.php">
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

                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">MEDICAL SYSTEM</h1>
                    </div>

                    <div class="row">
                        <?php
                        include 'database.php';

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

                        $sql = "SELECT COUNT(*) AS unpaid_count FROM pending_billing
        WHERE first_name = ? AND middle_name = ? AND last_name = ? 
        AND contact = ? AND age = ? AND sex = ? AND status = 'pending'";

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("ssssss", $first_name, $middle_name, $last_name, $contact, $age, $sex);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $row = $result->fetch_assoc();

                        $unpaid_count = $row['unpaid_count'] ?? 0;

                        $stmt->close();
                        ?>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Unpaid Appointment</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php echo $unpaid_count; ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php
                        include 'database.php';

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

                        $sql = "SELECT COUNT(*) AS paid_count FROM paid_appointments 
        WHERE first_name = ? AND middle_name = ? AND last_name = ? 
        AND contact = ? AND age = ? AND sex = ? AND payment_status = 'Paid'";

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("ssssss", $first_name, $middle_name, $last_name, $contact, $age, $sex);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $row = $result->fetch_assoc();

                        $paid_count = $row['paid_count'] ?? 0;

                        $stmt->close();
                        ?>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Paid Appointment</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php echo $paid_count; ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">SAMPLE
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">50%</div>
                                                </div>
                                                <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-info" role="progressbar"
                                                            style="width: 50%" aria-valuenow="50" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                SAMPLE</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">18</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-lg-6">

                            <?php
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

                            include 'database.php';

                            $sql = "SELECT first_name, middle_name, last_name, contact, age, sex, service, appointment_date, total_amount 
                            FROM pending_billing
                            WHERE first_name = ? AND middle_name = ? AND last_name = ? AND contact = ? AND age = ? AND sex = ? AND status = 'pending'";

                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("ssssss", $first_name, $middle_name, $last_name, $contact, $age, $sex);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            ?>

                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Unpaid Appointments</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>First Name</th>
                                                    <th>Middle Name</th>
                                                    <th>Last Name</th>
                                                    <th>Contact</th>
                                                    <th>Age</th>
                                                    <th>Sex</th>
                                                    <th>Service</th>
                                                    <th>Appointment Date</th>
                                                    <th>Total Amount</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($row = $result->fetch_assoc()) { ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($row['first_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['middle_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['last_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['contact']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['age']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['sex']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['service']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['total_amount']); ?></td>
                                                        <td>
                                                            <button class="btn btn-primary btn-sm" onclick="openPaymentModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                                                                Pay
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title" id="paymentModalLabel">
                                                <i class="fas fa-credit-card"></i> Payment Details
                                            </h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="container">
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <p><strong>First Name:</strong> <span id="firstName"></span></p>
                                                        <p><strong>Middle Name:</strong> <span id="middleName"></span></p>
                                                        <p><strong>Last Name:</strong> <span id="lastName"></span></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>Contact:</strong> <span id="contact"></span></p>
                                                        <p><strong>Age:</strong> <span id="age"></span></p>
                                                        <p><strong>Sex:</strong> <span id="sex"></span></p>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row mb-3">
                                                    <div class="col-md-12">
                                                        <p><strong>Service:</strong> <span id="serviceName"></span></p>
                                                        <p><strong>Appointment Date:</strong> <span id="appointmentDate"></span></p>
                                                        <p><strong>Total Amount:</strong> ₱<span id="totalAmount"></span></p>
                                                    </div>
                                                </div>
                                                <hr>
                                                <h5>Select Payment Method</h5>
                                                <div class="form-group">
                                                    <label><input type="radio" name="payment_method" value="Debit Card" onchange="togglePaymentFields('Debit Card')"> Debit Card</label>
                                                </div>
                                                <div class="form-group">
                                                    <label><input type="radio" name="payment_method" value="Credit Card" onchange="togglePaymentFields('Credit Card')"> Credit Card</label>
                                                </div>
                                                <div class="form-group">
                                                    <label><input type="radio" name="payment_method" value="GCash" onchange="togglePaymentFields('GCash')"> GCash</label>
                                                </div>

                                                <div id="debitCardFields" style="display: none;">
                                                    <label for="cardNumber">Card Number:</label>
                                                    <input type="text" id="cardNumber" class="form-control" placeholder="Enter card number">
                                                    <label for="ccv">CCV:</label>
                                                    <input type="text" id="ccv" class="form-control" placeholder="Enter CCV">
                                                    <label for="password">Password:</label>
                                                    <input type="password" id="password" class="form-control" placeholder="Enter card password">
                                                </div>

                                                <div id="creditCardFields" style="display: none;">
                                                    <label for="cardNumber">Card Number:</label>
                                                    <input type="text" id="cardNumber" class="form-control" placeholder="Enter card number">
                                                    <label for="ccv">CCV:</label>
                                                    <input type="text" id="ccv" class="form-control" placeholder="Enter CCV">
                                                    <label for="password">Password:</label>
                                                    <input type="password" id="password" class="form-control" placeholder="Enter card password">
                                                </div>

                                                <div id="gcashFields" style="display: none;">
                                                    <label for="gcashNumber">GCash Number:</label>
                                                    <input type="text" id="gcashNumber" class="form-control" placeholder="Enter GCash number">
                                                    <label for="gcashPin">GCash PIN:</label>
                                                    <input type="password" id="gcashPin" class="form-control" placeholder="Enter GCash PIN">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-primary btn-sm" onclick="confirmPayment()">Confirm Payment</button>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                <i class="fas fa-times"></i> Close
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                function openPaymentModal(appointmentData) {

                                    document.getElementById('firstName').textContent = appointmentData.first_name;
                                    document.getElementById('middleName').textContent = appointmentData.middle_name;
                                    document.getElementById('lastName').textContent = appointmentData.last_name;
                                    document.getElementById('contact').textContent = appointmentData.contact;
                                    document.getElementById('age').textContent = appointmentData.age;
                                    document.getElementById('sex').textContent = appointmentData.sex;
                                    document.getElementById('serviceName').textContent = appointmentData.service;
                                    document.getElementById('appointmentDate').textContent = appointmentData.appointment_date;
                                    document.getElementById('totalAmount').textContent = appointmentData.total_amount;

                                    $('#paymentModal').modal('show');
                                }

                                function togglePaymentFields(paymentType) {

                                    document.getElementById('debitCardFields').style.display = 'none';
                                    document.getElementById('creditCardFields').style.display = 'none';
                                    document.getElementById('gcashFields').style.display = 'none';

                                    if (paymentType === 'Debit Card') {
                                        document.getElementById('debitCardFields').style.display = 'block';
                                    } else if (paymentType === 'Credit Card') {
                                        document.getElementById('creditCardFields').style.display = 'block';
                                    } else if (paymentType === 'GCash') {
                                        document.getElementById('gcashFields').style.display = 'block';
                                    }
                                }

                                function confirmPayment() {
                                    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
                                    if (!paymentMethod) {
                                        alert('Please select a payment method');
                                        return;
                                    }

                                    const paymentType = paymentMethod.value;

                                    const appointmentData = {
                                        first_name: document.getElementById('firstName').textContent,
                                        middle_name: document.getElementById('middleName').textContent,
                                        last_name: document.getElementById('lastName').textContent,
                                        contact: document.getElementById('contact').textContent,
                                        age: document.getElementById('age').textContent,
                                        sex: document.getElementById('sex').textContent,
                                        service: document.getElementById('serviceName').textContent,
                                        appointment_date: document.getElementById('appointmentDate').textContent,
                                        total_amount: document.getElementById('totalAmount').textContent,
                                        payment_method: paymentType
                                    };

                                    fetch('php/process_payment.php', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json'
                                            },
                                            body: JSON.stringify(appointmentData)
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                alert('Payment successful! The status has been updated.');

                                                window.location.href = 'guest_payment.php';
                                            } else {
                                                alert('There was an error processing the payment. Please try again.');
                                            }
                                        })
                                        .catch(error => {
                                            alert('An error occurred: ' + error.message);
                                        });
                                }
                            </script>

                            <?php
                            $stmt->close();
                            $conn->close();
                            ?>




                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">SAMPLE</h6>
                                </div>
                                <div class="card-body">
                                    SAMPLE
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-6">

                            <?php
                            // Check if user is logged in
                            if (!isset($_SESSION['user_id'])) {
                                echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
                                exit();
                            }

                            // Get session data
                            $first_name = $_SESSION['first_name'] ?? '';
                            $middle_name = $_SESSION['middle_name'] ?? '';
                            $last_name = $_SESSION['last_name'] ?? '';
                            $contact = $_SESSION['contact'] ?? '';
                            $age = $_SESSION['age'] ?? '';
                            $sex = $_SESSION['sex'] ?? '';

                            // Include database connection
                            include 'database.php';

                            // Query to fetch paid appointments
                            $sql = "SELECT first_name, middle_name, last_name, contact, age, sex, service, appointment_date, total_amount, payment_method, created_at
        FROM paid_appointments
        WHERE first_name = ? AND middle_name = ? AND last_name = ? AND contact = ? AND age = ? AND sex = ?";

                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("ssssss", $first_name, $middle_name, $last_name, $contact, $age, $sex);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            ?>
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Your Paid Appointments</h6>
                                </div>
                                <div class="card-body">
                                    <?php if ($result->num_rows > 0) { ?>
                                        <div class="list-group">
                                            <?php while ($row = $result->fetch_assoc()) { ?>
                                                <div class="list-group-item d-flex flex-column mb-3 p-4 border rounded-lg shadow-sm">
                                                    <div class="d-flex justify-content-between">
                                                        <strong class="h5"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']); ?></strong>
                                                        <span class="badge badge-success">Paid</span>
                                                    </div>
                                                    <p class="mb-2 text-muted">
                                                        <i class="fas fa-cogs"></i> Service: <?php echo htmlspecialchars($row['service']); ?>
                                                    </p>
                                                    <p class="mb-2">
                                                        <i class="fas fa-phone-alt"></i> Contact: <?php echo htmlspecialchars($row['contact']); ?>
                                                    </p>
                                                    <p class="mb-2">
                                                        <i class="fas fa-user"></i> Age: <?php echo htmlspecialchars($row['age']); ?> | Sex: <?php echo htmlspecialchars($row['sex']); ?>
                                                    </p>
                                                    <p class="mb-2">
                                                        <i class="fas fa-calendar-alt"></i> Appointment Date: <?php echo date("F j, Y g:i A", strtotime($row['appointment_date'])); ?>
                                                    </p>
                                                    <p class="mb-2">
                                                        <strong>Total Amount: </strong>₱<?php echo htmlspecialchars($row['total_amount']); ?>
                                                    </p>
                                                    <p class="mb-2">
                                                        <strong>Payment Method: </strong><?php echo htmlspecialchars($row['payment_method']); ?>
                                                    </p>
                                                    <p class="text-muted">
                                                        <small><i class="fas fa-clock"></i> Paid Time: <?php echo date("F j, Y g:i A", strtotime($row['created_at'])); ?></small>
                                                    </p>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    <?php } else { ?>
                                        <p class="text-center text-muted">No paid appointments found.</p>
                                    <?php } ?>
                                </div>
                            </div>


                            <?php
                            $stmt->close();
                            $conn->close();
                            ?>


                            <div class="card shadow mb-4">

                                <a href="#collapseCardExample" class="d-block card-header py-3" data-toggle="collapse"
                                    role="button" aria-expanded="true" aria-controls="collapseCardExample">
                                    <h6 class="m-0 font-weight-bold text-primary">CSAMPLE</h6>
                                </a>

                                <div class="collapse show" id="collapseCardExample">
                                    <div class="card-body">
                                        SAMPLE
                                    </div>
                                </div>
                            </div>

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

    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>