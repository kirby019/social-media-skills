<?php get_header(); ?>

<main id="main" class="site-main">
  <div class="container" style="padding-top:48px;padding-bottom:48px;">

    <?php if (have_posts()) : ?>
      <div class="product-grid">
        <?php while (have_posts()) : the_post(); ?>
          <?php get_template_part('template-parts/content', get_post_type()); ?>
        <?php endwhile; ?>
      </div>
      <?php the_posts_navigation(); ?>
    <?php else : ?>
      <div style="text-align:center;padding:80px 0;">
        <h2 style="font-family:var(--font-heading);font-size:48px;margin-bottom:16px;">
          <?php esc_html_e('Nothing here yet', 'kickz'); ?>
        </h2>
        <p style="color:var(--gray-600);margin-bottom:32px;">
          <?php esc_html_e("Looks like we haven't found what you're looking for.", 'kickz'); ?>
        </p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
          <?php esc_html_e('Go Home', 'kickz'); ?>
          <span class="btn-icon">›</span>
        </a>
      </div>
    <?php endif; ?>

  </div>
</main>

<?php get_footer(); ?>
