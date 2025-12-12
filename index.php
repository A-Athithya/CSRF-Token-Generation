<?php
session_start();

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$token = $_SESSION["csrf_token"];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Clinic Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="col-md-6 mx-auto">
        <div class="card shadow-lg p-4 border-0 rounded">
            <h2 class="mb-3 text-primary fw-bold">Clinic Appointment System</h2>

            <p class="text-muted">Secure Appointment Booking using CSRF Protection</p>

            <a href="appointment_form.php" class="btn btn-primary btn-lg w-100 mb-2">Book Appointment</a>
            <a href="logout.php" class="btn btn-outline-danger w-100">Logout</a>

            <hr class="my-4">

            <small class="text-muted">
                Session Token Preview: <?= htmlspecialchars($token, 0, 12) ?>
            </small>
        </div>
    </div>
</div>

</body>
</html>
