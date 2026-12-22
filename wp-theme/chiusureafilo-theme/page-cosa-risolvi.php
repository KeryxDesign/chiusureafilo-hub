<?php
add_action('wp_head', function() { echo '<style>.sol-grid:not(.wide-wrap) .sol-card figure{aspect-ratio:4/3}.sol-card figure img.fp-cr1{object-position:50% 15%}.sol-card figure img.fp-cr2{object-position:50% 0%}.sol-card figure img.fp-cr3{object-position:25% 32%}.sol-card figure img.fp-cr4{object-position:50% 82%}.sol-card figure img.fp-cr5{object-position:50% 50%}.sol-card figure img.fp-cr6{object-position:50% 50%}</style>'; }, 20);
get_header();
?>

<section class="sec first">
  <div class="wrap">
    <div data-logo-slot="grammatica">
      <p class="eyebrow">Grammatica del filo muro</p>
      <h1>Cosa risolvi</h1>
    </div>
    <div class="intro-body">
      <p class="lead"><b>In uno stesso progetto, le situazioni da chiudere a filo sono quasi sempre più di una.</b></p>
      <p>Botole d'ispezione, ante per impianti, sportelli, chiusure per spazi residui, porte filo muro: un impianto da ispezionare, uno spazio residuo da recuperare, un passaggio tra due ambienti. Conviene conoscerle tutte prima che sia il cantiere a decidere al posto tuo.</p>
      <p>Questa classificazione è la <b>Grammatica del filo muro</b>, parte del Metodo A FiLO. Nasce da 25 anni di posa e da <b>più di 1.500 professionisti supportati</b> negli ultimi tre anni, e con un solo interlocutore le risolvi tutte.</p>
      <p class="highlight-line">Parliamo la stessa lingua.</p>
    </div>
  </div>
</section>

<!-- 01 IMPIANTI -->
<section class="sec bone" id="impianti">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-num">01</span>
      <h2>Impianti</h2>
      <p class="lead"><mark><b>Non è tutto botola.</b></mark> Non esiste «l’impianto»: esistono macchine e apparati diversi, ognuno con le sue esigenze di accesso e manutenzione. Per questo gli impianti si dividono in quattro situazioni.</p>
    </div>
    <div class="sol-grid">
      <article class="sol-card" id="permaline">
        <figure><img class="fp-cr1" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/cr-1.jpg" alt="Accesso tecnico di precisione filo muro PERMALINE per piccoli impianti di regolazione, a soffitto e a parete." loading="lazy"></figure>
        <div class="sol-body">
          <h3>Piccoli impianti di regolazione</h3>
          <p class="sol-meta">Accesso tecnico di precisione · PERMALINE®</p>
          <p class="sol-claim">La linea che protegge il progetto.</p>
          <p class="sol-desc">Valvole, filtri, sensori, trasformatori, domotica: piccoli, ma da raggiungere nel tempo. Un accesso tecnico di precisione che resta una linea sottile e costante, apertura dopo apertura.</p>
          <div class="sol-foot">
            <div class="sol-actions">
              <a class="btn sm ghost" href="https://permaline.it" target="_blank" rel="noopener">Scopri di più</a>
              <a class="btn sm dark-fill" href="<?php echo esc_url(home_url('/contatti/?situazione=Piccoli%20impianti%20di%20regolazione')); ?>">Chiedi al supporto</a>
            </div>
            <div class="sol-brand" data-brand-slot="permaline">
              <img class="sol-brand-logo no-zoom" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/logo-permaline.svg" alt="PERMALINE®">
            </div>
          </div>
        </div>
      </article>

      <article class="sol-card" id="gigabotola">
        <figure><img class="fp-cr2" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/cr-2.jpg" alt="Botola per grandi macchinari a soffitto GIGAbotola per VMC e canalizzati." loading="lazy"></figure>
        <div class="sol-body">
          <h3>Grandi impianti a soffitto</h3>
          <p class="sol-meta">Botola per grandi macchinari · GIGAbotola®</p>
          <p class="sol-claim">La botola non in cartongesso che si estrae con un solo gesto.</p>
          <p class="sol-desc">VMC e aria condizionata canalizzata: grandi macchine nel controsoffitto, da raggiungere per filtri e manutenzione e, prima o poi, da sostituire.</p>
          <div class="sol-foot">
            <div class="sol-actions">
              <a class="btn sm dark-fill" href="<?php echo esc_url(home_url('/contatti/?situazione=Grandi%20impianti%20a%20soffitto')); ?>">Chiedi al supporto</a>
            </div>
            <div class="sol-brand" data-brand-slot="gigabotola">
              <span class="sol-brand-word">GIGAbotola®</span>
            </div>
          </div>
        </div>
      </article>

      <article class="sol-card" id="antecha">
        <figure><img class="fp-cr3" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/cr-3.jpg" alt="Anta tecnica filo muro ANTECHA per grandi impianti a parete, boiler e cavedi." loading="lazy"></figure>
        <div class="sol-body">
          <h3>Grandi impianti a parete</h3>
          <p class="sol-meta">Anta per macchinari · ANTECHA®</p>
          <p class="sol-desc">Gruppi impiantistici, boiler, cavedi: <b>una sala macchine a parete</b>, che si apre come un'anta e si richiude a filo.</p>
          <div class="sol-foot">
            <div class="sol-actions">
              <a class="btn sm dark-fill" href="<?php echo esc_url(home_url('/contatti/?situazione=Grandi%20impianti%20a%20parete')); ?>">Chiedi al supporto</a>
            </div>
            <div class="sol-brand" data-brand-slot="antecha">
              <span class="sol-brand-word">ANTECHA®</span>
            </div>
          </div>
        </div>
      </article>

      <article class="sol-card" id="kamafilo">
        <figure><img class="fp-cr4" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/cr-4.jpg" alt="Sistema filo muro KAMAFILO per scatole di derivazione, quadri elettrici e collettori." loading="lazy"></figure>
        <div class="sol-body">
          <h3>Apparati tecnici con contenitore proprio</h3>
          <p class="sol-meta">Per scatole di derivazione, quadri elettrici e collettori del riscaldamento · KAMAFILO®</p>
          <p class="sol-claim">Il primo filo muro che nasce. Non si applica.</p>
          <p class="sol-desc">Tre soluzioni, una per apparato: KAMANODO® per le scatole di derivazione, KAMAFULCRO® per i quadri elettrici, KAMAFLUSSO® per i collettori del riscaldamento. Contenitore, telaio e anta nascono insieme ed entrano nella parete mentre si costruisce.</p>
          <div class="sol-foot">
            <div class="sol-actions">
              <a class="btn sm dark-fill" href="<?php echo esc_url(home_url('/contatti/?situazione=Apparati%20tecnici')); ?>">Chiedi al supporto</a>
            </div>
            <div class="sol-brand" data-brand-slot="kamafilo">
              <img class="sol-brand-logo kamafilo no-zoom" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/logo-kamafilo.svg" alt="KAMAFILO®">
            </div>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- 02 SPAZI RESIDUI -->
<section class="sec" id="spazi-residui">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-num">02</span>
      <h2>Spazi residui</h2>
      <p class="lead">Nicchie, sottoscala, ripostigli in quota: spazi che ogni progetto genera e nessuno disegna. Decisi mentre si costruisce, da scarto diventano spazio utile.</p>
    </div>
    <div class="sol-grid wide-wrap">
      <article class="sol-card wide" id="noa">
        <figure><img class="fp-cr5" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/cr-5.jpg" alt="Anta filo muro NOA a tutta altezza per sottoscala, nicchie e spazi residui in quota." loading="lazy"></figure>
        <div class="sol-body">
          <h3>Sottoscala, nicchie e spazi in quota</h3>
          <p class="sol-meta">Anta per spazi residui · NOA</p>
          <p class="sol-desc">Un’anta filo muro che entra mentre la parete si costruisce, con il telaio sullo spessore reale della parete a secco. Così lo spazio residuo diventa parte del progetto, e non un ripiego trovato alla fine.</p>
          <div class="sol-foot">
            <div class="sol-actions">
              <a class="btn sm dark-fill" href="<?php echo esc_url(home_url('/contatti/?situazione=Spazi%20residui')); ?>">Chiedi al supporto</a>
            </div>
            <div class="sol-brand" data-brand-slot="noa">
              <span class="sol-brand-word">NOA</span>
            </div>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- 03 PASSAGGI TRA AMBIENTI -->
<section class="sec mint" id="passaggi-tra-ambienti">
  <div class="wrap">
    <div class="sec-head">
      <span class="sec-num">03</span>
      <h2>Passaggi tra ambienti</h2>
      <p class="lead">Porte filo muro su misura per pareti in cartongesso, anche a tutta altezza. Il passaggio resta, la cornice sparisce.</p>
    </div>
    <div class="sol-grid wide-wrap">
      <article class="sol-card wide" id="eca">
        <figure><img class="fp-cr6" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/cr-6.jpg" alt="Porta battente filo muro ECA a tutta altezza su misura per pareti in cartongesso." loading="lazy"></figure>
        <div class="sol-body">
          <h3>Porte tra un ambiente e l’altro</h3>
          <p class="sol-meta">Porta filo muro · ECA®</p>
          <p class="sol-desc">La porta battente filo muro che entra con la costruzione: <b>il telaio arriva quando monti la struttura</b>, il pannello alla fine.</p>
          <div class="sol-foot">
            <div class="sol-actions">
              <a class="btn sm dark-fill" href="<?php echo esc_url(home_url('/contatti/?situazione=Passaggi%20tra%20ambienti')); ?>">Chiedi al supporto</a>
            </div>
            <div class="sol-brand" data-brand-slot="eca">
              <span class="sol-brand-word">ECA®</span>
            </div>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- CHIUSURA SU FONDO CHIARO -->
<section class="sec">
  <div class="wrap">
    <div class="sec-head" style="margin-bottom:24px">
      <h2>Non trovi la tua situazione?</h2>
      <p class="lead muted">Ogni cantiere ha i suoi punti difficili. Raccontaci il tuo: ti indichiamo la chiusura giusta e il momento giusto per inserirla.</p>
    </div>
    <a class="btn" href="<?php echo esc_url(home_url('/contatti/')); ?>">Parla con un esperto del cantiere</a>
  </div>
</section>


<?php get_footer(); ?>
