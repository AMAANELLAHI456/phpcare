<?php
include 'connection.php'; // Database connection

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $passwordPlain = trim($_POST['password']);
    $password = password_hash($passwordPlain, PASSWORD_DEFAULT);
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $city_id = intval($_POST['city_id']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];

    // Check unique username & email
    $check = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $msg = "<div class='alert alert-danger'>Username or Email already exists!</div>";
    } else {
        // Insert into users table
        $stmt = $conn->prepare("INSERT INTO users (username, password, role, name, address, phone_number, email, city_id) VALUES (?, ?, 'patient', ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssi", $username, $password, $name, $address, $phone, $email, $city_id);
        if ($stmt->execute()) {
            $user_id = $stmt->insert_id;

            // Insert into patients table
            $stmt2 = $conn->prepare("INSERT INTO patients (user_id, patient_name, date_of_birth, gender) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("isss", $user_id, $name, $dob, $gender);
            $stmt2->execute();

            $msg = "<div class='alert alert-success'>Registration successful! <a href='patient_login.php'>Login here</a></div>";
        } else {
            $msg = "<div class='alert alert-danger'>Error: Registration failed.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Registration</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(to right, #f0f4ff, #e4ecff);
    font-family: 'Segoe UI', sans-serif;
}
.navbar {
    background: #0d6efd;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.navbar-brand {
    font-weight: bold;
    color: #fff !important;
}
.card {
    border-radius: 20px;
    border: none;
    background: #fff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    padding: 20px;
}
.card h4 {
    color: #0d6efd;
    font-weight: 600;
}
.form-control {
    border-radius: 12px;
    padding: 10px;
    border: 1px solid #d1d9ff;
}
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
}
.btn-primary {
    background-color: #0d6efd;
    border-radius: 12px;
    padding: 10px;
    border: none;
    font-weight: 500;
}
.btn-primary:hover {
    background-color: #0b5ed7;
    transform: scale(1.02);
    transition: 0.3s;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">CARE Group</a>
  </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <?= $msg; ?>
            <div class="card">
                <h4 class="text-center mb-4">Patient Registration</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-control">
                            <option value="">Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address *</label>
                        <input type="text" name="address" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone *</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">City *</label>
                        <select name="city_id" class="form-control" required>
                            <option value="">Select City</option>
                            <?php
                            $cities = $conn->query("SELECT * FROM cities");
                            while ($city = $cities->fetch_assoc()) {
                                echo "<option value='{$city['city_id']}'>{$city['city_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
