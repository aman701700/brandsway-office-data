<?php

if (!isset($_GET["ref"]) || empty($_GET["ref"])) {
    header("Location: blog-list.php");
    exit();
}

require_once(__DIR__ . "/common/config.php");

$decryption = decryption($_GET['ref']);
if (!$decryption || !is_numeric($decryption)) {
    header("Location: blog-list.php");
    exit();
}

$sql = "SELECT * FROM blogs WHERE id = ? AND deleted = 0";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    $_SESSION['error'] = "Error preparing query.";
    header("Location: blog-list.php");
    exit();
}

$stmt->bind_param("i", $decryption);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Blog not available or already deleted.";
    header("Location: blog-list.php");
    exit();
}

$deleteSql = "UPDATE blogs SET deleted = 1 WHERE id = ?";
$deleteStmt = $conn->prepare($deleteSql);
if (!$deleteStmt) {
    $_SESSION['error'] = "Error in Deleting Blog.";
    header("Location: blog-list.php");
    exit();
}

$deleteStmt->bind_param("i", $decryption);
$deleteStmt->execute();

if ($deleteStmt->affected_rows > 0) {
    $_SESSION['success'] = "Blog deleted successfully.";
} else {
    $_SESSION['error'] = "Error deleting the blog.";
}

header("Location: blog-list.php");
exit();
