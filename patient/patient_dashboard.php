<?php
session_start();
if (!isset($_SESSION['patient_logged_in']) || $_SESSION['patient_logged_in'] !== true) {
    header("Location: patient_login.php");
    exit();
}
$patientName = $_SESSION['patient_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background-color: #ffffff;
    font-family: 'Segoe UI', sans-serif;
}
.navbar {
    background-color: #0d6efd;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.navbar-brand {
    color: white !important;
    font-weight: 700;
    letter-spacing: 0.5px;
}
.menu-btn {
    border: none;
    background: none;
    padding: 5px;
}
.menu-btn span {
    display: block;
    width: 26px;
    height: 3px;
    margin: 5px 0;
    background: white;
    border-radius: 3px;
    transition: 0.3s;
}
.menu-btn:hover span {
    background: #fffbcc;
}
.offcanvas {
    background: #0d6efd;
    color: white;
}
.offcanvas-title {
    font-weight: 600;
}
.offcanvas a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 12px;
    border-radius: 8px;
    transition: background 0.3s ease;
}
.offcanvas a:hover {
    background: rgba(255,255,255,0.15);
}
.card {
    border-radius: 20px;
    border: none;
    background: #ffffff;
    box-shadow: 0 6px 25px rgba(0,0,0,0.08);
    padding: 30px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 35px rgba(0,0,0,0.15);
}
.card h3 {
    font-weight: 700;
    color: #0d6efd;
}
.card p {
    font-size: 16px;
    color: #555;
}
/* Quick Action Cards */
.action-card {
    border-radius: 15px;
    padding: 20px;
    color: white;
    text-align: center;
    text-decoration: none;
    display: block;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.action-card i {
    font-size: 2rem;
    margin-bottom: 10px;
}
.action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}
.bg-blue { background: #0d6efd; }
.bg-green { background: #198754; }
.bg-orange { background: #fd7e14; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar fixed-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="#">CARE Group</a>
    <button class="menu-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
        <span></span>
        <span></span>
        <span></span>
    </button>
  </div>
</nav>

<!-- Sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <a href="search_doctor.php"><i class="fas fa-home me-2"></i> Home</a>
    <a href="search_doctor.php"><i class="fas fa-user-md me-2"></i> Search Doctor</a>
    <a href="book_appointment.php"><i class="fas fa-calendar-plus me-2"></i> Book Appointment</a>
    <a href="my_appointments.php"><i class="fas fa-calendar-check me-2"></i> My Appointments</a>
    <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
  </div>
</div>

<!-- Welcome Section -->
<div class="container" style="margin-top: 120px;">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card text-center">
                <h3>Welcome, <?= htmlspecialchars($patientName) ?> 👋</h3>
                <p class="mt-3">This is your patient dashboard. Use the menu or quick actions below.</p>
            </div>
        </div>
    </div>

    <!-- Quick Action Cards -->
    <div class="row mt-4 text-center">
        <div class="col-md-4 mb-3">
            <a href="search_doctor.php" class="action-card bg-blue">
                <i class="fas fa-user-md"></i>
                <h5 class="mt-2">Search Doctor</h5>
            </a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="book_appointment.php" class="action-card bg-green">
                <i class="fas fa-calendar-plus"></i>
                <h5 class="mt-2">Book Appointment</h5>
            </a>
        </div>
        <div class="col-md-4 mb-3">
            <a href="my_appointments.php" class="action-card bg-orange">
                <i class="fas fa-calendar-check"></i>
                <h5 class="mt-2">My Appointments</h5>
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
<?php include 'footer.php'; ?>

</html>
