<?php
require_once __DIR__ . "/common/config.php";
if (!isset($_FILES['images']) || empty($_FILES['images']['name'][0])) {
    $_SESSION['error'] = "No image files selected.";
    echo "<script>window.location.href='gallery.php';</script>";
    exit;
}

$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
$uploadDir = 'assets/img/';
$uploaded = [];

foreach ($_FILES['images']['name'] as $key => $name) {
    $tmpName = $_FILES['images']['tmp_name'][$key];
    $type = $_FILES['images']['type'][$key];
    $error = $_FILES['images']['error'][$key];
    $size = $_FILES['images']['size'][$key];

    if ($error !== 0) {
        $_SESSION['error'] = "Error uploading file: $name";
        continue;
    }

    if (!in_array($type, $allowedTypes)) {
        $_SESSION['error'] = "Invalid file type for: $name";
        continue;
    }

    if ($size > 5 * 1024 * 1024) {
        $_SESSION['error'] = "File too large: $name";
        continue;
    }

    $ext = pathinfo($name, PATHINFO_EXTENSION);
    $uniqueName = uniqid('img_', true) . '.' . $ext;
    $destination = $uploadDir . $uniqueName;

    if (move_uploaded_file($tmpName, $destination)) {
        $uploaded[] = $uniqueName;
    } else {
        $_SESSION['error'] = "Failed to move file: $name";
    }
}
$date = date("Y-m-d H:i:s");
if (!empty($uploaded)) {
    $stmt = $conn->prepare("INSERT INTO gallery (gallery, created_at) VALUES (?,?)");
    foreach ($uploaded as $file) {
        $stmt->bind_param("ss", $file,$date);
        $stmt->execute();
    }
}

echo "<script>window.location.href='gallery.php';</script>";
exit;
