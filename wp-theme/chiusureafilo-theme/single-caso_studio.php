<?php get_header(); ?>
<?php while (have_posts()) : the_post();
  $cats = get_the_category();
  $amb = get_post_meta(get_the_ID(), '_caf_ambiente', true);
  $prob = get_post_meta(get_the_ID(), '_caf_problema', true);
  $prog = get_post_meta(get_the_ID(), '_caf_progettista', true);
  $riv = get_post_meta(get_the_ID(), '_caf_rivista', true);
  $marche = get_post_meta(get_the_ID(), '_caf_marche', true);
?>
<article class="sec first">
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Percorso">
      <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">/</span>
      <a href="<?php echo esc_url(home_url('/casi-studio/')); ?>">Casi studio</a>
    </nav>
    <div class="post-tags" style="margin-bottom:14px">
      <?php foreach ($cats as $c) echo '<span class="cat-pill">' . esc_html($c->name) . '</span>'; ?>
    </div>
    <h1><?php the_title(); ?></h1>
    <?php if ($prob) : ?><p class="lead muted" style="margin-top:14px;max-width:50rem"><?php echo esc_html($prob); ?></p><?php endif; ?>

    <div class="case-hero-split">
      <figure>
        <?php if (has_post_thumbnail()) : the_post_thumbnail('large'); else : ?>
          <img src="<?php echo esc_url(get_template_directory_uri() . '/img/cr-6.jpg'); ?>" alt="" fetchpriority="high">
        <?php endif; ?>
      </figure>
      <dl class="case-sheet" aria-label="Scheda del caso studio">
        <?php if ($amb) : ?><div class="case-field"><dt>Ambiente e città</dt><dd><?php echo esc_html($amb); ?></dd></div><?php endif; ?>
        <?php if ($marche) : ?><div class="case-field"><dt>Chiusure e marche</dt><dd><?php echo esc_html($marche); ?></dd></div><?php endif; ?>
        <?php if ($prog) : ?><div class="case-field"><dt>Progetto</dt><dd><?php echo esc_html($prog); ?></dd></div><?php endif; ?>
        <?php if ($riv) : ?><div class="case-field"><dt>Pubblicazione</dt><dd><?php echo esc_html($riv); ?></dd></div><?php endif; ?>
        <div class="case-field"><dt>Autrice e data</dt><dd>Ecaterina Cazan · <?php echo esc_html(get_the_date()); ?></dd></div>
      </dl>
    </div>

    <div class="article-wrap" style="margin-top:44px">
      <div class="prose">
        <?php the_content(); ?>
      </div>
      <?php caf_render_author_box(); ?>
    </div>
  </div>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
