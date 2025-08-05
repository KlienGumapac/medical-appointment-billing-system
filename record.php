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

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-text mx-3">MEDICAL SYSTEM</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <hr class="sidebar-divider">

            <li class="nav-item active">

                <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Manage Appointment:</h6>
                        <a class="collapse-item" href="doctor.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar-week" viewBox="0 0 16 16">
                                <path d="M11 6.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-5 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5z" />
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                            </svg>
                            Appointment
                        </a>

                        <a class="collapse-item active" href="record.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-folder2-open" viewBox="0 0 16 16">
                                <path d="M1 3.5A1.5 1.5 0 0 1 2.5 2h2.764c.958 0 1.76.56 2.311 1.184C7.985 3.648 8.48 4 9 4h4.5A1.5 1.5 0 0 1 15 5.5v.64c.57.265.94.876.856 1.546l-.64 5.124A2.5 2.5 0 0 1 12.733 15H3.266a2.5 2.5 0 0 1-2.481-2.19l-.64-5.124A1.5 1.5 0 0 1 1 6.14zM2 6h12v-.5a.5.5 0 0 0-.5-.5H9c-.964 0-1.71-.629-2.174-1.154C6.374 3.334 5.82 3 5.264 3H2.5a.5.5 0 0 0-.5.5zm-.367 1a.5.5 0 0 0-.496.562l.64 5.124A1.5 1.5 0 0 0 3.266 14h9.468a1.5 1.5 0 0 0 1.489-1.314l.64-5.124A.5.5 0 0 0 14.367 7z" />
                            </svg>
                            Record
                        </a>

                        <a class="collapse-item" href="docmessage.php">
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




                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">DOCTOR</span>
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

                        $unpaid_query = "SELECT COUNT(*) as unpaid_count FROM record WHERE status = 'Unpaid'";
                        $unpaid_result = mysqli_query($conn, $unpaid_query);
                        $unpaid_row = mysqli_fetch_assoc($unpaid_result);
                        $unpaid_count = $unpaid_row['unpaid_count'];
                        ?>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Unpaid Bills</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php echo $unpaid_count; ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-cash text-gray-300" viewBox="0 0 16 16">
                                                <path d="M8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                                                <path d="M0 4a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V6a2 2 0 0 1-2-2z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php

                        include 'database.php';

                        $query = "SELECT COUNT(*) AS paid_count FROM record WHERE status = 'Paid'";
                        $result = mysqli_query($conn, $query);

                        $row = mysqli_fetch_assoc($result);
                        $paid_count = $row['paid_count'];
                        ?>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Paid Bills
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php echo number_format($paid_count); ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-cash-coin" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M11 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8m5-4a5 5 0 1 1-10 0 5 5 0 0 1 10 0" />
                                                <path d="M9.438 11.944c.047.596.518 1.06 1.363 1.116v.44h.375v-.443c.875-.061 1.386-.529 1.386-1.207 0-.618-.39-.936-1.09-1.1l-.296-.07v-1.2c.376.043.614.248.671.532h.658c-.047-.575-.54-1.024-1.329-1.073V8.5h-.375v.45c-.747.073-1.255.522-1.255 1.158 0 .562.378.92 1.007 1.066l.248.061v1.272c-.384-.058-.639-.27-.696-.563h-.668zm1.36-1.354c-.369-.085-.569-.26-.569-.522 0-.294.216-.514.572-.578v1.1zm.432.746c.449.104.655.272.655.569 0 .339-.257.571-.709.614v-1.195z" />
                                                <path d="M1 0a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h4.083q.088-.517.258-1H3a2 2 0 0 0-2-2V3a2 2 0 0 0 2-2h10a2 2 0 0 0 2 2v3.528c.38.34.717.728 1 1.154V1a1 1 0 0 0-1-1z" />
                                                <path d="M9.998 5.083 10 5a2 2 0 1 0-3.132 1.65 6 6 0 0 1 3.13-1.567" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <?php

                        include 'database.php';

                        $query_guest = "SELECT COUNT(*) AS guest_count FROM account WHERE user_type = 'Guest'";
                        $result_guest = mysqli_query($conn, $query_guest);

                        $row_guest = mysqli_fetch_assoc($result_guest);
                        $guest_count = $row_guest['guest_count'];
                        ?>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Patient Count</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php echo $guest_count; ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">

                                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-people" viewBox="0 0 16 16">
                                                <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-lg-6">

                            <?php
                            include 'database.php';

                            // Select records from the 'record' table
                            $sql = "SELECT id, first_name, middle_name, last_name, contact, age, sex, service, appointment_date, status 
        FROM record ORDER BY appointment_date ASC";
                            $result = $conn->query($sql);

                            ?>

                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Billing</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%" cellspacing="0">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th>Appointment ID</th>
                                                    <th>First Name</th>
                                                    <th>Middle Name</th>
                                                    <th>Last Name</th>
                                                    <th>Contact</th>
                                                    <th>Age</th>
                                                    <th>Sex</th>
                                                    <th>Service</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($row = $result->fetch_assoc()) {
                                                    // Check if there's a matching record in paid_appointments
                                                    $stmt = $conn->prepare("SELECT id FROM paid_appointments WHERE first_name = ? AND middle_name = ? AND last_name = ? AND contact = ? AND age = ? AND sex = ? AND service = ? AND appointment_date = ?");
                                                    $stmt->bind_param("ssssssss", $row['first_name'], $row['middle_name'], $row['last_name'], $row['contact'], $row['age'], $row['sex'], $row['service'], $row['appointment_date']);
                                                    $stmt->execute();
                                                    $stmt->store_result();

                                                    // If a match is found, update the status to 'Paid' in the record table
                                                    if ($stmt->num_rows > 0 && $row['status'] != 'Paid') {
                                                        $updateStmt = $conn->prepare("UPDATE record SET status = 'Paid' WHERE id = ?");
                                                        $updateStmt->bind_param("i", $row['id']);
                                                        $updateStmt->execute();
                                                        $updateStmt->close();
                                                    }

                                                    $stmt->close();
                                                ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['first_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['middle_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['last_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['contact']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['age']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['sex']); ?></td>
                                                        <td><?php echo htmlspecialchars($row['service']); ?></td>
                                                        <td><?php echo date("Y-m-d", strtotime($row['appointment_date'])); ?></td>
                                                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                                                        <td>
                                                            <button class="btn btn-primary btn-sm" title="Send billing" onclick="openModal(
        '<?php echo $row['first_name']; ?>',
        '<?php echo $row['middle_name']; ?>',
        '<?php echo $row['last_name']; ?>',
        '<?php echo $row['contact']; ?>',
        '<?php echo $row['age']; ?>',
        '<?php echo $row['sex']; ?>',
        '<?php echo $row['service']; ?>',
        '<?php echo date("Y-m-d", strtotime($row['appointment_date'])); ?>'
    )">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
                                                                    <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L1.591 6.602l4.339 2.76z" />
                                                                </svg>
                                                            </button>

                                                            <?php if ($row['status'] == 'Paid') { ?>
                                                                <button class="btn btn-success btn-sm mt-1" title="Print Receipt" onclick="printReceipt(
            '<?php echo $row['id']; ?>',
            '<?php echo $row['first_name']; ?>',
            '<?php echo $row['middle_name']; ?>',
            '<?php echo $row['last_name']; ?>',
            '<?php echo $row['contact']; ?>',
            '<?php echo $row['age']; ?>',
            '<?php echo $row['sex']; ?>',
            '<?php echo $row['service']; ?>',
            '<?php echo date("Y-m-d", strtotime($row['appointment_date'])); ?>'
        )">
                                                                    🧾
                                                                </button>
                                                            <?php } ?>
                                                        </td>

                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <script>
                                function printReceipt(id, firstName, middleName, lastName, contact, age, sex, service, date) {
                                    const fullName = `${firstName} ${middleName} ${lastName}`;
                                    const receiptWindow = window.open('', '_blank');
                                    receiptWindow.document.write(`
        <html>
        <head>
            <title>Official Receipt</title>
            <style>
                body {
                    font-family: 'Courier New', Courier, monospace;
                    padding: 40px;
                    max-width: 600px;
                    margin: auto;
                    background: #fff;
                    color: #000;
                    border: 1px solid #ccc;
                }
                .receipt-header {
                    text-align: center;
                    border-bottom: 1px dashed #000;
                    padding-bottom: 10px;
                }
                .receipt-header h2 {
                    margin: 0;
                    font-size: 24px;
                }
                .receipt-header small {
                    display: block;
                    margin-top: 4px;
                    font-size: 12px;
                }
                .receipt-body {
                    margin-top: 20px;
                }
                .receipt-body table {
                    width: 100%;
                    font-size: 14px;
                    border-collapse: collapse;
                }
                .receipt-body td {
                    padding: 6px 0;
                }
                .receipt-footer {
                    margin-top: 30px;
                    font-size: 13px;
                    text-align: center;
                    border-top: 1px dashed #000;
                    padding-top: 10px;
                }
                .signature {
                    margin-top: 40px;
                    display: flex;
                    justify-content: space-between;
                    font-size: 13px;
                }
                .signature div {
                    width: 45%;
                    text-align: center;
                }
                .signature-line {
                    border-top: 1px solid #000;
                    margin-top: 40px;
                    width: 80%;
                    margin-left: auto;
                    margin-right: auto;
                }
            </style>
        </head>
        <body>
            <div class="receipt-header">
                <h2>Medical Care Center</h2>
                <small>Sampaguita Street, Polomolok South Cotabato. PH | Num: 09932213321</small>
                <small>Official Receipt</small>
            </div>

            <div class="receipt-body">
                <table>
                    <tr><td><strong>Receipt No:</strong></td><td>#${id}</td></tr>
                    <tr><td><strong>Name:</strong></td><td>${fullName}</td></tr>
                    <tr><td><strong>Contact:</strong></td><td>${contact}</td></tr>
                    <tr><td><strong>Age / Sex:</strong></td><td>${age} / ${sex}</td></tr>
                    <tr><td><strong>Service Rendered:</strong></td><td>${service}</td></tr>
                    <tr><td><strong>Date of Appointment:</strong></td><td>${date}</td></tr>
                    <tr><td><strong>Status:</strong></td><td>Paid</td></tr>
                </table>
            </div>

            <div class="signature">
                <div>
                    ___________________________<br>
                    Client's Signature
                </div>
                <div>
                    ___________________________<br>
                    Authorized Personnel
                </div>
            </div>

            <div class="receipt-footer">
                <p>Thank you for trusting Dental Care Center!</p>
                <p>This serves as your official proof of payment.</p>
            </div>
        </body>
        </html>
    `);
                                    receiptWindow.document.close();
                                    receiptWindow.focus();
                                    receiptWindow.print();
                                }
                            </script>



                            <?php $conn->close(); ?>


                            <div class="modal fade" id="billingModal" tabindex="-1" role="dialog" aria-labelledby="billingModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title" id="billingModalLabel"><i class="fas fa-receipt"></i> Billing Details</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="billingForm" method="POST" action="php/send_billing.php">
                                            <div class="modal-body">
                                                <div class="container">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <p><strong>First Name:</strong> <span id="modalFirstName"></span></p>
                                                            <p><strong>Middle Name:</strong> <span id="modalMiddleName"></span></p>
                                                            <p><strong>Last Name:</strong> <span id="modalLastName"></span></p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><strong>Contact:</strong> <span id="modalContact"></span></p>
                                                            <p><strong>Age:</strong> <span id="modalAge"></span></p>
                                                            <p><strong>Sex:</strong> <span id="modalSex"></span></p>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <p><strong>Service:</strong> <span id="modalService" class="text-primary"></span></p>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <p><strong>Appointment Date:</strong> <span id="modalAppointmentDate"></span></p>
                                                            <input type="hidden" name="appointment_date" id="billingAppointmentDate">

                                                        </div>
                                                    </div>

                                                    <hr>
                                                    <div class="row text-center">
                                                        <div class="col-md-12">
                                                            <h4 class="font-weight-bold">Total Amount: ₱<span id="modalTotal" class="text-danger"></span></h4>
                                                        </div>
                                                    </div>
                                                </div>

                                                <input type="hidden" name="first_name" id="billingFirstName">
                                                <input type="hidden" name="middle_name" id="billingMiddleName">
                                                <input type="hidden" name="last_name" id="billingLastName">
                                                <input type="hidden" name="contact" id="billingContact">
                                                <input type="hidden" name="age" id="billingAge">
                                                <input type="hidden" name="sex" id="billingSex">
                                                <input type="hidden" name="service" id="billingService">
                                                <input type="hidden" name="total_amount" id="billingTotal">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Send</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <script>
                                function openModal(first_name, middle_name, last_name, contact, age, sex, service, appointment_date) {

                                    document.getElementById('modalFirstName').innerText = first_name;
                                    document.getElementById('modalMiddleName').innerText = middle_name;
                                    document.getElementById('modalLastName').innerText = last_name;
                                    document.getElementById('modalContact').innerText = contact;
                                    document.getElementById('modalAge').innerText = age;
                                    document.getElementById('modalSex').innerText = sex;
                                    document.getElementById('modalService').innerText = service;
                                    document.getElementById('modalAppointmentDate').innerText = appointment_date;

                                    let prices = {
                                        "Dental Checkup": 500,
                                        "General Consultation": 1000,
                                        "Eye Examination": 1500,
                                        "Physical Therapy": 1500
                                    };
                                    let totalAmount = prices[service] || 0;
                                    document.getElementById('modalTotal').innerText = totalAmount;

                                    document.getElementById('billingFirstName').value = first_name;
                                    document.getElementById('billingMiddleName').value = middle_name;
                                    document.getElementById('billingLastName').value = last_name;
                                    document.getElementById('billingContact').value = contact;
                                    document.getElementById('billingAge').value = age;
                                    document.getElementById('billingSex').value = sex;
                                    document.getElementById('billingService').value = service;
                                    document.getElementById('billingTotal').value = totalAmount;
                                    document.getElementById('billingAppointmentDate').value = appointment_date;

                                    $('#billingModal').modal('show');
                                }
                            </script>




                        </div>

                        <div class="col-lg-6">

                            <?php
                            include 'database.php';

                            $query = "SELECT first_name, middle_name, last_name, contact, age, sex FROM account WHERE user_type = 'Guest'";
                            $result = mysqli_query($conn, $query);
                            ?>

                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Patients List</h6>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group">
                                        <?php while ($row = mysqli_fetch_assoc($result)) {
                                            $first_name = $row['first_name'];
                                            $middle_name = $row['middle_name'];
                                            $last_name = $row['last_name'];
                                            $contact = $row['contact'];
                                            $age = $row['age'];
                                            $sex = $row['sex'];

                                            $modal_id = htmlspecialchars($first_name . $middle_name . $last_name . $age);

                                            $appointment_query = "SELECT COUNT(*) as appointment_count FROM record WHERE first_name = ? AND middle_name = ? AND last_name = ? AND contact = ? AND age = ? AND sex = ?";
                                            $stmt = $conn->prepare($appointment_query);
                                            $stmt->bind_param("ssssss", $first_name, $middle_name, $last_name, $contact, $age, $sex);
                                            $stmt->execute();
                                            $appointment_result = $stmt->get_result();
                                            $appointment_row = $appointment_result->fetch_assoc();
                                            $appointment_count = $appointment_row['appointment_count'];
                                            $stmt->close();
                                        ?>
                                            <li class="list-group-item">
                                                <strong><?php echo htmlspecialchars("$first_name $middle_name $last_name"); ?></strong><br>
                                                <small>Contact: <?php echo htmlspecialchars($contact); ?></small><br>
                                                <small>Age: <?php echo htmlspecialchars($age); ?> | Sex: <?php echo htmlspecialchars($sex); ?></small><br>
                                                <button class="btn btn-primary btn-sm mt-2" data-toggle="modal" data-target="#patientModal<?php echo $modal_id; ?>">View More</button>
                                            </li>

                                            <div class="modal fade" id="patientModal<?php echo $modal_id; ?>" tabindex="-1" role="dialog" aria-labelledby="patientModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title" id="patientModalLabel">
                                                                <i class="fas fa-user"></i> Patient Details
                                                            </h5>
                                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="container">
                                                                <div class="row mb-3">
                                                                    <div class="col-md-6">
                                                                        <p><strong>First Name:</strong> <?php echo htmlspecialchars($first_name); ?></p>
                                                                        <p><strong>Middle Name:</strong> <?php echo htmlspecialchars($middle_name); ?></p>
                                                                        <p><strong>Last Name:</strong> <?php echo htmlspecialchars($last_name); ?></p>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <p><strong>Contact:</strong> <?php echo htmlspecialchars($contact); ?></p>
                                                                        <p><strong>Age:</strong> <?php echo htmlspecialchars($age); ?></p>
                                                                        <p><strong>Sex:</strong> <?php echo htmlspecialchars($sex); ?></p>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                                <div class="row text-center">
                                                                    <div class="col-md-12">
                                                                        <h5 class="font-weight-bold">Total Appointments: <span class="text-danger"><?php echo htmlspecialchars($appointment_count); ?></span></h5>
                                                                        <button class="btn btn-info mt-3" data-toggle="modal" data-target="#appointmentModal<?php echo $modal_id; ?>">
                                                                            <i class="fas fa-calendar"></i> View All Appointments
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                <i class="fas fa-times"></i> Close
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal fade" id="appointmentModal<?php echo $modal_id; ?>" tabindex="-1" role="dialog" aria-labelledby="appointmentModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-info text-white">
                                                            <h5 class="modal-title" id="appointmentModalLabel">
                                                                <i class="fas fa-calendar-alt"></i> Appointment Records
                                                            </h5>
                                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered">
                                                                    <thead class="thead-light">
                                                                        <tr>
                                                                            <th>Service</th>
                                                                            <th>Appointment Date</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php

                                                                        $records_query = "SELECT service, appointment_date FROM record WHERE first_name = ? AND middle_name = ? AND last_name = ? ORDER BY appointment_date DESC";
                                                                        $stmt = $conn->prepare($records_query);
                                                                        $stmt->bind_param("sss", $first_name, $middle_name, $last_name);
                                                                        $stmt->execute();
                                                                        $records_result = $stmt->get_result();

                                                                        if ($records_result->num_rows > 0) {
                                                                            while ($record = $records_result->fetch_assoc()) {
                                                                                $appointment_date = date("Y-m-d", strtotime($record['appointment_date']));
                                                                                echo "<tr>
                                                            <td>" . htmlspecialchars($record['service']) . "</td>
                                                            <td>" . htmlspecialchars($appointment_date) . "</td>
                                                          </tr>";
                                                                            }
                                                                        } else {
                                                                            echo "<tr><td colspan='2' class='text-center'>No appointments found.</td></tr>";
                                                                        }
                                                                        $stmt->close();
                                                                        ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                <i class="fas fa-times"></i> Close
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php } ?>
                                    </ul>
                                    <?php if (mysqli_num_rows($result) == 0) { ?>
                                        <p class="mt-3">No patients found.</p>
                                    <?php } ?>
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