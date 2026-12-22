<?php
require_once dirname(__DIR__) . '/config/database.php';

function promoEscape($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function promoList(PDO $db) {
    $rows = $db->query("SELECT setting_key, setting_value FROM system_settings WHERE setting_key LIKE 'promotion:%' OR setting_key IN ('sorteio_date','regulamento_titulo','regulamento_pdf') ORDER BY id DESC")->fetchAll(PDO::FETCH_KEY_PAIR);
    $list = [];
    foreach ($rows as $key => $json) {
        if (preg_match('/^promotion:([a-f0-9]{16}|cruzeiro)$/D', $key, $m)) {
            $list[$m[1]] = json_decode($json, true, 32, JSON_THROW_ON_ERROR);
        }
    }
    $list['cruzeiro'] = ($list['cruzeiro'] ?? []) + [
        'name'=>'Cruzeiro AserNet', 'title'=>'Conexão em alto mar',
        'summary'=>'Concorra a uma viagem de cruzeiro para duas pessoas.',
        'description'=>'Clientes AserNet podem participar do sorteio de um cruzeiro internacional a bordo do MSC Divina, com saída de Santos em 31/01/2027.',
        'prize'=>"7 noites de viagem\nDestinos incríveis\nExperiência completa para 2 pessoas",
        'rules'=>'Promoção válida de 01/06/2024 a 31/12/2026.',
        'date'=>$rows['sorteio_date'] ?? '', 'pdf'=>$rows['regulamento_pdf'] ?? '',
        'reg'=>$rows['regulamento_titulo'] ?? 'Regulamento', 'image'=>'','timer'=>true,'until'=>$rows['sorteio_date'] ?? ''
    ];
    return [$list, $rows['promotion:active'] ?? ''];
}

function promoPath($id) {
    return BASE_URL . ($id === 'cruzeiro' ? '/cruzeiro' : '/promocao/' . $id);
}

// Os dados originais ficam nas tabelas sem sufixo.
function promoSuffix($id) {
    if ($id === 'cruzeiro') return '';
    if (!preg_match('/^[a-f0-9]{16}$/D', $id)) throw new InvalidArgumentException();
    return '_' . $id;
}

function promoUpload($field, $current) {
    $file = $_FILES[$field] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return $current;
    $types = $field === 'pdf' ? ['application/pdf'=>'pdf'] : ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if ($file['error'] || $file['size'] > 10485760 || !isset($types[$mime = mime_content_type($file['tmp_name'])])) {
        throw new InvalidArgumentException('Arquivo inválido. Use PDF para o regulamento e JPG, PNG ou WebP para a capa, até 10 MB.');
    }
    $dir = dirname(__DIR__) . '/uploads/' . ($field === 'pdf' ? 'regulamento' : 'promocoes');
    $name = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (!move_uploaded_file($file['tmp_name'], $dir.'/'.$name)) throw new RuntimeException();
    return $name;
}

function promoSave(PDO $db, $id, $input, $list) {
    $original = $list[$id] ?? [];
    $data = [];
    foreach (['name','title','summary','description','prize','rules','date','reg'] as $key) {
        $data[$key] = trim($input[$key] ?? '');
        if (!$data[$key] && $key !== 'rules') throw new InvalidArgumentException('Preencha os campos obrigatórios.');
    }
    $date = DateTime::createFromFormat('Y-m-d\TH:i', $data['date']);
    if (!$date || $date->format('Y-m-d\TH:i') !== $data['date']) throw new InvalidArgumentException('Data inválida.');
    $data['date'] .= ':00';
    $data['timer'] = isset($input['timer']);
    $data['until'] = $data['date'];
    if (!empty($input['until'])) {
        $until = DateTime::createFromFormat('Y-m-d\TH:i', $input['until']);
        if (!$until || $until->format('Y-m-d\TH:i') !== $input['until']) throw new InvalidArgumentException('Contagem inválida.');
        $data['until'] = $input['until'].':00';
    }
    $data['image'] = promoUpload('image', $original['image'] ?? '');
    $data['pdf'] = promoUpload('pdf', $original['pdf'] ?? '');
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    if (strlen($json)>60000) throw new InvalidArgumentException('Reduza o tamanho dos textos.');
    if (!$original) {
        $id = bin2hex(random_bytes(8));
        $suffix = promoSuffix($id);
        foreach (['campaign_people','lucky_numbers_registry'] as $table) {
            $db->exec("CREATE TABLE {$table}{$suffix} LIKE {$table}");
        }
    }
    promoSet($db, $id, $json);
    return $id;
}

function promoSet(PDO $db, $key, $value) {
    $db->prepare("INSERT INTO system_settings(setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)")->execute(['promotion:'.$key,$value]);
}
