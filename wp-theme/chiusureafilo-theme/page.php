<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
<section class="sec first">
  <div class="wrap">
    <div class="article-wrap">
      <p class="eyebrow">Chiusure A FiLO®</p>
      <h1><?php the_title(); ?></h1>
      <div class="prose" style="margin-top:28px">
        <?php the_content(); ?>
      </div>
    </div>
  </div>
</section>
<?php endwhile; ?>
<?php get_footer(); ?>
