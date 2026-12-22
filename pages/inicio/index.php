<?php
// ── Banner (hero) ──────────────────────────────────────────────────────────
$_bn_inicio = [
    'titulo'             => 'Mais que internet.',
    'titulo_destaque'    => 'Soluções completas',
    'titulo_complemento' => 'para sua vida.',
    'texto'              => 'Tecnologia, conectividade e segurança para sua casa ou empresa funcionarem melhor.',
    'bullets'            => ['Internet', 'Wi-Fi inteligente', 'Segurança', 'Mobilidade', 'Telefonia', 'Soluções empresariais'],
    'preco'              => '',
    'btn1_texto'         => 'Falar com um consultor',
    'btn2_texto'         => '0800 222 5262',
    'imagem'             => '',
];
try {
    require_once ROOT . '/config/database.php';
    $_pdo_bn = getDbConnection(true);
    $_row_bn = $_pdo_bn->prepare("SELECT setting_value FROM system_settings WHERE setting_key = 'inicio_banner' LIMIT 1");
    $_row_bn->execute();
    $_row_bn = $_row_bn->fetch();
    if ($_row_bn && !empty($_row_bn['setting_value'])) {
        $_db_bn = json_decode($_row_bn['setting_value'], true);
        if (is_array($_db_bn)) {
            foreach (['titulo','titulo_destaque','titulo_complemento','texto','preco','btn1_texto','btn2_texto','imagem'] as $_k_bn) {
                if (array_key_exists($_k_bn, $_db_bn)) $_bn_inicio[$_k_bn] = $_db_bn[$_k_bn];
            }
            if (!empty($_db_bn['bullets']) && is_array($_db_bn['bullets'])) $_bn_inicio['bullets'] = $_db_bn['bullets'];
        }
    }
    unset($_pdo_bn, $_row_bn, $_db_bn, $_k_bn);
} catch (Throwable $_e_bn) { unset($_e_bn); }


$_homeContent = [
    'intro_titulo'    => 'Uma empresa. Diversas soluções conectadas.',
    'intro_subtitulo' => 'A AserNet integra internet, mobilidade, segurança e conectividade para simplificar sua rotina e melhorar sua experiência.',
    'cards_casa' => [
        ['titulo'=>'Internet Residencial', 'descricao'=>'1 Giga com estabilidade e cobertura inteligente.',     'imagem'=>'imgInternetResidencial.png', 'link_texto'=>'Ver planos',       'link_href'=>'/residencial'],
        ['titulo'=>'Wi-Fi Mesh',           'descricao'=>'Cobertura inteligente para toda a casa.',              'imagem'=>'imgWifiMesh.png',             'link_texto'=>'Conhecer solução', 'link_href'=>'/wifimesh'],
        ['titulo'=>'Câmeras de Segurança', 'descricao'=>'Monitoramento em tempo real pelo celular.',            'imagem'=>'imgCameraDeSeguranca.png',    'link_texto'=>'Ver solução',      'link_href'=>'/cameradeseguranca'],
        ['titulo'=>'Aser Mobile',          'descricao'=>'Conectividade dentro e fora de casa.',                 'imagem'=>'imgAserMobile.png',           'link_texto'=>'Ver planos',       'link_href'=>'/planomovel'],
    ],
    'cards_empresa' => [
        ['titulo'=>'Internet PME',         'descricao'=>'Conectividade estável para empresas.',                 'imagem'=>'imgInternetPME.png',          'link_texto'=>'Ver soluções',     'link_href'=>'/internetpme'],
        ['titulo'=>'Wi-Fi Profissional',   'descricao'=>'Rede preparada para múltiplos dispositivos.',          'imagem'=>'imgWifiProfissional.png',     'link_texto'=>'Ver solução',      'link_href'=>'/wifiprofissional'],
        ['titulo'=>'Telefonia Empresarial','descricao'=>'Mais comunicação e produtividade.',                    'imagem'=>'imgTelefoniaEmpresarial.png', 'link_texto'=>'Ver solução',      'link_href'=>'/telefoniaempresarial'],
        ['titulo'=>'Link Dedicado',        'descricao'=>'Conexão exclusiva para operações críticas.',           'imagem'=>'imgLinkDEdicado.png',         'link_texto'=>'Ver solução',      'link_href'=>'/linkdedicado'],
    ],
    'cards_seguranca' => [
        ['titulo'=>'Rastreamento Veicular','descricao'=>'Acompanhe seu veículo em tempo real pelo celular.',    'imagem'=>'imgRastreamentoVeicular.png', 'link_texto'=>'Ver solução',      'link_href'=>'/rastreamentoveicular'],
    ],
];
try {
    require_once ROOT . '/config/database.php';
    $_pdo  = getDbConnection(true);
    $_stmt = $_pdo->query("SELECT setting_key, setting_value FROM system_settings WHERE setting_key='home_content'");
    $_cfg  = [];
    foreach ($_stmt->fetchAll() as $r) { $_cfg[$r['setting_key']] = $r['setting_value']; }

    if (!empty($_cfg['home_content'])) {
        $_db = json_decode($_cfg['home_content'], true);
        if (is_array($_db)) {
            if (!empty($_db['intro_titulo']))    $_homeContent['intro_titulo']    = $_db['intro_titulo'];
            if (!empty($_db['intro_subtitulo'])) $_homeContent['intro_subtitulo'] = $_db['intro_subtitulo'];
            foreach (['cards_casa','cards_empresa','cards_seguranca'] as $_k) {
                if (!empty($_db[$_k]) && is_array($_db[$_k])) {
                    foreach ($_db[$_k] as $_i => $_c) {
                        if (isset($_homeContent[$_k][$_i]) && is_array($_c)) {
                            $_homeContent[$_k][$_i] = array_merge($_homeContent[$_k][$_i], array_filter($_c, 'strlen'));
                        }
                    }
                }
            }
        }
    }
    unset($_pdo, $_stmt, $_cfg, $_db, $_k, $_i, $_c);
} catch (Throwable $_e) { unset($_e); }
foreach ($_homeContent['cards_casa'] as &$_homeCard) {
    if (($_homeCard['link_href'] ?? '') === '/cameradesegurancav2') {
        $_homeCard['link_href'] = '/cameradeseguranca';
    }
}
unset($_homeCard);
?>
<!DOCTYPE html>
<html>
<head>
<title>AserNet - Início</title>

<?php include ROOT . '/includes/assets.php';?>

</head>

<body>

<?php include ROOT . '/includes/header/header.php';?>

<section class="home">
    <div class="home__hero"<?= !empty($_bn_inicio['imagem']) ? ' style="--hero-image:url(\'' . BASE_URL . '/images/banners/inicio/' . htmlspecialchars($_bn_inicio['imagem']) . '\')"' : '' ?>>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 col-md-7">
                    <div class="home__content">
                        <h1 class="home__title">
                            <?= htmlspecialchars($_bn_inicio['titulo']) ?>
                            <?php if (!empty($_bn_inicio['titulo_destaque'])): ?><strong><?= htmlspecialchars($_bn_inicio['titulo_destaque']) ?></strong><?php endif; ?>
                            <?php if (!empty($_bn_inicio['titulo_complemento'])): ?><?= htmlspecialchars($_bn_inicio['titulo_complemento']) ?><?php endif; ?>
                        </h1>

                        <p class="home__text"><?= htmlspecialchars($_bn_inicio['texto']) ?></p>

                        <?php if (!empty($_bn_inicio['bullets'])): ?>
                        <ul class="home__features">
                            <?php foreach ($_bn_inicio['bullets'] as $_b): ?>
                            <li class="home__feature"><i class="icon icon-check" aria-hidden="true"></i><?= htmlspecialchars($_b) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>

                        <div class="home__actions">
                            <a class="home__button home__button--primary" href="<?= BASE_URL ?>/contato">
                                <i class="icon icon-talk" aria-hidden="true"></i>
                                <span><?= htmlspecialchars($_bn_inicio['btn1_texto']) ?></span>
                            </a>
                            <a class="home__button home__button--outline" href="tel:08002225262">
                                <i class="icon icon-phone" aria-hidden="true"></i>
                                <span><?= htmlspecialchars($_bn_inicio['btn2_texto']) ?></span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 col-md-5" aria-hidden="true"></div>
            </div>
        </div>
    </div>

    <?php if ($promo): ?>
    <div class="home__cruise">
        <div class="container">
        <?php if (!$promo['timer'] && $promoImage): ?>
            <a href="<?= $promoUrl ?>"><img style="display:block;width:100%;height:auto;border-radius:18px" src="<?= $promoImage ?>" alt="<?= promoEscape($promo['title']) ?>"></a>
        <?php else: ?>
            <section class="home__cruise-banner" style="background:#041d43<?php if ($promoImage): ?> linear-gradient(90deg,#031839ed,#03285b55,#031839aa),url('<?= $promoImage ?>') center/cover<?php endif ?>">
                <div class="home__cruise-copy">
                    <h2><?= promoEscape($promo['title']) ?></h2>
                    <p><?= promoEscape($promo['summary']) ?></p>
                </div>

                <div class="home__cruise-info">
                    <?php if ($promo['timer']): ?>
                    <div class="home__cruise-countdown" aria-label="Contagem regressiva para o sorteio">
                        <span>Faltam</span>
                        <div><strong>00</strong><small>Dias</small></div>
                        <div><strong>00</strong><small>Horas</small></div>
                        <div><strong>00</strong><small>Minutos</small></div>
                        <div><strong>00</strong><small>Segundos</small></div>
                    </div>
                    <?php endif ?>
                    <div class="home__cruise-actions">
                        <a class="home__cruise-button home__cruise-button--primary" href="<?= $promoUrl ?>">Quero participar <i class="icon-arrowright"></i></a>
                        <?php if ($promoPdf && $promo['timer']): ?><a class="home__cruise-button" id="btnVerRegulamentoHome" href="#">Ver regulamento</a><?php endif ?>
                    </div>
                </div>
            </section>
        <?php endif ?>
        </div>
    </div>
    <?php endif ?>
    <div class="home__body">
        <div class="container">
            <div class="home__intro">
                <h2 class="home__intro-title"><?= htmlspecialchars($_homeContent['intro_titulo']) ?></h2>
                <p class="home__intro-text"><?= htmlspecialchars($_homeContent['intro_subtitulo']) ?></p>
            </div>

            <section class="home__section">
                <div class="home__section-heading">
                    <i class="icon icon-home" aria-hidden="true"></i>
                    <h2 class="home__section-title">Soluções para sua casa</h2>
                </div>

                <div class="home__cards home__cards--home">
                    <?php $_iconesCasa = ['icon-home','icon-wifi','icon-security','icon-mobile-phone']; ?>
                    <?php foreach ($_homeContent['cards_casa'] as $_i => $_c): ?>
                    <article class="home__card">
                        <div class="home__card-heading">
                            <i class="icon <?= $_iconesCasa[$_i] ?? 'icon-home' ?>" aria-hidden="true"></i>
                            <h3 class="home__card-title"><?= htmlspecialchars($_c['titulo']) ?></h3>
                        </div>
                        <p class="home__card-text"><?= htmlspecialchars($_c['descricao']) ?></p>
                        <img class="home__card-image" src="<?= BASE_URL ?>/images/home/<?= htmlspecialchars($_c['imagem']) ?>" alt="<?= htmlspecialchars($_c['titulo']) ?>">
                        <a class="home__card-link" href="<?= BASE_URL ?><?= htmlspecialchars($_c['link_href']) ?>"><?= htmlspecialchars($_c['link_texto']) ?></a>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="home__section">
                <div class="home__section-heading">
                    <i class="icon icon-cloud" aria-hidden="true"></i>
                    <h2 class="home__section-title">Soluções para empresas</h2>
                </div>

                <div class="home__cards home__cards--business">
                    <?php $_iconesEmpresa = ['icon-construcao','icon-wifi','icon-phone','icon-servidor']; ?>
                    <?php foreach ($_homeContent['cards_empresa'] as $_i => $_c): ?>
                    <article class="home__card">
                        <div class="home__card-heading">
                            <i class="icon <?= $_iconesEmpresa[$_i] ?? 'icon-wifi' ?>" aria-hidden="true"></i>
                            <h3 class="home__card-title"><?= htmlspecialchars($_c['titulo']) ?></h3>
                        </div>
                        <p class="home__card-text"><?= htmlspecialchars($_c['descricao']) ?></p>
                        <img class="home__card-image" src="<?= BASE_URL ?>/images/home/<?= htmlspecialchars($_c['imagem']) ?>" alt="<?= htmlspecialchars($_c['titulo']) ?>">
                        <a class="home__card-link" href="<?= BASE_URL ?><?= htmlspecialchars($_c['link_href']) ?>"><?= htmlspecialchars($_c['link_texto']) ?></a>
                    </article>
                    <?php endforeach; ?>
                </div>

                <a class="home__wide-link" href="<?= BASE_URL ?>/paraempresas">Conhecer soluções empresariais</a>
            </section>

            <section class="home__section home__section--security">
                <div class="home__security-content">
                    <div class="home__section-heading">
                        <i class="icon icon-security" aria-hidden="true"></i>
                        <div>
                            <h2 class="home__section-title">Segurança e monitoramento</h2>
                            <p class="home__section-subtitle">Mais controle para sua rotina.</p>
                        </div>
                    </div>

                    <div class="home__security-list">
                        <?php foreach ($_homeContent['cards_seguranca'] as $_c): ?>
                        <article class="home__security-card">
                            <div>
                                <h3 class="home__security-title"><?= htmlspecialchars($_c['titulo']) ?></h3>
                                <p class="home__security-text"><?= htmlspecialchars($_c['descricao']) ?></p>
                                <a class="home__card-link home__security-link" href="<?= BASE_URL ?><?= htmlspecialchars($_c['link_href']) ?>"><?= htmlspecialchars($_c['link_texto']) ?></a>
                            </div>
                            <img class="home__security-image" src="<?= BASE_URL ?>/images/home/<?= htmlspecialchars($_c['imagem']) ?>" alt="<?= htmlspecialchars($_c['titulo']) ?>">
                        </article>
                        <?php endforeach; ?>
                    </div>
                </div>

                <aside class="home__security-box">
                    <h3 class="home__security-box-title">Tecnologia que protege o que é importante.</h3>
                    <ul class="home__security-checks">
                        <li><i class="icon icon-check" aria-hidden="true"></i>Monitoramento em tempo real</li>
                        <li><i class="icon icon-check" aria-hidden="true"></i>Alertas e histórico de rotas</li>
                        <li><i class="icon icon-check" aria-hidden="true"></i>Mais segurança e tranquilidade</li>
                    </ul>
                    <a class="home__security-button" href="<?= BASE_URL ?>/solucoes">Ver soluções de rastreamento</a>
                </aside>
            </section>

            <section class="home__flow">
                <h2 class="home__flow-title">Soluções que funcionam juntas.</h2>
                <p class="home__flow-text">Internet, Wi-Fi, mobilidade, telefonia e segurança integrados para facilitar sua rotina.</p>

                <div class="home__flow-list">
                    <article class="home__flow-item">
                        <span class="home__flow-icon"><i class="icon icon-wifi" aria-hidden="true"></i></span>
                        <h3>Internet</h3>
                        <p>Conexão rápida e estável.</p>
                    </article>
                    <article class="home__flow-item">
                        <span class="home__flow-icon home__flow-icon--green"><i class="icon icon-casino-cctv" aria-hidden="true"></i></span>
                        <h3>Câmeras</h3>
                        <p>Proteção em tempo real para sua casa ou empresa.</p>
                    </article>
                    <article class="home__flow-item">
                        <span class="home__flow-icon home__flow-icon--purple"><i class="icon icon-phone" aria-hidden="true"></i></span>
                        <h3>Aser Mobile</h3>
                        <p>Conectividade dentro e fora de casa.</p>
                    </article>
                    <article class="home__flow-item">
                        <span class="home__flow-icon home__flow-icon--orange"><i class="icon icon-car" aria-hidden="true"></i></span>
                        <h3>Rastreamento</h3>
                        <p>Mais controle e segurança para seu veículo.</p>
                    </article>
                    <article class="home__flow-item">
                        <span class="home__flow-icon"><i class="icon icon-phone" aria-hidden="true"></i></span>
                        <h3>Telefonia</h3>
                        <p>Comunicação eficiente para sua família ou sua empresa.</p>
                    </article>
                </div>
            </section>

            <?php include ROOT . '/includes/trust-google/trust-google.php'; ?>

            <section class="home__cta">
                <div class="home__cta-copy">
                    <h2 class="home__cta-title">Pronto para encontrar a solução ideal?</h2>
                    <p class="home__cta-text">Fale com um especialista e descubra o melhor para sua casa ou empresa.</p>
                </div>

                <div class="home__cta-actions">
                    <a class="home__cta-button home__cta-button--whatsapp" href="https://wa.me/5508002225262" target="_blank" rel="noopener">
                        <i class="icon icon-whatsapp" aria-hidden="true"></i>
                        <span>Falar no WhatsApp <strong>0800 222 5262</strong></span>
                    </a>
                    <a class="home__cta-button" href="tel:08002225262">
                        <i class="icon icon-phone" aria-hidden="true"></i>
                        <span>Ligar agora <strong>0800 222 5262</strong></span>
                    </a>
                </div>
            </section>
        </div>
    </div>
</section>

<?php if ($promo && $promoPdf && $promo['timer']):
$homeRegTitulo = promoEscape($promo['reg']);
$homeRegPdfUrl = $promoPdf; ?>
<div class="cruise-modal" id="modalRegulamentoHome" role="dialog" aria-modal="true" aria-labelledby="modalRegHomeTitle">
    <div class="cruise-modal__box cruise-modal__box--wide">
        <button class="cruise-modal__close" id="btnFecharRegulamentoHome" type="button" aria-label="Fechar">&times;</button>
        <div class="cruise-modal__header">
            <i class="icon-calendar" aria-hidden="true"></i>
            <h2 id="modalRegHomeTitle"><?= $homeRegTitulo ?></h2>
        </div>
        <div class="cruise-modal__regulamento-body">
            <?php if ($homeRegPdfUrl): ?>
            <div class="cruise-modal__pdf-wrap">
                <iframe src="<?= $homeRegPdfUrl ?>" title="Regulamento PDF" class="cruise-modal__pdf-iframe"></iframe>
                <a href="<?= $homeRegPdfUrl ?>" target="_blank" rel="noopener" class="cruise-modal__pdf-link">
                    <i class="icon-calendar" aria-hidden="true"></i> Abrir PDF em nova aba
                </a>
            </div>
            <?php else: ?>
            <p>O regulamento ainda n&atilde;o foi cadastrado.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif ?>
<?php include ROOT . '/includes/footer/footer.php';?>
<?php include ROOT . '/includes/scripts.php';?>
<script>var SORTEIO_DATE = <?= json_encode($promo && $promo['timer'] ? $promo['until'].'-03:00' : null, JSON_HEX_TAG) ?>;</script>
<?php
$version = time();
echo '<script src="' . BASE_URL . '/pages/inicio/home.js?' . $version . '"></script>';
?>

</body>
</html>
