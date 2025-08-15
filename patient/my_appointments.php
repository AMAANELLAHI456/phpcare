<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['patient_logged_in']) || $_SESSION['patient_logged_in'] !== true) {
    header("Location: patient_login.php");
    exit();
}

$patientId = $_SESSION['patient_id'];
$patientName = $_SESSION['patient_name'];
$msg = "";

// Cancel appointment if requested
if (isset($_GET['cancel'])) {
    $appointmentId = intval($_GET['cancel']);
    $stmt = $conn->prepare("DELETE FROM appointments WHERE appointment_id = ? AND patient_id = ?");
    $stmt->bind_param("ii", $appointmentId, $patientId);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success text-center'>Appointment cancelled successfully.</div>";
    } else {
        $msg = "<div class='alert alert-danger text-center'>Error cancelling appointment.</div>";
    }
}

// Fetch appointments (corrected for your DB schema)
$query = "SELECT a.appointment_id, a.appointment_date, a.appointment_time, 
                 d.doctor_name, d.specialization, c.city_name
          FROM appointments a
          JOIN doctors d ON a.doctor_id = d.doctor_id
          JOIN cities c ON d.city = c.city_id
          WHERE a.patient_id = ?
          ORDER BY a.appointment_date ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $patientId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Appointments</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    background-color: #f4f9ff;
    font-family: 'Segoe UI', sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}
.navbar {
    background-color: #0d6efd;
}
.navbar-brand {
    color: white !important;
    font-weight: 700;
}
.menu-btn {
    border: none;
    background: none;
    padding: 5px;
}
.menu-btn span {
    display: block;
    width: 25px;
    height: 3px;
    margin: 5px 0;
    background: white;
    border-radius: 3px;
}
.offcanvas {
    background-color: #0d6efd;
    color: white;
}
.offcanvas a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 10px;
    border-radius: 8px;
    transition: 0.3s;
}
.offcanvas a:hover {
    background: rgba(255,255,255,0.1);
}
.card {
    border-radius: 20px;
    border: none;
    background: white;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    padding: 25px;
}
.table thead {
    background-color: #0d6efd;
    color: white;
}
.btn-cancel {
    background-color: #ff4d4d;
    border: none;
    padding: 5px 10px;
    color: white;
    border-radius: 8px;
}
.btn-cancel:hover {
    background-color: #cc0000;
}
footer {
    background-color: #0d6efd;
    color: white;
    text-align: center;
    padding: 10px;
    margin-top: auto;
}
</style>
</head>
<body>

<nav class="navbar fixed-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="patient_dashboard.php">CARE Group</a>
    <button class="menu-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
        <span></span>
        <span></span>
        <span></span>
    </button>
  </div>
</nav>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <a href="patient_dashboard.php"><i class="fas fa-home me-2"></i> Home</a>
    <a href="search_doctor.php"><i class="fas fa-user-md me-2"></i> Search Doctor</a>
    <a href="book_appointment.php"><i class="fas fa-calendar-plus me-2"></i> Book Appointment</a>
    <a href="my_appointments.php"><i class="fas fa-calendar-check me-2"></i> My Appointments</a>
    <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
  </div>
</div>

<div class="container" style="margin-top: 100px;">
    <div class="card">
        <h3 class="text-primary mb-4">My Appointments</h3>
        <?= $msg; ?>
        <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Doctor</th>
                        <th>Specialization</th>
                        <th>City</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                        <td><?= htmlspecialchars($row['specialization']) ?></td>
                        <td><?= htmlspecialchars($row['city_name']) ?></td>
                        <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                        <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                        <td>
                            <a href="?cancel=<?= $row['appointment_id'] ?>" 
                               class="btn-cancel" 
                               onclick="return confirm('Are you sure you want to cancel this appointment?');">
                               Cancel
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="alert alert-info text-center">You have no appointments yet.</div>
        <?php endif; ?>
    </div>
</div>

<footer>
    © <?php echo date("Y"); ?> CARE Group. All Rights Reserved
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
