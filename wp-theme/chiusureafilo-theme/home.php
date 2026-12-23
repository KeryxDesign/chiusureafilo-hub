<?php get_header(); ?>
<section class="sec first blog-hero">
  <div class="wrap">
    <p class="eyebrow">CULTURA A FiLO</p>
    <h1>Il filo muro, spiegato da chi lo posa</h1>
    <div class="intro-body">
      <p class="lead">Per 25 anni abbiamo posato chiusure a filo nei cantieri a secco. Qui mettiamo per iscritto quello che abbiamo imparato: come si progettano, quando si decidono, come si posano e perché, a volte, non funzionano.</p>
      <p class="muted">Ogni articolo parte da una domanda vera, arrivata da un cantiere o da uno studio. Per chi progetta e per chi costruisce.</p>
    </div>
  </div>
</section>

<section class="sec blog-list-sec" id="articoli">
  <div class="wrap">
    <div class="sec-head" style="margin-bottom:16px">
      <span class="sec-num">01</span>
      <h2>Tutti gli articoli</h2>
    </div>
    <div class="filter-bar" role="group" aria-label="Filtra articoli per categoria">
      <button class="filter-btn" type="button" data-filter="tutti" aria-pressed="true">Tutti</button>
      <button class="filter-btn" type="button" data-filter="impianti" aria-pressed="false">Impianti</button>
      <button class="filter-btn" type="button" data-filter="spazi-residui" aria-pressed="false">Spazi residui</button>
      <button class="filter-btn" type="button" data-filter="passaggi-tra-ambienti" aria-pressed="false">Passaggi tra ambienti</button>
      <button class="filter-btn" type="button" data-filter="metodo-e-cantiere" aria-pressed="false">Metodo e cantiere</button>
      <button class="filter-btn" type="button" data-filter="intervista" aria-pressed="false">Interviste</button>
    </div>

    <div class="blog-list" id="blog-grid">
      <?php if (have_posts()) : while (have_posts()) : the_post();
        $cats = get_the_category();
        $tags = get_the_tags();
        $slugs = [];
        foreach ($cats as $c) $slugs[] = $c->slug;
        if ($tags) { foreach ($tags as $t) $slugs[] = $t->slug; }
      ?>
      <article class="blog-row" data-cat="<?php echo esc_attr(implode(' ', $slugs)); ?>">
        <div class="blog-row-body">
          <div class="post-tags">
            <?php foreach ($cats as $c) echo '<span class="cat-pill">' . esc_html($c->name) . '</span>'; ?>
            <?php if ($tags) { foreach ($tags as $t) echo '<span class="format-pill">' . esc_html($t->name) . '</span>'; } ?>
          </div>
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p><?php echo esc_html(get_the_excerpt()); ?></p>
          <div class="blog-row-meta">
            <span>Di <b>Ecaterina Cazan</b></span>
            <a class="tlink" href="<?php the_permalink(); ?>">Leggi l'articolo</a>
          </div>
        </div>
        <a class="blog-row-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
          <?php if (has_post_thumbnail()) : the_post_thumbnail('medium_large'); else : ?>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/blog-thumb-1.jpg'); ?>" alt="" loading="lazy">
          <?php endif; ?>
        </a>
      </article>
      <?php endwhile; else : ?>
        <p class="muted" style="padding:28px 0">Gli articoli del blog sono in arrivo.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="sec bone">
  <div class="wrap">
    <div class="sec-head" style="margin-bottom:24px">
      <h2>Hai un progetto o un cantiere aperto?</h2>
      <p class="lead muted">Raccontaci la situazione: un tecnico ti risponde negli orari del supporto.</p>
    </div>
    <a class="btn" href="<?php echo esc_url(home_url('/contatti/')); ?>">Parla con un esperto del cantiere</a>
  </div>
</section>
<script>
(function(){
  var btns=document.querySelectorAll('.filter-btn'),cards=document.querySelectorAll('#blog-grid .blog-row');
  btns.forEach(function(b){b.addEventListener('click',function(){var f=b.getAttribute('data-filter');btns.forEach(function(x){x.setAttribute('aria-pressed',x===b?'true':'false')});cards.forEach(function(c){var cs=(c.getAttribute('data-cat')||'').split(/\s+/);c.hidden=(f!=='tutti'&&cs.indexOf(f)<0);});});});
})();
</script>
<?php get_footer(); ?>
