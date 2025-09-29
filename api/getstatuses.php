<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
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

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$dateFrom = $_GET['dateFrom'] ?? '';
$dateTo = $_GET['dateTo'] ?? '';

$leads = readLeads();

if ($dateFrom || $dateTo) {
    $filteredLeads = [];
    foreach ($leads as $lead) {
        $leadDate = date('Y-m-d', strtotime($lead['created_at']));
        
        $include = true;
        if ($dateFrom && $leadDate < $dateFrom) {
            $include = false;
        }
        if ($dateTo && $leadDate > $dateTo) {
            $include = false;
        }
        
        if ($include) {
            $filteredLeads[] = $lead;
        }
    }
    $leads = $filteredLeads;
}

$formattedLeads = [];
foreach ($leads as $lead) {
    $formattedLeads[] = [
        'id' => $lead['id'],
        'email' => $lead['email'],
        'status' => $lead['status'],
        'ftd' => $lead['ftd'],
        'firstName' => $lead['firstName'],
        'lastName' => $lead['lastName'],
        'phone' => $lead['phone'],
        'created_at' => $lead['created_at'],
        'box_id' => $lead['box_id'] ?? 'N/A',
        'offer_id' => $lead['offer_id'] ?? 'N/A',
        'countryCode' => $lead['countryCode'] ?? 'N/A',
        'language' => $lead['language'] ?? 'N/A'
    ];
}

http_response_code(200);
echo json_encode($formattedLeads);
?>