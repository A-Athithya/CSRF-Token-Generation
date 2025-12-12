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
    <title>Book Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-3"> 
    <div class="col-md-5 mx-auto"> 
        <div class="card shadow-sm p-3 border-0 rounded"> 

            <h4 class="text-primary fw-bold mb-3">Book Appointment</h4>

            <form action="process_appointment.php" method="POST">

                <div class="mb-2">
                    <label class="form-label fw-semibold">Patient Name *</label>
                    <input type="text" name="patient_name"
                           class="form-control form-control-sm"
                           required minlength="2">
                </div>

                <div class="mb-2">
                    <label class="form-label fw-semibold">Patient Email *</label>
                    <input type="email" name="patient_email"
                           class="form-control form-control-sm"
                           required>
                </div>

                <div class="mb-2">
                    <label class="form-label fw-semibold">Mobile Number *</label>
                    <input type="text" name="patient_mobile"
                           class="form-control form-control-sm"
                           required
                           pattern="[0-9+\-\s]{6,20}">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-semibold">Appointment Date *</label>
                        <input type="date" name="appointment_date"
                               class="form-control form-control-sm"
                               required>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-semibold">Appointment Time *</label>
                        <input type="time" name="appointment_time"
                               class="form-control form-control-sm"
                               required>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label fw-semibold">Reason (Optional)</label>
                    <textarea name="reason" rows="2"
                              class="form-control form-control-sm"></textarea>
                </div>

                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">

                <button class="btn btn-success btn-sm w-100 mt-2 submit">Submit</button>
                <a href="index.php" class="btn btn-outline-secondary btn-sm w-100 mt-2">Home</a>

            </form>

        </div>
    </div>
</div>
</body>
</html>
