<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['patient_logged_in']) || $_SESSION['patient_logged_in'] !== true) {
    header("Location: patient_login.php");
    exit();
}

// Fetch cities & specializations for filters
$cities = $conn->query("SELECT * FROM cities ORDER BY city_name");
$specializations = $conn->query("SELECT DISTINCT specialization FROM doctors ORDER BY specialization");

$results = [];
if ($_SERVER['REQUEST_METHOD'] === 'GET' && (isset($_GET['city_id']) || isset($_GET['specialization']))) {
    $city_id = $_GET['city_id'] ?? '';
    $specialization = $_GET['specialization'] ?? '';

    $query = "SELECT d.doctor_id, d.doctor_name, d.specialization, d.qualification,
                     d.phone, d.email, d.clinic_address, c.city_name,
                     d.experience_years, d.about
              FROM doctors d
              JOIN users u ON d.user_id = u.user_id
              JOIN cities c ON u.city_id = c.city_id
              WHERE 1=1";

    if (!empty($city_id)) {
        $query .= " AND u.city_id = " . intval($city_id);
    }
    if (!empty($specialization)) {
        $query .= " AND d.specialization = '" . $conn->real_escape_string($specialization) . "'";
    }

    $results = $conn->query($query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Search Doctor</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
<?php
// Keeping your original styles intact
?>
@keyframes bgShift {
  0% { background-position: 0% 50% }
  50% { background-position: 100% 50% }
  100% { background-position: 0% 50% }
}
body{
  background: linear-gradient(120deg,#f5f9ff, #eaf2ff,#f5f9ff);
  background-size: 200% 200%;
  animation: bgShift 18s ease infinite;
  font-family: 'Segoe UI', system-ui, -apple-system, Roboto, Arial, sans-serif;
  color:#0b2447;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}
.navbar { background-color:#0d6efd; }
.navbar-brand { color:#fff !important; font-weight:700; letter-spacing:.3px; }
.menu-btn{ border:none; background:none; padding:5px; }
.menu-btn span{ display:block; width:26px; height:3px; margin:5px 0; background:#fff; border-radius:3px; }
.offcanvas{ background: linear-gradient(160deg,#0d6efd,#0a58ca); color:#fff; }
.offcanvas a{ color:#fff; text-decoration:none; display:block; padding:10px; border-radius:10px; transition:.25s; }
.offcanvas a:hover{ background: rgba(255,255,255,.12); }

.section-title{
  font-weight:800;
  color:#0d6efd;
  display:flex;
  align-items:center;
  gap:10px;
}

.filters{
  border-radius:18px;
  padding:18px;
  background: rgba(255,255,255,.65);
  backdrop-filter: blur(10px);
  box-shadow: 0 10px 25px rgba(13,110,253,.12);
  border:1px solid rgba(13,110,253,.15);
}
.form-select{
  border-radius:12px;
  border:1px solid #d7e3ff;
}
.btn-search{
  border-radius:12px;
  font-weight:700;
  background: linear-gradient(135deg,#0d6efd,#0a58ca);
  border:none;
  box-shadow: 0 10px 20px rgba(13,110,253,.25);
  transition:.25s;
}
.btn-search:hover{ transform: translateY(-2px); box-shadow: 0 14px 28px rgba(13,110,253,.35); }

@keyframes cardFade {
  from { opacity:0; transform: translateY(10px) }
  to   { opacity:1; transform: translateY(0) }
}
.doctor-card{
  position:relative;
  border-radius:22px;
  overflow:hidden;
  background: rgba(255,255,255,.8);
  backdrop-filter: blur(14px);
  border:1px solid rgba(13,110,253,.18);
  box-shadow: 0 14px 40px rgba(0,0,0,.08);
  transition: transform .25s ease, box-shadow .25s ease;
  animation: cardFade .5s ease both;
}
.doctor-card::before{
  content:"";
  position:absolute; inset:-1px;
  border-radius:24px;
  padding:1px;
  background: linear-gradient(135deg, rgba(13,110,253,.7), rgba(10,88,202,.7), rgba(13,202,240,.6));
  -webkit-mask: 
     linear-gradient(#000 0 0) content-box, 
     linear-gradient(#000 0 0);
  -webkit-mask-composite: xor;
          mask-composite: exclude;
  opacity:.55;
  pointer-events:none;
}
.doctor-card:hover{
  transform: translateY(-6px);
  box-shadow: 0 18px 50px rgba(13,110,253,.25);
}

.doctor-header{
  position:relative;
  background: linear-gradient(135deg,#0d6efd,#0a58ca);
  padding:26px 20px 54px;
  color:#fff;
}
.doctor-header .wave{
  position:absolute; left:0; right:0; bottom:-1px; height:40px;
  background: radial-gradient(60px 22px at 20% -10px, transparent 60%, #ffffff 60%) repeat-x;
  background-size: 60px 22px;
  opacity:.9;
}
.doctor-name{ font-weight:800; margin:0; }
.doctor-spec{ opacity:.95; }

.avatar-wrap{
  position:absolute; left:50%; transform: translateX(-50%);
  bottom:-42px; width:90px; height:90px; border-radius:50%;
  background:#fff; display:grid; place-items:center;
  box-shadow: 0 10px 26px rgba(0,0,0,.18);
}
.avatar{
  width:78px; height:78px; border-radius:50%;
  background: linear-gradient(135deg,#eaf2ff,#ffffff);
  display:grid; place-items:center;
  color:#0d6efd; font-size:36px;
}

.doctor-body{ padding:60px 18px 18px; }
.info{
  display:flex; align-items:flex-start; gap:10px;
  padding:10px 12px; border-radius:12px;
  background: rgba(13,110,253,.06);
  color:#0b2447; margin-bottom:10px;
  border:1px dashed rgba(13,110,253,.18);
}
.info i{ color:#0d6efd; margin-top:2px; }

.book-btn{
  display:block; width:100%; text-align:center;
  border:none; border-radius:14px; font-weight:700;
  text-transform:uppercase; letter-spacing:.3px;
  padding:12px 14px; margin-top:6px;
  background: linear-gradient(135deg,#0d6efd,#0a58ca);
  color:#fff; box-shadow: 0 12px 24px rgba(13,110,253,.25);
  transition:.25s;
}
.book-btn:hover{ transform: translateY(-2px); box-shadow: 0 16px 30px rgba(13,110,253,.35); }

.badge-city{
  background: rgba(255, 255, 255, 0.88);
  color: #0d6efd;
  font-weight: 700;
  border: 1px solid rgba(13, 110, 253, 0.4);
  padding: .45rem .75rem;
  border-radius: 999px;
  box-shadow: 0 2px 8px rgba(13, 110, 253, 0.3);
}

.container {
  flex: 1;
  padding-bottom: 60px;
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
    <a href="patient_dashboard.php"><i class="fas fa-home me-2"></i> Home</a>
    <a href="search_doctor.php"><i class="fas fa-user-md me-2"></i> Search Doctor</a>
    <a href="book_appointment.php"><i class="fas fa-calendar-plus me-2"></i> Book Appointment</a>
    <a href="my_appointments.php"><i class="fas fa-calendar-check me-2"></i> My Appointments</a>
    <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
  </div>
</div>

<!-- Content -->
<div class="container" style="margin-top: 100px;">
  <h3 class="section-title mb-4">
    <i class="fas fa-search"></i> Search Doctor
  </h3>

  <!-- Filters -->
  <form method="GET" class="row g-3 mb-4 filters">
    <div class="col-md-5">
      <select name="city_id" class="form-select">
        <option value="">Select City</option>
        <?php while ($city = $cities->fetch_assoc()) { ?>
          <option value="<?= $city['city_id'] ?>" <?= (isset($_GET['city_id']) && $_GET['city_id'] == $city['city_id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($city['city_name']) ?>
          </option>
        <?php } ?>
      </select>
    </div>
    <div class="col-md-5">
      <select name="specialization" class="form-select">
        <option value="">Select Specialization</option>
        <?php while ($spec = $specializations->fetch_assoc()) { ?>
          <option value="<?= htmlspecialchars($spec['specialization']) ?>" <?= (isset($_GET['specialization']) && $_GET['specialization'] == $spec['specialization']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($spec['specialization']) ?>
          </option>
        <?php } ?>
      </select>
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn btn-search">
        <i class="fas fa-magnifying-glass me-1"></i> Search
      </button>
    </div>
  </form>

  <!-- Results -->
  <div class="row">
    <?php if (!empty($results) && $results->num_rows > 0) { ?>
      <?php 
        $delay = 0;
        while ($doc = $results->fetch_assoc()) { 
          $delay += 60;
      ?>
      <div class="col-md-6 col-lg-4 mb-4" style="animation-delay: <?= $delay ?>ms;">
        <div class="doctor-card">
          <div class="doctor-header">
            <h5 class="doctor-name"><i class="fas fa-user-doctor me-2"></i><?= htmlspecialchars($doc['doctor_name']) ?></h5>
            <div class="d-flex justify-content-between align-items-center mt-1">
              <small class="doctor-spec"><?= htmlspecialchars($doc['specialization']) ?></small>
              <span class="badge-city"><?= htmlspecialchars($doc['city_name']) ?></span>
            </div>
            <div class="wave"></div>
            <div class="avatar-wrap">
              <div class="avatar">
                <i class="fa-solid fa-stethoscope"></i>
              </div>
            </div>
          </div>
          <div class="doctor-body">
            <?php if (!empty($doc['qualification'])) { ?>
            <div class="info"><i class="fas fa-graduation-cap"></i>
              <div><strong>Qualification:</strong> <?= htmlspecialchars($doc['qualification']) ?></div>
            </div>
            <?php } ?>

            <?php if (!empty($doc['experience_years'])) { ?>
            <div class="info"><i class="fas fa-briefcase"></i>
              <div><strong>Experience:</strong> <?= (int)$doc['experience_years'] ?> years</div>
            </div>
            <?php } ?>

            <?php if (!empty($doc['about'])) { ?>
            <div class="info"><i class="fas fa-user"></i>
              <div><strong>About:</strong> <?= htmlspecialchars($doc['about']) ?></div>
            </div>
            <?php } ?>

            <?php if (!empty($doc['clinic_address'])) { ?>
            <div class="info"><i class="fas fa-location-dot"></i>
              <div><strong>Clinic:</strong> <?= htmlspecialchars($doc['clinic_address']) ?></div>
            </div>
            <?php } ?>
            <?php if (!empty($doc['phone'])) { ?>
            <div class="info"><i class="fas fa-phone"></i>
              <div><strong>Phone:</strong> <?= htmlspecialchars($doc['phone']) ?></div>
            </div>
            <?php } ?>
            <?php if (!empty($doc['email'])) { ?>
            <div class="info"><i class="fas fa-envelope"></i>
              <div><strong>Email:</strong> <?= htmlspecialchars($doc['email']) ?></div>
            </div>
            <?php } ?>

            <a href="book_appointment.php?doctor_id=<?= (int)$doc['doctor_id'] ?>" class="book-btn">
              <i class="fas fa-calendar-plus me-1"></i> Book Appointment
            </a>
          </div>
        </div>
      </div>
      <?php } ?>
    <?php } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') { ?>
      <div class="col-12">
        <div class="alert alert-warning">No doctors found for the selected filters.</div>
      </div>
    <?php } ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
<?php include 'footer.php'; ?>
</html>
