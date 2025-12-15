<?php
session_start();
require_once(__DIR__ . "/common/config.php");

if (isset($_POST["save-website-contact-details"])) {
    $phone    = mysqli_real_escape_string($conn, trim(strip_tags($_POST['phone'] ?? '')));
    $phone2   = mysqli_real_escape_string($conn, trim(strip_tags($_POST['phone2'] ?? '')));
    $email    = mysqli_real_escape_string($conn, trim(strip_tags($_POST['email'] ?? '')));
    $email2   = mysqli_real_escape_string($conn, trim(strip_tags($_POST['email2'] ?? '')));
    $address  = mysqli_real_escape_string($conn, trim(strip_tags($_POST['address'] ?? '')));
    $address2 = mysqli_real_escape_string($conn, trim(strip_tags($_POST['address2'] ?? '')));

    if (empty($phone) && empty($phone2) && empty($email) && empty($email2) && empty($address) && empty($address2)) {
        $_SESSION['error'] = 'Please enter details';
        header("Location: contact.php");
        exit;
    }

    $result = $conn->query("SELECT id FROM website_settings LIMIT 1");

    if ($result && $result->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE website_settings SET phone = ?, phone2 = ?, email = ?, email2 = ?, address = ?, address2 = ? LIMIT 1");
        $stmt->bind_param("ssssss", $phone, $phone2, $email, $email2, $address, $address2);
        $success = $stmt->execute();
        $stmt->close();
        if ($success) {
            $_SESSION['success'] = 'Details updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update details';
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO website_settings (phone, phone2, email, email2, address, address2) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $phone, $phone2, $email, $email2, $address, $address2);
        $success = $stmt->execute();
        $stmt->close();
        if ($success) {
            $_SESSION['success'] = 'Details updated successfully';
        } else {
            $_SESSION['error'] = 'Failed to update details';
        }
    }

    header("Location: contact.php");
    exit;
}
