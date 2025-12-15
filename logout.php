<?php
session_start();
session_unset(); 
$_SESSION["error"] = "Login Expired";

header("Location: login.php");
exit();
