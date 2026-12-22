</main>
<footer class="ft">
  <div class="wrap">
    <div class="ft-a">
      <div>
        <p class="ft-brand"><b>Chiusure A FiLO®</b><span>di COMPASSiN®</span></p>
        <p class="ft-own">Le Chiusure A FiLO® sono di COMPASSiN®: l'azienda che le progetta, le produce e le garantisce.</p>
        <p class="ft-pay">Le Chiusure A FiLO® che prima non esistevano.</p>
      </div>
      <a class="ft-ext" href="https://www.compassin.it" target="_blank" rel="noopener">Conosci COMPASSiN <span aria-hidden="true">↗</span></a>
    </div>
    <div class="ft-b">
      <nav aria-label="Esplora">
        <h3>Esplora</h3>
        <?php
        if (has_nav_menu('footer_explore')) {
            wp_nav_menu(['theme_location' => 'footer_explore', 'container' => false, 'fallback_cb' => false]);
        } else {
            echo '<ul>
              <li><a href="' . esc_url(home_url('/cosa-risolvi/')) . '">Cosa risolvi</a></li>
              <li><a href="' . esc_url(home_url('/a-filo-lab/')) . '">Metodo</a></li>
              <li><a href="https://ambientecontinuo.com" target="_blank" rel="noopener">AMBiENTECONTiNUO</a></li>
            </ul>';
        }
        ?>
      </nav>
      <div>
        <h3>Le marche</h3>
        <ul>
          <li><a href="https://permaline.it" target="_blank" rel="noopener">PERMALINE®</a></li>
          <li><a href="<?php echo esc_url(home_url('/kamafilo/')); ?>">KAMAFILO®</a></li>
          <li><a href="<?php echo esc_url(home_url('/cosa-risolvi/#gigabotola')); ?>">GIGAbotola®</a></li>
          <li><a href="<?php echo esc_url(home_url('/cosa-risolvi/#antecha')); ?>">ANTECHA®</a></li>
          <li><a href="<?php echo esc_url(home_url('/cosa-risolvi/#eca')); ?>">ECA®</a></li>
          <li><a href="<?php echo esc_url(home_url('/cosa-risolvi/#noa')); ?>">NOA</a></li>
        </ul>
      </div>
      <div>
        <h3>Supporto tecnico</h3>
        <ul class="ft-ct">
          <li><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M4.2 2.5h2.6l1.2 3.2-1.7 1.2a8.3 8.3 0 0 0 4.8 4.8l1.2-1.7 3.2 1.2v2.6a1.7 1.7 0 0 1-1.9 1.7A12.6 12.6 0 0 1 2.5 4.4a1.7 1.7 0 0 1 1.7-1.9z"/></svg><span><a href="tel:+393755718600">+39 375 571 8600</a> <small>Tel / WhatsApp</small></span></li>
          <li><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M2.5 4h13v10h-13z"/><path d="M2.5 4.5l6.5 5 6.5-5"/></svg><a href="mailto:supporto@compassin.it">supporto@compassin.it</a></li>
          <li><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M9 16s5-4.6 5-8.5a5 5 0 0 0-10 0C4 11.4 9 16 9 16z"/><circle cx="9" cy="7.5" r="1.8"/></svg><span>Via del Tecchione 13, 20098 San Giuliano Milanese (MI)</span></li>
          <li><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M4 2.5h7l3 3v10H4z"/><path d="M11 2.5v3h3"/><path d="M6.5 9h5M6.5 12h3.5"/></svg><span><a href="https://supportotecnico.compassin.it" target="_blank" rel="noopener">Guide di posa e schede tecniche ↗</a><small>Portale tecnico COMPASSiN®</small></span></li>
        </ul>
        <p class="ft-soc">
          <a href="https://www.instagram.com/chiusure_a_filo_compassin/" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 22 22" aria-hidden="true"><rect x="3" y="3" width="16" height="16" rx="4.5"/><circle cx="11" cy="11" r="3.7"/><path d="M15.6 6.4v.1"/></svg></a>
          <a href="https://www.youtube.com/@AFILOdiCOMPASSiN" target="_blank" rel="noopener" aria-label="YouTube"><svg viewBox="0 0 22 22" aria-hidden="true"><rect x="2" y="5" width="18" height="12" rx="3.5"/><path d="M9.3 8.3l4.4 2.7-4.4 2.7z"/></svg></a>
        </p>
      </div>
    </div>
    <div class="ft-c">
      <p class="ft-co"><span>COMPASS IN S.R.L.</span><span>Via del Tecchione 13, 20098 San Giuliano Milanese (MI)</span><span>C.F., P.IVA e n. iscrizione Registro Imprese di Milano Monza Brianza Lodi 09356150962</span><span>REA MI-2084882</span><span>Capitale sociale € 15.200,00 i.v.</span></p>
      <p class="ft-leg"><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy</a><a href="<?php echo esc_url(home_url('/cookie-policy/')); ?>">Cookie</a><a href="<?php echo esc_url(home_url('/condizioni-duso/')); ?>">Condizioni d'uso</a></p>
      <p class="ft-copy">© 2026 COMPASS IN S.R.L. – Tutti i diritti riservati</p>
    </div>
  </div>
</footer>
<script>
(function(){
  var mb=document.getElementById('menu-btn'),menu=document.getElementById('menu');
  if(mb&&menu){mb.addEventListener('click',function(){var o=menu.classList.toggle('open');mb.setAttribute('aria-expanded',o);});}
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
