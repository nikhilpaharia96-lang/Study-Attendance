<?php
// ---- STUDY / DEMO PROJECT — डेटाबेस कनेक्शन ----
// अपने XAMPP/WAMP के हिसाब से ये वैल्यू बदलें
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "study_attendance_demo";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
