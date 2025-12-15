<?php
require_once __DIR__ . "/common/config.php";
function getCountryByIp($ip)
{
    $apiUrl = "https://ipinfo.io/{$ip}/json";
    $response = file_get_contents($apiUrl);

    if ($response) {
        $data = json_decode($response, true);
        $region = isset($data["region"]) ? $data["region"] : "Unknown";
        $country = isset($data['country']) ? $data['country'] : 'Unknown';
        return [
            'country' => $country,
            'region' => $region
        ];
    }
    return 'Unknown';
}

$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $url = $conn->real_escape_string($data['url']);
    $title = $conn->real_escape_string($data['title']);
    $referrer = $conn->real_escape_string($data['referrer']);
    $device = $conn->real_escape_string($data['device']);
    $screenWidth = intval($data['screenWidth']);
    $screenHeight = intval($data['screenHeight']);
    $language = $conn->real_escape_string($data['language']);
    $timestamp = date("Y-m-d H:i:s");
    $ip = isset($data['ip']) ? $conn->real_escape_string($data['ip']) : 'Unknown';

    $country = 'Unknown';
    if ($ip !== 'Unknown' && !empty($ip)) {
        $regionData = getCountryByIp($ip);
        $country = $regionData['country'];
        $region = $regionData['region'];
    }

    $sql = "INSERT INTO user_data (url, title, referrer, device, screen_width, screen_height, language, timestamp, ip, country,region) 
            VALUES ('$url', '$title', '$referrer', '$device', $screenWidth, $screenHeight, '$language', '$timestamp', '$ip', '$country','$region')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid data"]);
}
$conn->close();
