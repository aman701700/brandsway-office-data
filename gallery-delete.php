<?php

if (!isset($_GET["ref"]) || empty($_GET["ref"])) {
    header("Location: gallery.php");
    exit();
}

require_once(__DIR__ . "/common/config.php");

$decryption = decryption($_GET['ref']);
if (!$decryption || !is_numeric($decryption)) {
    header("Location: gallery.php");
    exit();
}

$sql = "SELECT gallery FROM gallery WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $decryption);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Image not available.";
    header("Location: gallery.php");
    exit();
}

$row = $result->fetch_assoc();
$image = $row['gallery'];

$imagePath = __DIR__ . "/assets/img/" . $image;
if (file_exists($imagePath)) {
    if (!unlink($imagePath)) {
        $_SESSION['error'] = "Failed to delete image from server.";
        header("Location: gallery.php");
        exit();
    }
}

$deleteSql = "DELETE FROM gallery WHERE id = ?";
$deleteStmt = $conn->prepare($deleteSql);
$deleteStmt->bind_param("i", $decryption);
$deleteStmt->execute();

$_SESSION['success'] = "Image deleted successfully.";
header("Location: gallery.php");
exit();
