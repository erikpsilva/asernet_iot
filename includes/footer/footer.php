<footer class="footer">
    <div class="container">
        <section class="footer__solutions" aria-label="Solu&ccedil;&otilde;es">
            <div class="footer__solutions-head">
                <span>Solu&ccedil;&otilde;es AserNet</span>
                <p>Encontre rapidamente todos os produtos e servi&ccedil;os do nosso menu.</p>
            </div>

            <div class="footer__solutions-grid">
                <nav class="footer__solution-group" aria-label="Casa conectada" data-footer-accordion>
                    <h2>Casa conectada<span class="footer__arrow" aria-hidden="true"></span></h2>
                    <ul>
                        <li><a href="<?= BASE_URL ?>/residencial">Internet Residencial</a></li>
                        <li><a href="<?= BASE_URL ?>/combo">Combos</a></li>
                        <li><a href="<?= BASE_URL ?>/wifimesh">Wi-Fi Mesh</a></li>
                        <li><a href="<?= BASE_URL ?>/planomovel">Plano M&oacute;vel</a></li>
                        <li><a href="<?= BASE_URL ?>/skeelo">Skeelo</a></li>
<?php if ($promo): ?><li><a href="<?= $promoUrl ?>"><?= promoEscape($promo['name']) ?></a></li><?php endif ?>
                    </ul>
                </nav>

                <nav class="footer__solution-group" aria-label="Empresas" data-footer-accordion>
                    <h2>Empresas<span class="footer__arrow" aria-hidden="true"></span></h2>
                    <ul>
                        <li><a href="<?= BASE_URL ?>/paraempresas">Empresas (PME)</a></li>
                        <li><a href="<?= BASE_URL ?>/internetpme">Internet PME</a></li>
                        <li><a href="<?= BASE_URL ?>/wifiprofissional">Wi-Fi Profissional</a></li>
                        <li><a href="<?= BASE_URL ?>/telefoniaempresarial">Telefonia Empresarial</a></li>
                        <li><a href="<?= BASE_URL ?>/linkdedicado">Link Dedicado</a></li>
                        <li><a href="<?= BASE_URL ?>/controlecorporativo">Controle de Acesso Corporativo</a></li>
                    </ul>
                </nav>

                <nav class="footer__solution-group" aria-label="Condom&iacute;nios e comunidades" data-footer-accordion>
                    <h2>Condom&iacute;nios<span class="footer__arrow" aria-hidden="true"></span></h2>
                    <ul>
                        <li><a href="<?= BASE_URL ?>/condominiointeligente">Condom&iacute;nio Inteligente</a></li>
                        <li><a href="<?= BASE_URL ?>/controlecondominial">Controle de Acesso Condominial</a></li>
                        <li><a href="<?= BASE_URL ?>/bairroseguro">Bairro Seguro</a></li>
                    </ul>
                </nav>

                <nav class="footer__solution-group" aria-label="Seguran&ccedil;a e monitoramento" data-footer-accordion>
                    <h2>Seguran&ccedil;a<span class="footer__arrow" aria-hidden="true"></span></h2>
                    <ul>
                        <li><a href="<?= BASE_URL ?>/cameradeseguranca">C&acirc;meras de Seguran&ccedil;a</a></li>
                        <li><a href="<?= BASE_URL ?>/rastreamentoveicular">Rastreamento Veicular</a></li>
                    </ul>
                </nav>
            </div>
        </section>

        <div class="footer__main">
            <section class="footer__brand" aria-label="AserNet">
                <a href="<?= BASE_URL ?>" aria-label="AserNet">
                    <img src="<?= BASE_URL ?>/images/logo-transparent.png" alt="AserNet">
                </a>
                <p>Mais que internet. Solu&ccedil;&otilde;es completas em conectividade, seguran&ccedil;a, mobilidade e tecnologia para sua casa ou empresa.</p>
            </section>

            <nav class="footer__nav" aria-label="Institucional" data-footer-accordion>
                <h2>Institucional<span class="footer__arrow" aria-hidden="true"></span></h2>
                <ul>
                    <li><a href="<?= BASE_URL ?>/sobreasernet">Sobre a AserNet</a></li>
                    <li><a href="https://asernet.vagas.solides.com.br/" target="_blank" rel="noopener">Trabalhe Conosco</a></li>
                    <li><a href="<?= BASE_URL ?>/contratoseregulamentos">Contratos e Regulamentos</a></li>
                    <li><a href="<?= BASE_URL ?>/politica-de-privacidade">Pol&iacute;tica de Privacidade</a></li>
                </ul>
            </nav>

            <nav class="footer__nav" aria-label="Suporte" data-footer-accordion>
                <h2>Suporte<span class="footer__arrow" aria-hidden="true"></span></h2>
                <ul>
                    <li><a href="<?= BASE_URL ?>/faq">Perguntas Frequentes</a></li>
                    <li><a href="https://sistema.asernet.com.br/central_assinante_web/login" target="_blank" rel="noopener">Central do Cliente</a></li>
                    <li><a href="<?= BASE_URL ?>/contato">Abrir Atendimento</a></li>
                    <li><a href="<?= BASE_URL ?>/contato">Canais de Atendimento</a></li>
                </ul>
            </nav>

            <address class="footer__contact" data-footer-accordion>
                <h2>Atendimento<span class="footer__arrow" aria-hidden="true"></span></h2>
                <div class="footer__contact-links">
                    <a href="tel:08002225262"><i class="icon-phone" aria-hidden="true"></i>0800 222 5262</a>
                    <a href="https://wa.me/5508002225262" target="_blank" rel="noopener"><i class="icon-whatsapp" aria-hidden="true"></i>0800 222 5262</a>
                    <a href="mailto:atendimento@asernet.com.br"><i class="icon-talk" aria-hidden="true"></i>atendimento@asernet.com.br</a>
                    <a href="<?= BASE_URL ?>/nossaslojas"><i class="icon-pin" aria-hidden="true"></i>Nossas unidades</a>
                </div>
            </address>
        </div>
        <div class="footer__extras">
            <div class="footer__apps" aria-label="Aplicativos AserNet">
                <a href="https://play.google.com/store/apps/details?id=br.com.asernet" target="_blank" rel="noopener">
                    <img src="<?= BASE_URL ?>/images/footer/googleplay.png" alt="Dispon&iacute;vel no Google Play">
                </a>
                <a href="https://apps.apple.com/br/app/asernet/id6780853661" target="_blank" rel="noopener">
                    <img src="<?= BASE_URL ?>/images/footer/applestore.png" alt="Baixar na App Store">
                </a>
            </div>

            <a class="footer__ra-link" href="https://www.reclameaqui.com.br/" target="_blank" rel="noopener" aria-label="Reclame Aqui">
                <img class="footer__ra" src="<?= BASE_URL ?>/images/footer/seloRA.png" alt="Selo Reclame Aqui">
            </a>

            <div class="footer__social">
                <p>Fique por dentro do nosso conte&uacute;do</p>
                <a href="https://www.facebook.com/CurtaAsernet/" target="_blank" rel="noopener" aria-label="Facebook AserNet"><i class="icon-facebook" aria-hidden="true"></i></a>
                <a href="https://www.instagram.com/asernet.internet/" target="_blank" rel="noopener" aria-label="Instagram AserNet"><i class="icon-instagram" aria-hidden="true"></i></a>
                <a href="https://www.youtube.com/channel/UC20ArMDyEkkJkZysRCJ9mPA" target="_blank" rel="noopener" aria-label="YouTube AserNet"><i class="icon-youtube" aria-hidden="true"></i></a>
            </div>

            <a class="footer__collaborator" href="https://academia.asernet.com.br/" target="_blank" rel="noopener">&Aacute;rea do colaborador</a>
        </div>

        <div class="footer__legal">
            <p>&copy; 2026 AserNet. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>

<a class="footer-whatsapp" href="https://wa.me/5508002225262" target="_blank" rel="noopener" aria-label="Falar no WhatsApp">
    <i class="icon-whatsapp" aria-hidden="true"></i>
</a>
