<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
header('Content-Type: application/xml; charset=UTF-8');

$pages = [
    'index.php' => '1.0',
    'about.php' => '0.9',
    'leadership.php' => '0.8',
    'vision-mission.php' => '0.8',
    'annual-reports.php' => '0.8',
    'programs.php' => '0.9',
    'skill-development.php' => '0.8',
    'women-empowerment.php' => '0.8',
    'education.php' => '0.8',
    'healthcare.php' => '0.8',
    'environment.php' => '0.7',
    'child-welfare.php' => '0.7',
    'elderly-care.php' => '0.7',
    'community-development.php' => '0.7',
    'road-safety.php' => '0.6',
    'presence.php' => '0.8',
    'csr.php' => '0.9',
    'gallery.php' => '0.7',
    'career.php' => '0.6',
    'notices.php' => '0.6',
    'contact.php' => '0.8',
    'privacy.php' => '0.3',
];

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $file => $pri):
    $loc = $file === 'index.php' ? url_for() : url_for($file);
    ?>
  <url>
    <loc><?= e($loc) ?></loc>
    <changefreq>weekly</changefreq>
    <priority><?= e($pri) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
