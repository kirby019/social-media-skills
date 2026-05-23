<?php
defined('ABSPATH') || exit;
get_header('shop');
?>

<main id="main" class="site-main woo-main">
  <div class="container" style="padding-top:32px;padding-bottom:64px;">
    <?php woocommerce_breadcrumb(); ?>
    <?php while (have_posts()) : the_post(); ?>
      <?php wc_get_template_part('content', 'single-product'); ?>
    <?php endwhile; ?>
  </div>
</main>

<?php get_footer('shop'); ?>
