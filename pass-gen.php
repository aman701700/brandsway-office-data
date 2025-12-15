<?php
$newPassword = "mypassword123"; // set your new admin password
$hash = password_hash($newPassword, PASSWORD_DEFAULT);

echo "Hashed password: " . $hash;
?>