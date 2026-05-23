<?php
defined('ABSPATH') || exit;
get_header('shop');

$shop_title = is_product_category() ? single_cat_title('', false) : (is_search() ? sprintf(__('Search: "%s"', 'kickz'), get_search_query()) : __('Shop', 'kickz'));
?>

<div class="page-hero">
  <div class="container">
    <h1><?php echo esc_html($shop_title); ?></h1>
    <?php woocommerce_breadcrumb(); ?>
  </div>
</div>

<main id="main" class="site-main woo-main">
  <div class="container" style="padding-top:40px;padding-bottom:64px;">

    <div class="woo-layout">

      <!-- Sidebar / Filters -->
      <aside class="woo-sidebar">
        <?php if (is_active_sidebar('shop-sidebar')) : ?>
          <?php dynamic_sidebar('shop-sidebar'); ?>
        <?php else : ?>
          <!-- Default WooCommerce widgets fallback -->
          <?php the_widget('WC_Widget_Product_Categories', ['title' => 'Categories']); ?>
          <?php the_widget('WC_Widget_Price_Filter',       ['title' => 'Filter by Price']); ?>
        <?php endif; ?>
      </aside>

      <!-- Products -->
      <div class="woo-content">
        <?php if (woocommerce_product_loop()) : ?>

          <!-- Toolbar -->
          <div class="woo-toolbar">
            <?php woocommerce_result_count(); ?>
            <?php woocommerce_catalog_ordering(); ?>
          </div>

          <?php woocommerce_product_loop_start(); ?>
            <?php while (have_posts()) : the_post(); ?>
              <?php wc_get_template_part('content', 'product'); ?>
            <?php endwhile; ?>
          <?php woocommerce_product_loop_end(); ?>

          <?php woocommerce_pagination(); ?>

        <?php else : ?>
          <?php do_action('woocommerce_no_products_found'); ?>
        <?php endif; ?>
      </div>

    </div>
  </div>
</main>

<?php get_footer('shop'); ?>
