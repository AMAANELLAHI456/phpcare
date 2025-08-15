<?php
session_start();
include 'connection.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($email) && !empty($password)) {
        // Check user from users table
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'patient'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                // Check patient record
                $pstmt = $conn->prepare("SELECT * FROM patients WHERE user_id = ?");
                $pstmt->bind_param("i", $user['user_id']);
                $pstmt->execute();
                $presult = $pstmt->get_result();

                if ($presult->num_rows > 0) {
                    $patient = $presult->fetch_assoc();
                } else {
                    // Create patient record
                    $insert = $conn->prepare("INSERT INTO patients (user_id, patient_name) VALUES (?, ?)");
                    $insert->bind_param("is", $user['user_id'], $user['name']);
                    $insert->execute();

                    $pstmt = $conn->prepare("SELECT * FROM patients WHERE user_id = ?");
                    $pstmt->bind_param("i", $user['user_id']);
                    $pstmt->execute();
                    $presult = $pstmt->get_result();
                    $patient = $presult->fetch_assoc();
                }

                // Store in session
                $_SESSION['patient_logged_in'] = true;
                $_SESSION['patient_id'] = $patient['patient_id'];
                $_SESSION['patient_name'] = $patient['patient_name'];

                header("Location: patient_dashboard.php");
                exit();
            } else {
                $msg = "<div class='alert alert-danger text-center'>Invalid password!</div>";
            }
        } else {
            $msg = "<div class='alert alert-danger text-center'>No patient found with this email!</div>";
        }
    } else {
        $msg = "<div class='alert alert-warning text-center'>Please fill in all fields.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Luxury Patient Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
body {
    background: linear-gradient(-45deg, #1e3c72, #2a5298, #1cb5e0, #000046);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
    font-family: 'Segoe UI', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card {
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(20px);
    box-shadow: 0 15px 45px rgba(0,0,0,0.4);
    padding: 35px;
    color: white;
    max-width: 420px;
    width: 100%;
    animation: fadeIn 0.8s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.card h4 {
    font-weight: 700;
    text-align: center;
    margin-bottom: 25px;
    text-shadow: 0 0 10px rgba(0,255,255,0.6);
}
.input-group {
    border-radius: 12px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.15);
}
.input-group-text {
    background: transparent;
    color: white;
    border: none;
}
.form-control {
    border: none;
    background: transparent;
    color: white;
    padding: 12px;
}
.form-control::placeholder {
    color: rgba(255,255,255,0.7);
}
.form-control:focus {
    box-shadow: 0 0 10px rgba(0,255,255,0.8);
}
.btn-primary {
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    border-radius: 12px;
    padding: 12px;
    border: none;
    font-weight: 600;
    box-shadow: 0 5px 15px rgba(0,114,255,0.5);
    transition: all 0.3s ease;
}
.btn-primary:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(0,114,255,0.7);
}
a {
    color: #00f7ff;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
.alert {
    border-radius: 10px;
}
</style>
</head>
<body>

<div class="card">
    <h4><i class="fas fa-user-circle me-2"></i>Patient Login</h4>
    <?= $msg; ?>
    <form method="POST">
        <div class="mb-3">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="Email address" required>
            </div>
        </div>
        <div class="mb-3">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                <span class="input-group-text" onclick="togglePassword()" id="toggleEye">
                    <i class="fa-solid fa-eye" id="eyeIcon"></i>
                </span>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-sign-in-alt me-2"></i>Login</button>
    </form>
    <div class="text-center mt-3">
        <small>Don't have an account? <a href="patient_register.php">Register here</a></small>
    </div>
</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById("password");
    const eyeIcon = document.getElementById("eyeIcon");
    if (passwordField.type === "password") {
        passwordField.type = "text";
        eyeIcon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        passwordField.type = "password";
        eyeIcon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>

</body>
</html>
