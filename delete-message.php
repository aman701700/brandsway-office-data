<?php

require_once __DIR__ . "/common/config.php";

if (isset($_GET['id'])) {
    $decryption = decryption($_GET['id']);
    if (!$decryption) {
        $_SESSION['error'] = "Data does not exist";
        header("Location: contact-enquiry.php");
        exit();
    }

    $delete_id = $decryption;

    $delete_id = mysqli_real_escape_string($db, $delete_id);
    $query = mysqli_query($db, "UPDATE form_data SET status=1 WHERE id=$delete_id");

    if ($query) {
        $_SESSION['success'] = 'Deletion successful';
    } else {
        $_SESSION['error'] = 'Error occurred during deletion';
    }
    header("Location: contact-enquiry.php");
    exit();
}
