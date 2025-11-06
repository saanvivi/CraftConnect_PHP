<?php
header('Content-Type: application/json');
require __DIR__.'/../includes/db_connect.php';
$stores = iterator_to_array($db->stores->find([], [ 'projection' => [ 'store_name' => 1, 'category' => 1, 'region' => 1, 'latitude' => 1, 'longitude' => 1 ] ]));
// Normalize ObjectId to string
foreach ($stores as &$s) { if (isset($s['_id'])) $s['_id'] = (string)$s['_id']; }
echo json_encode($stores);

