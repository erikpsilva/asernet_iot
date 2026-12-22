<?php
declare(strict_types=1);

require_once dirname(__FILE__, 3) . '/_session.php';

require_once dirname(__FILE__, 3) . '/response.php';

if (empty($_SESSION['usuario'])) {
    json_response(['ok' => false, 'message' => 'Não autorizado.'], 401);
}

require_once dirname(__FILE__, 5) . '/config/database.php';
require_once dirname(__FILE__) . '/helpers.php';

require_once dirname(__FILE__, 5) . '/includes/promotions.php';
$pdo = getDbConnection();
[$catalog, $liveId] = promoList($pdo);
$campaignId = $_GET['promo'] ?? '';
if (!in_array($_SESSION['usuario']['nivel_acesso'] ?? '', ['admin','editor','cruzeiro'], true) || !isset($catalog[$campaignId])) {
    http_response_code(403);
    exit(json_encode(['ok'=>false,'message'=>'Promoção indisponível.']));
}
$suffix = promoSuffix($campaignId);
$campaignName = $catalog[$campaignId]['name'];
$stmt = $pdo->query("SELECT name, numbersLucky FROM campaign_people{$suffix} ORDER BY created_at DESC");
$rows = $stmt->fetchAll();

$data = [];
foreach ($rows as $row) {
    $entries = json_decode($row['numbersLucky'], true) ?? [];
    foreach ($entries as $e) {
        $data[] = [
            'name'         => $row['name'],
            'number'       => $e['number'],
            'date'         => formatDateBR($e['date']),
            'type'         => $e['type'],
            'nomeIndicado' => $e['nomeIndicado'] ?? null,
        ];
    }
}

json_response(['ok' => true, 'data' => $data]);
