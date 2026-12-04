<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

// Redirect to the Turin transfer page
$targetUrl = $config['home_url'] . 'transfert-turin-chamonix/';
header('Location: ' . $targetUrl, true, 301);
exit();
?>