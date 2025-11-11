<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Sports Tournament Admin</title>
  <meta content="Tournament & Sports Management Dashboard" name="description">
  <meta content="sports, tournament, admin, players, matches" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Nunito:300,400,600,700|Poppins:300,400,500,600,700"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    /* ====== SPORTS TOURNAMENT THEME ====== */
    :root {
      --primary-color: #0057b7;   /* Sports Blue */
      --hover-color: #ffcc00;     /* Trophy Gold */
      --background-color: #f4f7fb; /* Light Stadium Gray/Blue */
      --text-color: #222;         /* Dark Text */
      --light-color: #ffffff;     /* White for cards */
    }

    /* Header */
    .header {
      background: var(--primary-color) !important;
      color: #fff !important;
    }
    .header .nav-link,
    .header .nav-icon i {
      color: #fff !important;
    }
    .header .logo span {
      color: #fff !important;
      font-weight: bold;
    }

    /* Sidebar */
    .sidebar {
      background: var(--background-color) !important;
      border-right: 2px solid var(--primary-color);
    }
    .sidebar .nav-link {
      color: var(--text-color) !important;
      transition: all 0.3s ease-in-out;
    }
    .sidebar .nav-link:hover {
      background: var(--light-color) !important;
      color: var(--primary-color) !important;
      border-radius: 6px;
    }
    .sidebar .nav-link.collapsed i {
      color: var(--primary-color) !important;
    }

    /* Active Sidebar Item */
    .sidebar .nav-link.active {
      background: var(--primary-color) !important;
      color: #fff !important;
      border-radius: 6px;
    }

    /* Badges */
    .badge.bg-primary {
      background: var(--primary-color) !important;
    }
    .badge.bg-success {
      background: #009933 !important;
    }

    /* Buttons */
    .btn-primary {
      background: var(--primary-color) !important;
      border-color: var(--primary-color) !important;
    }
    .btn-primary:hover {
      background: var(--hover-color) !important;
      border-color: var(--hover-color) !important;
      color: #000 !important;
    }

    /* Body */
    body {
      background: var(--background-color);
      color: var(--text-color);
    }
  </style>
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="home.php" class="logo d-flex align-items-center">
        <img src="assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">Sports Tournament Admin</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <!-- Notifications -->
        <li class="nav-item dropdown">
          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-trophy"></i>
            <span class="badge bg-primary badge-number">3</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
            <li class="dropdown-header">
              You have 3 new match updates
              <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
            </li>
          </ul>
        </li>

        <!-- Messages -->
        <li class="nav-item dropdown">
          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-chat-left-text"></i>
            <span class="badge bg-success badge-number">2</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
            <li class="dropdown-header">
              You have 2 new team messages
              <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
            </li>
          </ul>
        </li>

        <!-- Profile -->
        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">Organizer</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Tournament Admin</h6>
              <span>Organizer</span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
          </ul>
        </li>

      </ul>
    </nav>
  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

      <!-- Dashboard -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="home.php">
         
          <span>🏟️ Tournament Dashboard</span>
        </a>
      </li>

      <!-- Players -->
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#playersMenu" data-bs-toggle="collapse" href="#">
          <span>👥 Player Management</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="playersMenu" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <li><a href="admin_players.php"><i class="bi bi-circle"></i><span>View Players</span></a></li>
         
        </ul>
      </li>

      <!-- Clubs -->
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#clubsMenu" data-bs-toggle="collapse" href="#">
          <span>⚽ Clubs Management</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="clubsMenu" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <li><a href="club_req.php"><i class="bi bi-circle"></i><span>New Club Request</span></a></li>
          <li><a href="club_list.php"><i class="bi bi-circle"></i><span>Approved Club List</span></a></li>
          <li><a href="reje_clublist.php"><i class="bi bi-circle"></i><span>Rejected Club List</span></a></li>
        </ul>
      </li>

      <!-- Tournaments -->
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tournamentsMenu" data-bs-toggle="collapse" href="#">
          <span>🏆 Tournaments</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tournamentsMenu" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <li><a href="add_tournament.php"><i class="bi bi-circle"></i><span>Add Tournament</span></a></li>
          <li><a href="tournament_list.php"><i class="bi bi-circle"></i><span>Tournament List</span></a></li>
        </ul>
      </li>

      <!-- Feedbacks -->
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#feedbackMenu" data-bs-toggle="collapse" href="#">
          <span>💬 Feedbacks</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="feedbackMenu" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <li><a href="reply_feedback.php"><i class="bi bi-circle"></i><span>New Feedbacks</span></a></li>
          <li><a href="feedback_history.php"><i class="bi bi-circle"></i><span>Feedback History</span></a></li>
        </ul>
      </li>

      <!-- Logout -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="logout.php">
         
          <span>🚪 Logout</span>
        </a>
      </li>

    </ul>
  </aside><!-- End Sidebar -->

</body>
</html>
