<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tanks</title>

  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts and Icons -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../assets/vendor/remixicon/remixicon.css" rel="stylesheet">

  <!-- FullCalendar CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" />

  <!-- Your Custom Styles -->
  <link href="../assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="../style.css" type="text/css">
  <link rel="stylesheet" href="../employee/bell.css">

  <style>
    #calendar {
      max-width: 100%;
      margin: 0 auto;
      padding: 10px;
      background: white;
      border-radius: 8px;
      min-height: 600px;
    }
  </style>
</head>

<body>

  <!-- SIDEBAR -->
  <section id="sidebar">
    <a href="#" class="brand">
      <i class='bx bxs-cylinder'></i>
      <span class="text">PAGAENT TABULATION AND EVENT MANAGEMENT SYSTEM</span>
    </a>
    <ul class="side-menu top">
      <li><a href="dashboard.php"><i class='bx bx-line-chart'></i> <span class="text">Events</span></a></li>
      <li><a href="judge.php"><i class='bx bx-group'></i> <span class="text">Judges</span></a></li>
      <li><a href="contestant.php"><i class='bx bx-group'></i> <span class="text">Contestants</span></a></li>
      <li><a href="criteria.php"><i class='bx bx-wallet-alt'></i> <span class="text">Criteria</span></a></li>
      <li class="active"><a href="events.php"><i class='bx bxs-calendar-event'></i> <span class="text">Events</span></a></li>
      <li><a href="feedback.php"><i class='bx bxs-archive-in'></i> <span class="text">Feedback</span></a></li>
    </ul>
    <ul class="side-menu">
      <li><a href="logout.php" class="logout"><i class='bx bxs-log-out-circle'></i> <span class="text">Logout</span></a></li>
    </ul>
  </section>

  <!-- CONTENT -->
  <section id="content">
    <nav>
      <i class='bx bx-menu'></i>
      <a href="#" class="nav-link">Dashboard</a>
    </nav>
    <main>
      <div class="container mt-4">
        <h5 class="mb-3">Appointments Calendar</h5>
        <div id="calendar"></div>
      </div>
    </main>
  </section>

  <!-- JS Scripts -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var calendarEl = document.getElementById('calendar');

      var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        events: [
          {
            title: 'Sample Event 1',
            start: '2025-04-15'
          },
          {
            title: 'Sample Event 2',
            start: '2025-04-18',
            end: '2025-04-20'
          },
          {
            title: 'Meeting',
            start: '2025-04-22T10:30:00',
            end: '2025-04-22T12:30:00'
          }
        ]
      });

      calendar.render();
    });
  </script>

</body>

</html>
