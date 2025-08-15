<?php
session_start();
require 'connection.php';

if (empty($_SESSION['patient_logged_in'])) {
    header("Location: patient_login.php");
    exit();
}

$msg = "";

// === Ensure patients.patient_id & patient_name in session ===
$userId = (int)($_SESSION['user_id'] ?? 0);

if (empty($_SESSION['patient_id']) || empty($_SESSION['patient_name'])) {
    if ($userId > 0) {
        $p = $conn->prepare("SELECT patient_id, patient_name FROM patients WHERE user_id = ? LIMIT 1");
        $p->bind_param("i", $userId);
        $p->execute();
        $pRes = $p->get_result();

        if ($pRes && $pRes->num_rows === 1) {
            $prow = $pRes->fetch_assoc();
            $_SESSION['patient_id']   = (int)$prow['patient_id'];
            $_SESSION['patient_name'] = $prow['patient_name'];
        } else {
            $u = $conn->prepare("SELECT name, email FROM users WHERE user_id = ? LIMIT 1");
            $u->bind_param("i", $userId);
            $u->execute();
            $uRes = $u->get_result();
            $uname = 'Patient';
            if ($uRes && $uRes->num_rows === 1) {
                $uu = $uRes->fetch_assoc();
                $uname = $uu['name'] ?: explode('@', $uu['email'])[0];
            }
            $ins = $conn->prepare("INSERT INTO patients (user_id, patient_name) VALUES (?, ?)");
            $ins->bind_param("is", $userId, $uname);
            $ins->execute();
            $_SESSION['patient_id']   = (int)$conn->insert_id;
            $_SESSION['patient_name'] = $uname;
        }
    } else {
        header("Location: patient_login.php");
        exit();
    }
}

$patientId   = (int)$_SESSION['patient_id'];
$patientName = $_SESSION['patient_name'] ?? 'Patient';

// ==== AJAX: Get Doctors for selected city ====
if (isset($_POST['ajax']) && $_POST['ajax'] === 'get_doctors') {
    $city_id = (int)($_POST['city_id'] ?? 0);
    $q = $conn->prepare("SELECT doctor_id, doctor_name, specialization FROM doctors WHERE city = ?");
    $q->bind_param("i", $city_id);
    $q->execute();
    $res = $q->get_result();

    echo "<option value=''>-- Select Doctor --</option>";
    while ($doc = $res->fetch_assoc()) {
        echo "<option value='{$doc['doctor_id']}'>".$doc['doctor_name']." (".$doc['specialization'].")</option>";
    }
    exit();
}

// ==== Appointment Booking ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['ajax'])) {
    $doctor_id        = (int)($_POST['doctor_id'] ?? 0);
    $appointment_date = trim($_POST['appointment_date'] ?? '');
    $appointment_time = trim($_POST['time_slot'] ?? '');

    if ($patientId > 0 && $doctor_id > 0 && $appointment_date !== '' && $appointment_time !== '') {
        $chk = $conn->prepare("SELECT doctor_id FROM doctors WHERE doctor_id = ? LIMIT 1");
        $chk->bind_param("i", $doctor_id);
        $chk->execute();
        $dr = $chk->get_result();

        if (!$dr || $dr->num_rows === 0) {
            $msg = "<div class='alert alert-danger text-center'>Invalid doctor selected.</div>";
        } else {
            $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time)
                                    VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiss", $patientId, $doctor_id, $appointment_date, $appointment_time);

            if ($stmt->execute()) {
                $msg = "<div class='alert alert-success text-center'>✅ Appointment booked successfully!</div>";
            } else {
                $msg = "<div class='alert alert-danger text-center'>❌ Error booking appointment.</div>";
            }
        }
    } else {
        $msg = "<div class='alert alert-warning text-center'>⚠️ Please fill all fields.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Appointment</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    background-color: #f8f9fa;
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
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar fixed-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="patient_dashboard.php">CARE Group</a>
    <button class="menu-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
        <span></span><span></span><span></span>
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

<!-- Page Content -->
<div class="container" style="margin-top: 100px; max-width: 720px;">
    <?= $msg; ?>
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-4">📅 Book Your Appointment</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Select City</label>
                    <select id="city" class="form-control" required>
                        <option value="">-- Select City --</option>
                        <?php
                        $cities = $conn->query("SELECT city_id, city_name FROM cities");
                        while ($c = $cities->fetch_assoc()) {
                            echo "<option value='{$c['city_id']}'>{$c['city_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Doctor</label>
                    <select name="doctor_id" id="doctor" class="form-control" required>
                        <option value="">-- Select Doctor --</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Date</label>
                    <input type="date" name="appointment_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Time Slot</label>
                    <select name="time_slot" class="form-control" required>
                        <option value="">-- Select Time --</option>
                        <option>09:00 AM</option><option>10:00 AM</option><option>11:00 AM</option>
                        <option>12:00 PM</option><option>02:00 PM</option><option>03:00 PM</option><option>04:00 PM</option>
                    </select>
                </div>
                <button class="btn btn-primary w-100">Book Now</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$('#city').on('change', function () {
    var cityId = $(this).val();
    if (cityId) {
        $.post('book_appointment.php', { ajax:'get_doctors', city_id: cityId }, function (html) {
            $('#doctor').html(html);
        });
    } else {
        $('#doctor').html('<option value="">-- Select Doctor --</option>');
    }
});
</script>
</body>
<?php include 'footer.php'; ?>
</html>
