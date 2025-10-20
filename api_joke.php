<?php
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

$joke = getChuckNorrisJoke();
echo json_encode(['joke' => $joke]);
?>
