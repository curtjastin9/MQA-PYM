<?php
/* The website calls api_bulk.php?action=site_upcoming (same address as in the attendance system).
   Here it simply hands over to api_site.php. */
if (($_GET['action'] ?? '') === 'site_upcoming') { require __DIR__ . '/api_site.php'; exit; }
header('Content-Type: application/json');
echo json_encode(['success' => false, 'message' => 'Unknown action.', 'data' => null]);
