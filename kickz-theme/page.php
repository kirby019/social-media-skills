<?php get_header(); ?>

<div class="page-hero">
  <div class="container">
    <h1><?php the_title(); ?></h1>
    <?php
    if (function_exists('woocommerce_breadcrumb')) {
        woocommerce_breadcrumb();
    }
    ?>
  </div>
</div>

<main id="main" class="site-main">
  <div class="container" style="padding-top:48px;padding-bottom:64px;max-width:860px;">
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <div class="entry-content" style="line-height:1.8;font-size:16px;color:var(--gray-800);">
          <?php the_content(); ?>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>
