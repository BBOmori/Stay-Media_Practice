<?php

require_once __DIR__ . '/db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$experience_level = $_POST['experience_level'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '' || !in_array($experience_level, ['rookie', 'intermediate'], true)) {
    header('Location: ../?error=' . urlencode('Please enter valid sign-in details.'));
    exit;
}

$stmt = mysqli_prepare($conn, 'SELECT intern_id, intern_name, email, department, experience_level, photo, password FROM interns WHERE email = ? AND experience_level = ? LIMIT 1');
if (!$stmt) {
    die('Unable to prepare sign-in query: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 'ss', $email, $experience_level);
if (!mysqli_stmt_execute($stmt)) {
    die('Unable to complete sign-in: ' . mysqli_stmt_error($stmt));
}

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data || !hash_equals((string) $data['password'], $password)) {
    header('Location: ../?error=' . urlencode('The email, password, or experience level was not recognized.'));
    exit;
}

session_regenerate_id(true);
unset($data['password']);
$_SESSION['data'] = $data;

header('Location: ../mains/dashboard.php');
exit;
