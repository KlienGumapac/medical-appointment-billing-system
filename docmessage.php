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

                        <a class="collapse-item" href="record.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-folder2-open" viewBox="0 0 16 16">
                                <path d="M1 3.5A1.5 1.5 0 0 1 2.5 2h2.764c.958 0 1.76.56 2.311 1.184C7.985 3.648 8.48 4 9 4h4.5A1.5 1.5 0 0 1 15 5.5v.64c.57.265.94.876.856 1.546l-.64 5.124A2.5 2.5 0 0 1 12.733 15H3.266a2.5 2.5 0 0 1-2.481-2.19l-.64-5.124A1.5 1.5 0 0 1 1 6.14zM2 6h12v-.5a.5.5 0 0 0-.5-.5H9c-.964 0-1.71-.629-2.174-1.154C6.374 3.334 5.82 3 5.264 3H2.5a.5.5 0 0 0-.5.5zm-.367 1a.5.5 0 0 0-.496.562l.64 5.124A1.5 1.5 0 0 0 3.266 14h9.468a1.5 1.5 0 0 0 1.489-1.314l.64-5.124A.5.5 0 0 0 14.367 7z" />
                            </svg>
                            Record
                        </a>

                        <a class="collapse-item active" href="docmessage.php">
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

                    <h1 class="h3 mb-4 text-gray-800">MESSAGES</h1>

                    <div class="row">
                        <?php
                        include 'database.php';

                        // Get doctor (admin) ID
                        $doctor_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
                        ?>

                        <?php
                        include 'database.php';

                        // Get doctor (admin) ID
                        $doctor_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
                        ?>

                        <div class="col-lg-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Message Menu</h6>
                                </div>
                                <div class="card-body">

                                    <!-- Select Patient -->
                                    <form method="GET" action="">
                                        <div class="form-group">
                                            <label for="patient_id">Select Patient</label>
                                            <select name="patient_id" id="patient_id" class="form-control" required>
                                                <option value="">-- Choose Patient --</option>
                                                <?php
                                                $result = $conn->query("SELECT id, first_name, middle_name, last_name FROM account WHERE user_type = 'Guest'");
                                                while ($row = $result->fetch_assoc()) {
                                                    $patient_id = $row['id'];
                                                    $full_name = $row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name'];

                                                    // Count the number of unseen messages for this patient
                                                    $unseen_count_stmt = $conn->prepare("SELECT COUNT(*) FROM messages WHERE sender_id = ? AND receiver_id = ? AND seen = 0");
                                                    $unseen_count_stmt->bind_param("ii", $patient_id, $doctor_id);
                                                    $unseen_count_stmt->execute();
                                                    $unseen_count_stmt->bind_result($unseen_count);
                                                    $unseen_count_stmt->fetch();
                                                    $unseen_count_stmt->close();

                                                    $selected = (isset($_GET['patient_id']) && $_GET['patient_id'] == $patient_id) ? 'selected' : '';
                                                    $unseen_text = $unseen_count > 0 ? "($unseen_count unseen)" : '';

                                                    echo "<option value='{$patient_id}' $selected>$full_name $unseen_text</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm">View Conversation</button>
                                    </form>

                                    <hr>

                                    <?php
                                    if (isset($_GET['patient_id']) && is_numeric($_GET['patient_id'])):
                                        $patient_id = intval($_GET['patient_id']);

                                        // Get patient full name (for title)
                                        $stmt = $conn->prepare("SELECT CONCAT(first_name, ' ', middle_name, ' ', last_name) AS full_name FROM account WHERE id = ?");
                                        $stmt->bind_param("i", $patient_id);
                                        $stmt->execute();
                                        $stmt->bind_result($patient_name);
                                        $stmt->fetch();
                                        $stmt->close();

                                        // Fetch conversation
                                        $stmt = $conn->prepare("SELECT * FROM messages WHERE 
                    (sender_id = ? AND receiver_id = ?) OR 
                    (sender_id = ? AND receiver_id = ?) 
                    ORDER BY sent_at ASC");
                                        $stmt->bind_param("iiii", $doctor_id, $patient_id, $patient_id, $doctor_id);
                                        $stmt->execute();
                                        $messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                                        $stmt->close();

                                        // Mark patient's messages as seen by doctor
                                        $update = $conn->prepare("UPDATE messages SET seen = 1 WHERE sender_id = ? AND receiver_id = ? AND seen = 0");
                                        $update->bind_param("ii", $patient_id, $doctor_id);
                                        $update->execute();
                                        $update->close();
                                    ?>

                                        <h5 class="mt-3">Conversation with <?= htmlspecialchars($patient_name) ?></h5>

                                        <!-- Messages box -->
                                        <div style="max-height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 10px; margin-bottom: 15px;">
                                            <?php foreach ($messages as $msg): ?>
                                                <div style="text-align: <?= $msg['sender_id'] == $doctor_id ? 'right' : 'left' ?>;">
                                                    <p style="display: inline-block; background-color: <?= $msg['sender_id'] == $doctor_id ? '#cfe2ff' : '#d1e7dd' ?>; padding: 10px; border-radius: 10px; margin: 5px 0;">
                                                        <?= htmlspecialchars($msg['message']) ?><br>
                                                        <small>
                                                            <?= date("M d, Y H:i", strtotime($msg['sent_at'])) ?>
                                                            <?php if ($msg['sender_id'] == $doctor_id && $msg['seen']): ?>
                                                                <span style="color: green;">• Seen</span>
                                                            <?php endif; ?>
                                                        </small>
                                                    </p>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <!-- Send Message -->
                                        <form action="php/message.php" method="POST">
                                            <input type="hidden" name="sender_id" value="<?= $doctor_id ?>">
                                            <input type="hidden" name="receiver_id" value="<?= $patient_id ?>">
                                            <div class="form-group">
                                                <textarea name="message" class="form-control" placeholder="Type your message..." required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-success btn-sm">Send Message</button>
                                        </form>

                                    <?php endif; ?>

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

        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

        <script src="js/sb-admin-2.min.js"></script>

</body>

</html>