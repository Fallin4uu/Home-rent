<?php
header('Content-Type: application/json');
require_once 'includes/functions.php';

$response = [
    'status' => 'error',
    'message' => 'Invalid request.'
];

if (isset($_POST['nid'])) {
    $nid = trim($_POST['nid']);
    if (verifyNID($nid)) {
        $response['status'] = 'success';
        $response['message'] = 'NID format appears valid.';
    } else {
        $response['message'] = 'Invalid NID format.';
    }
}

echo json_encode($response);