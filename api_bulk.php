<?php
/* The website calls api_bulk.php?action=site_upcoming and ?action=site_servers (same address as in the attendance system).
   Here it simply hands over to api_site.php. */
if (in_array(($_GET['action'] ?? ''), ['site_upcoming', 'site_servers'], true)) { require __DIR__ . '/api_site.php'; exit; }
if (strpos((string)($_GET['action'] ?? ''), 'about_') === 0) { require __DIR__ . '/api_about.php'; exit; }
header('Content-Type: application/json');
echo json_encode(['success' => false, 'message' => 'Unknown action.', 'data' => null]);
