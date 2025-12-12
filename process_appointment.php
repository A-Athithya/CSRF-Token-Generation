<?php
session_start();
require_once "config.php";

function showAlert($type, $msg, $back = true) {
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<div class="container py-5"><div class="col-md-7 mx-auto">
            <div class="alert alert-' . $type . ' p-4 shadow-sm">' . $msg . '</div>';
    if ($back) echo '<a href="appointment_form.php" class="btn btn-outline-secondary">Back</a>';
    echo '</div></div>';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST")
    showAlert("danger", "Invalid Request");
    echo $_SESSION['csrf_token'];

if (empty($_POST["csrf_token"]))
    showAlert("danger", "CSRF token missing. Request blocked.");

if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]))
    showAlert("danger", "Invalid CSRF token. Form rejected.");

$name   = trim($_POST["patient_name"]);
$email  = trim($_POST["patient_email"]);
$mobile = trim($_POST["patient_mobile"]);
$date   = trim($_POST["appointment_date"]);
$time   = trim($_POST["appointment_time"]);
$reason = trim($_POST["reason"]);

$errors = [];

if (strlen($name) < 2) $errors[] = "Invalid name.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
if (!preg_match('/^[0-9+\-\s]{6,20}$/', $mobile)) $errors[] = "Invalid mobile.";

$d = DateTime::createFromFormat("Y-m-d", $date);
if (!$d) $errors[] = "Invalid date.";

$t = DateTime::createFromFormat("H:i", $time);
if (!$t) $errors[] = "Invalid time.";

if ($errors) {
    $msg = "<strong>Validation Errors:</strong><ul>";
    foreach ($errors as $e) $msg .= "<li>$e</li>";
    $msg .= "</ul>";
    showAlert("danger", $msg);
}

$sql = "INSERT INTO appointments 
        (patient_name, patient_email, patient_mobile, appointment_date, appointment_time, reason)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $name, $email, $mobile, $date, $time, $reason);
$stmt->execute();

$id = $stmt->insert_id;

showAlert("success", 
    "<h4 class='fw-bold'>Appointment Booked!</h4>
     <p>Your Appointment ID: <strong>$id</strong></p>
     <a href='appointment_form.php' class='btn btn-primary mt-2'>Book Another</a> 
     <a href='index.php' class='btn btn-outline-secondary mt-2 ms-2'>Home</a>",
     false
);
?>
