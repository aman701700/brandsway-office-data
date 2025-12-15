<?php
function encryption($data, $secretKey = 'b7D!jY3aP@9vLz$wXgQmF&k#C2T*NpVh')
{
    $iv = random_bytes(16);
    $key = hash('sha256', $secretKey, true);
    $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    return rtrim(strtr(base64_encode($iv . $encrypted), '+/', '-_'), '=');
}

function decryption($encryptedData, $secretKey = 'b7D!jY3aP@9vLz$wXgQmF&k#C2T*NpVh')
{
    $key = hash('sha256', $secretKey, true);
    $decoded = base64_decode(strtr($encryptedData, '-_', '+/'), true);

    if ($decoded === false || strlen($decoded) < 17) {
        return false;
    }

    $iv = substr($decoded, 0, 16);
    $encrypted = substr($decoded, 16);

    $decrypted = openssl_decrypt($encrypted, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
    return $decrypted !== false ? $decrypted : false;
}
function allBlogs()
{
    global $conn;

    $query = "SELECT * FROM blogs WHERE deleted=0 ORDER BY id DESC";
    $result = mysqli_query($conn, $query);

    $blogs = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (!empty($row['created_at'])) {
                $row['created_at'] = date('d F, Y', strtotime($row['created_at']));
            }
            $blogs[] = $row;
        }
    }

    return $blogs;
}

function getBlogUsingSlug($slug)
{
    global $conn;

    $slug = mysqli_real_escape_string($conn, $slug);

    $query = "SELECT * FROM blogs WHERE slug = '$slug' AND deleted = 0 ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_object($result);

        if (!empty($row->created_at)) {
            $row->created_at = date('d F, Y', strtotime($row->created_at));
        }

        return $row;
    }

    return false;
}

function recentBlogs($ignore, $limit = "")
{
    global $conn;
    if($limit != ""){
        $limit = " LIMIT ".$limit;
    }
    $query = "SELECT image_alt,content,slug,image,blog_title as title,id,created_at FROM blogs WHERE deleted=0 AND id<> {$ignore} ORDER BY id DESC  {$limit}";
    $result = mysqli_query($conn, $query);

    $blogs = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (!empty($row['created_at'])) {
                $row['created_at'] = date('d F, Y', strtotime($row['created_at']));
            }
            $blogs[] = $row;
        }
    }

    return $blogs;
}
function galleryImages()
{
    global $conn;
    $sql = "SELECT gallery FROM gallery ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        return false;
    }
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}


function __init__()
{
    global $phone, $whatsapp;
    $contact_icons_script = '
    <style>
        .custom-contact-icon {position: fixed;bottom: 20px;width: 50px;height: 50px;background-color: #25d366;color: white;border-radius: 50%;display: flex;align-items: center;justify-content: center;font-size: 24px;text-decoration: none;z-index: 9999;box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }
        .custom-call-icon { left: 20px; background-color:rgb(138, 179, 201); }
        .custom-whatsapp-icon { right: 20px; background-color: #25d366; }
    </style>
    
    <a href="tel:' . $phone . '" class="custom-contact-icon custom-analytics-call-icon custom-call-icon" title="Call Us">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-telephone" viewBox="0 0 16 16">
            <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
        </svg>
    </a>
    
    <a href="https://wa.me/' . $whatsapp . '" target="_blank" class="custom-contact-icon custom-analytics-whatsapp-icon custom-whatsapp-icon" title="Chat on WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
            <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
        </svg>
    </a>
    <script> let admin_url_custom = "' . ADMIN . '";</script>
    <script src="' . ADMIN . 'assets/js/seo-js.js"></script>
    ';
    echo $contact_icons_script;


    $analytics_script = "
    <script>
        let analytics_update_path_cust = '" . ANALYTICS_SUBMISSION_PATH . "';
    </script>
    <script src='" . ADMIN . "assets/analytics.js' async></script> ";

    echo $analytics_script;
}
