<?php get_header(); ?>
<section class="sec first">
  <div class="wrap">
    <p class="eyebrow">LA PROVA È IN CANTIERE</p>
    <h1>Casi studio: Chiusure A FiLO® in progetti reali</h1>
    <div class="intro-body">
      <p class="lead">Ogni caso parte da una situazione vera: un impianto da raggiungere, uno spazio da recuperare, una botola che non funzionava più. Raccontiamo il problema, la chiusura scelta e com'è andata, con le foto del cantiere.</p>
      <p class="muted">Case, uffici, strutture ricettive: progetti di architetti e imprese con cui abbiamo lavorato.</p>
    </div>
    <div class="filter-bar" role="group" aria-label="Filtra casi studio per categoria">
      <button class="filter-btn" type="button" data-filter="tutti" aria-pressed="true">Tutti</button>
      <button class="filter-btn" type="button" data-filter="impianti" aria-pressed="false">Impianti</button>
      <button class="filter-btn" type="button" data-filter="spazi-residui" aria-pressed="false">Spazi residui</button>
      <button class="filter-btn" type="button" data-filter="passaggi-tra-ambienti" aria-pressed="false">Passaggi tra ambienti</button>
      <button class="filter-btn" type="button" data-filter="metodo-e-cantiere" aria-pressed="false">Metodo e cantiere</button>
    </div>
  </div>
</section>

<section class="sec bone">
  <div class="wrap">
    <div class="cases-grid" id="cases-grid">
      <?php if (have_posts()) : while (have_posts()) : the_post();
        $cats = get_the_category();
        $slugs = array_map(function($c){ return $c->slug; }, $cats);
        $amb = get_post_meta(get_the_ID(), '_caf_ambiente', true);
        $prob = get_post_meta(get_the_ID(), '_caf_problema', true) ?: get_the_excerpt();
        $prog = get_post_meta(get_the_ID(), '_caf_progettista', true);
        $riv = get_post_meta(get_the_ID(), '_caf_rivista', true);
        $marche = get_post_meta(get_the_ID(), '_caf_marche', true);
      ?>
      <article class="case-card" data-cat="<?php echo esc_attr(implode(' ', $slugs)); ?>">
        <figure>
          <?php if (has_post_thumbnail()) : the_post_thumbnail('large'); else : ?>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/cr-6.jpg'); ?>" alt="" loading="lazy">
          <?php endif; ?>
          <?php if ($amb) : ?><span class="case-loc"><?php echo esc_html($amb); ?></span><?php endif; ?>
        </figure>
        <div class="case-card-body">
          <div class="post-tags">
            <?php foreach ($cats as $c) echo '<span class="cat-pill">' . esc_html($c->name) . '</span>'; ?>
          </div>
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p><?php echo esc_html($prob); ?></p>
          <?php if ($prog || $riv) : ?>
          <div class="case-spec-bar">
            <?php if ($prog) echo '<b>' . esc_html($prog) . '</b>'; ?>
            <?php if ($riv) echo '<span>' . esc_html($riv) . '</span>'; ?>
          </div>
          <?php endif; ?>
          <div class="post-foot">
            <span class="brand-tags"><?php echo esc_html($marche); ?></span>
            <a class="tlink" href="<?php the_permalink(); ?>">Apri il caso studio</a>
          </div>
        </div>
      </article>
      <?php endwhile; else : ?>
        <p class="muted">I casi studio sono in preparazione.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="sec-head" style="margin-bottom:24px">
      <h2>Il tuo cantiere ha una situazione simile?</h2>
      <p class="lead muted">Mandaci una foto o la pianta. La scelta della chiusura, il momento giusto per inserirla e il supporto in cantiere li gestiamo noi, insieme a te.</p>
    </div>
    <a class="btn" href="<?php echo esc_url(home_url('/contatti/')); ?>">Parla con un esperto del cantiere</a>
  </div>
</section>
<script>
(function(){
  var btns=document.querySelectorAll('.filter-btn'),cards=document.querySelectorAll('#cases-grid .case-card');
  btns.forEach(function(b){b.addEventListener('click',function(){var f=b.getAttribute('data-filter');btns.forEach(function(x){x.setAttribute('aria-pressed',x===b?'true':'false')});cards.forEach(function(c){var cs=(c.getAttribute('data-cat')||'').split(/\s+/);c.hidden=(f!=='tutti'&&cs.indexOf(f)<0);});});});
})();
</script>
<?php get_footer(); ?>
