(function () {
  'use strict';
  var ADS = 'AW-11087801189';
  var GA4 = 'G-XVJQM81YF4';
  var PAGINAS_SUPORTE = /^\/(?:asernet_iot\/)?(faq|contratoseregulamentos|politica-de-privacidade)\b/i;
  var ROTULOS = {
    whatsapp_click: 'YgwECP6ModIdEOXWiacp',
    generate_lead: 'Hll6COPWmNIdEOXWiacp',
    phone_click: 'B9qvCKzPmNIdEOXWiacp'
  };

  function registrar(evento) {
    if (typeof window.gtag !== 'function') return;
    window.gtag('event', 'conversion', { send_to: ADS + '/' + ROTULOS[evento] });
    window.gtag('event', evento, { send_to: GA4, pagina: location.pathname });
  }

  // Cliques no WhatsApp e no telefone
  document.addEventListener('click', function (e) {
    var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
    if (!link) return;
    var href = link.getAttribute('href') || '';
    var whats = /wa\.me|api\.whatsapp\.com|^whatsapp:/i.test(href), tel = /^tel:/i.test(href);
    if (!whats && !tel) return;
    // Paginas de atendimento: vai so para o GA4, sem contar como contato novo no Google Ads
    if (PAGINAS_SUPORTE.test(location.pathname)) {
      if (typeof window.gtag === 'function') window.gtag('event', 'contato_suporte', { send_to: GA4, canal: whats ? 'whatsapp' : 'telefone', pagina: location.pathname });
      return;
    }
    registrar(whats ? 'whatsapp_click' : 'phone_click');
  }, true);

  // Formulario de contato: conta so quando a mensagem de sucesso aparece
  function vigiarFormulario() {
    var sucesso = document.getElementById('contactSuccess');
    if (!sucesso || !window.MutationObserver) return;
    function visivel() { return sucesso.getClientRects().length > 0; }
    var antes = visivel();
    new MutationObserver(function () {
      var agora = visivel();
      if (agora && !antes) registrar('generate_lead');
      antes = agora;
    }).observe(sucesso, { attributes: true, attributeFilter: ['style', 'class', 'hidden'] });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', vigiarFormulario);
  else vigiarFormulario();
})();