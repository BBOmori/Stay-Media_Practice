<?php

require_once __DIR__ . '/db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../mains/register.php');
    exit;
}

$intern_name = trim($_POST['intern_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone_number = trim($_POST['phone_number'] ?? '');
$department = trim($_POST['department'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$experience_level = $_POST['experience_level'] ?? '';
$photo = $_FILES['photo'] ?? null;

if ($intern_name === '' || $email === '' || $phone_number === '' || $department === '' || $password === '' || $confirm_password === '' || !$photo || $photo['error'] !== UPLOAD_ERR_OK || !in_array($experience_level, ['rookie', 'intermediate'], true)) {
    header('Location: ../mains/register.php?error=' . urlencode('Please complete all fields with valid details.'));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !ctype_digit($phone_number) || strlen($phone_number) !== 11) {
    header('Location: ../mains/register.php?error=' . urlencode('Enter a valid email and an 11-digit phone number.'));
    exit;
}

if (strlen($password) < 6) {
    header('Location: ../mains/register.php?error=' . urlencode('Password must be at least 6 characters long.'));
    exit;
}

if ($password !== $confirm_password) {
    header('Location: ../mains/register.php?error=' . urlencode('Passwords do not match.'));
    exit;
}

$photo_name = basename($photo['name']);
$upload_path = __DIR__ . '/../uploads/' . $photo_name;
if (!move_uploaded_file($photo['tmp_name'], $upload_path)) {
    header('Location: ../mains/register.php?error=' . urlencode('Profile photo upload failed.'));
    exit;
}

$stmt = mysqli_prepare($conn, 'INSERT INTO interns (intern_name, email, phone_number, department, password, photo, experience_level) VALUES (?, ?, ?, ?, ?, ?, ?)');
if (!$stmt) {
    die('Unable to prepare registration query: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 'sssssss', $intern_name, $email, $phone_number, $department, $password, $photo_name, $experience_level);
if (!mysqli_stmt_execute($stmt)) {
    $error = mysqli_stmt_errno($stmt) === 1062
        ? 'An account with this email already exists.'
        : 'Registration could not be completed. Please try again.';
    mysqli_stmt_close($stmt);
    header('Location: ../mains/register.php?error=' . urlencode($error));
    exit;
}

mysqli_stmt_close($stmt);
header('Location: ../?registered=1');
exit;

?>