<?php

require_once __DIR__ . "/common/config.php";

function clean_plaintext($data)
{
    $data = trim($data);
    $data = strip_tags($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}


$name = clean_plaintext($_POST['name']);
$email_raw = clean_plaintext($_POST['email']);
$email = filter_var($email_raw, FILTER_SANITIZE_EMAIL);
$phone = clean_plaintext($_POST['phone']);
$subject = clean_plaintext($_POST['subject']);
$message = clean_plaintext($_POST['message']);
$date_time = date('Y-m-d H:i:s');

$page_url = $_POST['page_url'] ?? '';
$page_url = trim($page_url);
$page_url = strip_tags($page_url);
$page_url = htmlspecialchars($page_url, ENT_QUOTES, 'UTF-8');
if (!filter_var($page_url, FILTER_VALIDATE_URL)) {
    echo "<script>alert('Error: Invalid Url Format..'); window.location.href = '" . ROOT . "';</script>";
    exit;
}
if (preg_match('/<script|javascript:/i', $page_url)) {
    echo "<script>alert('Error: Malicious content detected in URL..'); window.location.href = '" . ROOT . "';</script>";
    exit;
}

if (
    empty($name) ||
    empty($email) ||
    empty($phone) ||
    empty($subject) ||
    empty($message)
) {
    echo "<script>alert('Error: All fields are required.'); window.location.href = '" . ROOT . "';</script>";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Invalid email format.'); window.location.href = '" . ROOT . "';</script>";
    exit();
}

$stmt = mysqli_prepare($conn, "INSERT INTO form_data (name, email, phone, service, message, date_time,page_url) VALUES (?, ?, ?, ?, ?, ?, ?)");

if ($stmt === false) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "sssssss", $name, $email, $phone, $subject, $message, $date_time, $page_url);

if (mysqli_stmt_execute($stmt)) {

    echo "<script>window.location.href = '" . ROOT . "thanks.php';</script>";
} else {
    echo "<script>alert('Enquiry Failed.'); window.location.href = '" . ROOT . "';</script>";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
