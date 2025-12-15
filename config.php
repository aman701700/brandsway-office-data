<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Kolkata');

$host = "localhost";
$user = "root";   //u797393545_expertTaxConsu
$password = ""; //K+G/&cI:;8@t
$database = "u797393545_expertTaxConsultant";


$conn = mysqli_connect($host, $user, $password, $database);
$db = $conn;


$logo_setting_config = $conn->query("SELECT * FROM website_settings LIMIT 1");
$social_media_config = $conn->query("SELECT * FROM social_media LIMIT 1");

if ($logo_setting_config->num_rows > 0) {
    $logo_setting_configData = $logo_setting_config->fetch_object();

    $logo = $logo_setting_configData->logo_header;
    $footer_logo = $logo_setting_configData->logo_footer;
    $favicon = $logo_setting_configData->favicon;

    $phone = $logo_setting_configData->phone;
    $phone2 = $logo_setting_configData->phone2;
    $email = $logo_setting_configData->email;
    $email2 = $logo_setting_configData->email2;
    $address = $logo_setting_configData->address;
    $address2 = $logo_setting_configData->address2;
} else {
    $logo = $footer_logo = $favicon = '';
    $phone = $phone2 = $email = $email2 = '';
    $address = $address2 = '';
}

if ($social_media_config->num_rows > 0) {
    $social_media_configData = $social_media_config->fetch_object();
    $facebook  = $social_media_configData->facebook;
    $instagram = $social_media_configData->instagram;
    $youtube   = $social_media_configData->youtube;
    $twitter   = $social_media_configData->twitter;
    $linkedin  = $social_media_configData->linkedin;
} else {
    $facebook = $instagram = $youtube = $twitter = $linkedin = "";
}
$whatsapp = "971581242195";
$website_name = "Expert Tax Consultants";
$location_map = "https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7117.209311875224!2d80.91602700000001!3d26.884299!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3999561e8fba8c69%3A0x122b6036c580c584!2sBappa%20Lawn!5e0!3m2!1sen!2sin!4v1745951309277!5m2!1sen!2sin";
require_once __DIR__ . "/functions.php";
define("ROOT", "https://www.expertstaxconsultants.com/");
define("ADMIN", "https://www.expertstaxconsultants.com/control-hub-access-8320/");

define("ANALYTICS_SUBMISSION_PATH", ADMIN . "/analytics-update.php");



// call this function  in footer page 
// __init__();
