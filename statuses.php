<?php
session_start();
require_once 'config.php';

function getLeadsStatuses($dateFrom = null, $dateTo = null) {
    $apiUrl = API_BASE_URL . '/getstatuses.php';
    
    $params = [];
    if ($dateFrom) $params['dateFrom'] = $dateFrom;
    if ($dateTo) $params['dateTo'] = $dateTo;
    
    $url = $apiUrl;
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . API_TOKEN
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($httpCode === 200) {
        $data = json_decode($response, true);
        if (is_array($data)) {
            return $data;
        }
    }
    
    error_log("Statuses API Error - HTTP Code: " . $httpCode . ", Error: " . $curlError);
    return [];
}

$dateFrom = $_GET['dateFrom'] ?? '';
$dateTo = $_GET['dateTo'] ?? '';

$leads = getLeadsStatuses($dateFrom, $dateTo);
$error = null;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статусы лидов</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-link">Добавить лид</a>
            <a href="statuses.php" class="nav-link active">Статусы лидов</a>
        </div>
    </nav>

    <div class="container">
        <h1>Статусы лидов</h1>
        
        <div class="filters">
            <form method="GET" class="filters-form">
                <div class="form-group">
                    <label for="dateFrom">Дата от</label>
                    <input type="date" id="dateFrom" name="dateFrom" value="<?= htmlspecialchars($dateFrom) ?>">
                </div>
                
                <div class="form-group">
                    <label for="dateTo">Дата до</label>
                    <input type="date" id="dateTo" name="dateTo" value="<?= htmlspecialchars($dateTo) ?>">
                </div>
                
                <button type="submit" class="btn btn-secondary">Применить фильтр</button>
                <a href="statuses.php" class="btn btn-outline">Сбросить</a>
            </form>
        </div>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php elseif (empty($leads)): ?>
            <div class="loading">Нет данных для отображения</div>
            <div class="debug-info">
                <p><strong>Отладочная информация:</strong></p>
                <p>Параметры фильтра: dateFrom=<?= $dateFrom ?>, dateTo=<?= $dateTo ?></p>
                <p>Найдено лидов: 0</p>
                <p>Попробуйте добавить лид на странице <a href="index.php">добавления лидов</a></p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Имя</th>
                            <th>Телефон</th>
                            <th>Статус</th>
                            <th>FTD</th>
                            <th>Box ID</th>
                            <th>Offer ID</th>
                            <th>Country</th>
                            <th>Language</th>
                            <th>Дата создания</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leads as $lead): ?>
                            <tr>
                                <td><?= htmlspecialchars($lead['id'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($lead['email'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars(($lead['firstName'] ?? '') . ' ' . ($lead['lastName'] ?? '')) ?></td>
                                <td><?= htmlspecialchars($lead['phone'] ?? 'N/A') ?></td>
                                <td>
                                    <span class="status-badge status-<?= htmlspecialchars($lead['status'] ?? 'unknown') ?>">
                                        <?= htmlspecialchars($lead['status'] ?? 'N/A') ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="ftd-badge ftd-<?= htmlspecialchars($lead['ftd'] ?? 'no') ?>">
                                        <?= htmlspecialchars($lead['ftd'] ?? 'no') ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($lead['box_id'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($lead['offer_id'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($lead['countryCode'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($lead['language'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($lead['created_at'] ?? 'N/A') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="summary">
                <p>Всего лидов: <strong><?= count($leads) ?></strong></p>
            </div>
            
            <details class="debug-info">
                <summary>Отладочная информация (JSON данные)</summary>
                <pre><?= htmlspecialchars(json_encode($leads, JSON_UNESCAPED_SLASHES)) ?></pre>
            </details>
        <?php endif; ?>
    </div>
</body>
</html>