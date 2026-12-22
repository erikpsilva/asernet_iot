<?php
declare(strict_types=1);

require_once dirname(__FILE__, 3) . '/_session.php';

if (empty($_SESSION['usuario'])) {
    http_response_code(401);
    exit('Não autorizado.');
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
$stmt     = $pdo->query("SELECT * FROM campaign_people{$suffix} ORDER BY created_at ASC");
$rows     = $stmt->fetchAll();
$filename = 'relatorio_'.$campaignId.'_' . date('Ymd_His') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
fwrite($output, "\xEF\xBB\xBF"); // BOM UTF-8

fputcsv($output, ['Nome', 'CPF', 'E-mail', 'Telefone', 'Número da sorte', 'Data de geração', 'Motivo', 'Indicado para quem'], ';');

foreach ($rows as $row) {
    $entries = json_decode($row['numbersLucky'], true) ?? [];
    if (empty($entries)) {
        fputcsv($output, [$row['name'], $row['cpf'], $row['email'], $row['phone'], '', '', '', ''], ';');
        continue;
    }
    foreach ($entries as $e) {
        fputcsv($output, [
            $row['name'],
            $row['cpf'],
            $row['email'],
            $row['phone'],
            $e['number'],
            formatDateBR($e['date']),
            $e['type'] === 'signup' ? 'Assinatura' : 'Indicação',
            $e['nomeIndicado'] ?? '',
        ], ';');
    }
}

fclose($output);
