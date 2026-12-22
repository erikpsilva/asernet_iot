<?php
require ROOT . '/admin/includes/auth_check.php';
require_once ROOT . '/includes/promotions.php';
if (!$_isCruzeiroUp) { http_response_code(403); exit; }
$db = getDbConnection();
[$list,$active] = promoList($db);
$url = ADMIN_BASE_URL.'/cruzeiroconfiguracao';
$_SESSION['promoToken'] = $_SESSION['promoToken'] ?? bin2hex(random_bytes(32));
$hidden = '<input type="hidden" name="token" value="'.$_SESSION['promoToken'].'">';
$id = $_GET['edit'] ?? '';
if ($id && $id !== 'new' && !isset($list[$id])) { http_response_code(404); exit; }
$form = $list[$id] ?? ['reg'=>'Regulamento da promoção'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['promoToken'], $_POST['token'] ?? '')) { http_response_code(403); exit('Sessão expirada ou envio muito grande.'); }
    try {
        if (isset($_POST['toggle']) && isset($list[$_POST['toggle']])) {
            $target = $_POST['toggle'];
            if (isset($_POST['disable'])) {
                $db->prepare("UPDATE system_settings SET setting_value='' WHERE setting_key='promotion:active' AND setting_value=?")->execute([$target]);
            } else {
                promoSet($db,'active',$target);
            }
        } elseif ($id) {
            promoSave($db,$id,$_POST,$list);
        }
        header('Location: '.$url.'?saved=1',true,303);
        exit;
    } catch (Throwable $e) {
        $error = $e instanceof InvalidArgumentException ? $e->getMessage() : 'Não foi possível salvar. Confira as permissões de criação de tabelas e de envio de arquivos.';
        $form = array_intersect_key($_POST,array_flip(['name','title','summary','description','prize','rules','reg','date'])) + $form;
    }
}
?>
<!doctype html><html lang="pt-BR"><head>
<title>Promoções | AserNet</title>
<?php include ROOT.'/admin/includes/assets.php'; ?>
<style>
.promos{max-width:1000px;color:#071e48;line-height:1.5}
.promos article,.promos header,.promos nav{display:flex;align-items:center;gap:14px;flex-wrap:wrap;justify-content:space-between}
.promos article,.promos section{background:white;border:1px solid #d9e6fc;border-radius:14px;padding:24px;margin:18px 0}
.promos p,.promos small{color:#536788;font-size:14px;margin:8px 0}
.promos a,.promos button{color:#075fff;font-weight:600;font-size:14px;cursor:pointer}
.promos .action{display:inline-block;background:#075fff;color:white;border:none;padding:12px 18px;border-radius:9px;font-size:14px}
.promos .off{background:#af3044}
.promos b{font-size:12px;color:#59687e;background:#eef3fa;padding:4px 10px;border-radius:16px}
.promos b.live{background:#dcf8ed;color:#06724b}
.promos label{display:block;font-size:14px;font-weight:600;margin:16px 0}
.promos input,.promos textarea{display:block;border:1px solid #cfdef5;border-radius:8px;width:100%;padding:12px;margin-top:6px;font-weight:400;font-size:15px;line-height:1.5;font-family:inherit;box-sizing:border-box}
.promos nav{justify-content:flex-start}
</style></head><body>
<?php include ROOT.'/admin/includes/header/header.php'; ?>
<div class="adminLayout">
<?php include ROOT.'/admin/includes/sidebar/sidebar.php'; ?>
<main class="adminLayout__content"><div class="promos">
<header><h1>Promoções</h1><a class="action" href="<?= $url ?>?edit=new">+ Nova promoção</a></header>
<p>Ativar uma promoção substitui a anterior na página inicial, no menu e no rodapé. Os bilhetes e relatórios ficam disponíveis no histórico de cada promoção.</p>
<?php if (isset($error)): ?><strong role="alert"><?= promoEscape($error) ?></strong>
<?php elseif (isset($_GET['saved'])): ?><strong role="status">Alterações salvas.</strong><?php endif ?>
<?php if ($id): ?>
<section><form method="post" enctype="multipart/form-data">
<?= $hidden ?>
<h2><?= $id==='new'?'Nova promoção · começa inativa':'Editar promoção' ?></h2>
<?php foreach (['name'=>'Nome no menu, rodapé e mensagens','title'=>'Título do banner e da página','summary'=>'Chamada curta do menu e do banner','description'=>'Descrição da promoção','prize'=>'Detalhes do prêmio, um por linha','rules'=>'Validade e condições (opcional)','date'=>'Sorteio · horário de Brasília','reg'=>'Título do regulamento'] as $key=>$label):
$value = promoEscape($form[$key] ?? ''); ?>
<label><?= $label ?>
<?php if (in_array($key,['description','prize','rules'])): ?>
<textarea rows="4" maxlength="6000" name="<?= $key ?>" <?= $key==='rules'?'':'required' ?>><?= $value ?></textarea>
<?php else: ?>
<input required maxlength="200" type="<?= $key==='date'?'datetime-local':'text' ?>" name="<?= $key ?>" value="<?= $key==='date'?substr($value,0,16):$value ?>">
<?php endif ?></label>
<?php endforeach ?>
<h3>Banner da página inicial</h3>
<label><input style="display:inline;width:auto" type="checkbox" name="timer" onchange="this.form.elements.until.disabled=!this.checked" <?= !empty($form['timer'])?'checked':'' ?>> Mostrar contagem regressiva</label>
<label>Fim da contagem · horário de Brasília
<input type="datetime-local" name="until" <?= empty($form['timer'])?'disabled':'' ?> value="<?= promoEscape(substr($form['until'] ?? '',0,16)) ?>"></label>
<p>Em branco, usa a data do sorteio. Sem a contagem, a capa aparece inteira como um banner clicável.</p>
<?php foreach (['image'=>'Capa horizontal · JPG, PNG ou WebP','pdf'=>'Regulamento · PDF'] as $key=>$label): ?>
<label><?= $label ?><input type="file" name="<?= $key ?>" accept="<?= $key==='pdf'?'application/pdf':'image/png,image/jpeg,image/webp' ?>"></label>
<?php if (!empty($form[$key])): ?><a target="_blank" rel="noopener" href="<?= BASE_URL ?>/uploads/<?= $key==='pdf'?'regulamento':'promocoes' ?>/<?= rawurlencode($form[$key]) ?>">Ver arquivo atual</a><?php endif ?>
<?php endforeach ?>
<p>Até 10 MB por arquivo. Deixe em branco para manter o arquivo atual.</p>
<nav><button class="action">Salvar promoção</button><a href="<?= $url ?>">Cancelar</a></nav>
</form></section>
<?php endif ?>
<?php foreach ($list as $key=>$item): $live = (string)$key===$active; ?>
<article><div><b class="<?= $live?'live':'' ?>"><?= $live?'Ativa':'Inativa' ?></b>
<h2><?= promoEscape($item['name']) ?></h2>
<p>Sorteio em <?= date('d/m/Y H:i',strtotime($item['date'])) ?> · <?= $item['timer']?'Banner com contagem':'Banner simples' ?></p>
<?php
$suffix = promoSuffix($key);
$stats = $db->query("SELECT (SELECT COUNT(*) FROM campaign_people{$suffix}) AS people, (SELECT COUNT(*) FROM lucky_numbers_registry{$suffix}) AS tickets")->fetch();
?>
<p><?= (int)$stats['people'] ?> participantes · <?= (int)$stats['tickets'] ?> bilhetes</p>
<nav><a href="<?= $url ?>?edit=<?= $key ?>">Editar</a>
<?php foreach (['consultarnumero'=>'Consulta','bilhetessorteio'=>'Bilhetes','relatorio'=>'Relatório'] as $path=>$label): ?>
<a href="<?= ADMIN_BASE_URL.'/'.$path.'?promo='.$key ?>"><?= $label ?></a>
<?php endforeach ?>
<?php if ($live): ?><a href="<?= ADMIN_BASE_URL ?>/cadastronumero">Cadastrar número</a><a href="<?= promoPath($key) ?>" target="_blank">Ver no site ↗</a><?php endif ?>
</nav></div>
<form method="post" action="<?= $url ?>"><?= $hidden ?>
<input type="hidden" name="toggle" value="<?= $key ?>">
<button class="action <?= $live?'off':'' ?>" name="<?= $live?'disable':'enable' ?>"><?= $live?'Desativar':'Ativar' ?></button>
</form></article>
<?php endforeach ?>
</div></main></div>
<?php include ROOT.'/admin/includes/footer/footer.php'; include ROOT.'/admin/includes/scripts.php'; ?>
</body></html>
