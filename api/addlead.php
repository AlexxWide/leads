<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$leadsFile = '../leads.json';

function readLeads() {
    global $leadsFile;
    if (!file_exists($leadsFile)) {
        file_put_contents($leadsFile, '[]');
        return [];
    }
    $data = file_get_contents($leadsFile);
    return json_decode($data, true) ?: [];
}

function saveLeads($leads) {
    global $leadsFile;
    file_put_contents($leadsFile, json_encode($leads, JSON_PRETTY_PRINT));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$requiredFields = ['firstName', 'lastName', 'phone', 'email'];
$errors = [];

foreach ($requiredFields as $field) {
    if (empty($input[$field])) {
        $errors[] = "Field $field is required";
    }
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['error' => 'Validation failed', 'details' => $errors]);
    exit;
}

$leads = readLeads();

$newLead = [
    'id' => count($leads) + 1,
    'firstName' => $input['firstName'] ?? '',
    'lastName' => $input['lastName'] ?? '',
    'phone' => $input['phone'] ?? '',
    'email' => $input['email'] ?? '',
    
    'box_id' => $input['box_id'] ?? 28,
    'offer_id' => $input['offer_id'] ?? 5,
    'countryCode' => $input['countryCode'] ?? 'GB',
    'language' => $input['language'] ?? 'en',
    'password' => $input['password'] ?? 'qwerty12',
    
    'ip' => $input['ip'] ?? '',
    'landingUrl' => $input['landingUrl'] ?? '',
    
    'status' => 'new',
    'ftd' => 'no',
    'created_at' => date('Y-m-d H:i:s'),
    'updated_at' => date('Y-m-d H:i:s')
];

$leads[] = $newLead;

saveLeads($leads);

http_response_code(200);
echo json_encode([
    'status' => 'success',
    'message' => 'Lead added successfully',
    'lead_id' => $newLead['id'],
    'data' => $newLead
]);
?>