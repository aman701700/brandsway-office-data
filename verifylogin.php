<?php
require_once(dirname(__FILE__) . "/common/config.php");
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];


    $stmt = $conn->prepare("SELECT id, name, email_id, password FROM admin WHERE email_id = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['id'] = $row['id'];
            $_SESSION['email'] = $row['email_id'];
            $_SESSION['name'] = $row['name'];
            header("Location: dashboard.php");
            exit;
        } else {
            $_SESSION['error'] = 'Invalid Login Details.';
            header("Location: login.php");
            exit;
        }
    } else {
        $_SESSION['error'] = 'Invalid Login Details.';
        header("Location: login.php");
        exit;
    }
}
