<?php
header('Content-Type: text/xml');
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
$pages = [
    ['loc' => 'https://www.expertstaxconsultants.com/', 'lastmod' => '2025-07-25', 'priority' => '1.0'],
    ['loc' => 'https://www.expertstaxconsultants.com/about-us', 'lastmod' => '2025-07-25', 'priority' => '0.8'],
    ['loc' => 'https://www.expertstaxconsultants.com/accounting-bookkeeping', 'lastmod' => '2025-07-25', 'priority' => '0.8'],
    ['loc' => 'https://www.expertstaxconsultants.com/auditing-reviewing', 'lastmod' => '2025-07-25', 'priority' => '0.8'],
    ['loc' => 'https://www.expertstaxconsultants.com/business-setup', 'lastmod' => '2025-07-25', 'priority' => '0.8'],
    ['loc' => 'https://www.expertstaxconsultants.com/company-incorporation', 'lastmod' => '2025-07-25', 'priority' => '0.8'],
    ['loc' => 'https://www.expertstaxconsultants.com/contact-us', 'lastmod' => '2025-07-25', 'priority' => '0.7'],
    ['loc' => 'https://www.expertstaxconsultants.com/faq', 'lastmod' => '2025-07-25', 'priority' => '0.7'],
    ['loc' => 'https://www.expertstaxconsultants.com/hr-consultancy', 'lastmod' => '2025-07-25', 'priority' => '0.8'],
    ['loc' => 'https://www.expertstaxconsultants.com/news', 'lastmod' => '2025-07-25', 'priority' => '0.7'],
    ['loc' => 'https://www.expertstaxconsultants.com/profile', 'lastmod' => '2025-07-25', 'priority' => '0.7'],
    ['loc' => 'https://www.expertstaxconsultants.com/vat-compliance', 'lastmod' => '2025-07-25', 'priority' => '0.8'],
];
foreach ($pages as $page) {
    echo "<url>";
    echo "<loc>" . htmlspecialchars($page['loc']) . "</loc>";
    echo "<lastmod>" . $page['lastmod'] . "</lastmod>";
    echo "<priority>" . $page['priority'] . "</priority>";
    echo "</url>";
}
echo '</urlset>';
?>