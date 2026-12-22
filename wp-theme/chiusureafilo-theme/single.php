<?php get_header(); ?>
<?php while (have_posts()) : the_post(); $cats = get_the_category(); ?>
<article class="sec first">
  <div class="wrap">
    <div class="article-wrap">
      <nav class="breadcrumb" aria-label="Percorso">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true">/</span>
        <a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a>
        <?php if (!empty($cats)) : ?><span aria-hidden="true">/</span><span><?php echo esc_html($cats[0]->name); ?></span><?php endif; ?>
      </nav>
      <div class="post-tags" style="margin-bottom:14px">
        <?php foreach ($cats as $c) echo '<span class="cat-pill">' . esc_html($c->name) . '</span>'; ?>
      </div>
      <h1><?php the_title(); ?></h1>
      <?php if (has_excerpt()) : ?><p class="lead muted" style="margin-top:14px"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
      <?php if (has_post_thumbnail()) : ?>
        <figure style="margin-top:24px;border-radius:2px;overflow:hidden"><?php the_post_thumbnail('large'); ?></figure>
      <?php endif; ?>
      <div class="prose" style="margin-top:28px">
        <?php the_content(); ?>
      </div>
      <?php caf_render_author_box(); ?>
    </div>
  </div>
</article>
<?php endwhile; ?>
<?php get_footer(); ?>
