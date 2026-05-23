<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Search Overlay -->
<div class="search-overlay" id="search-overlay" role="dialog" aria-modal="true" aria-label="Search">
  <span class="search-close" id="search-close" aria-label="Close search">&times;</span>
  <div class="search-box">
    <i class="fa-solid fa-magnifying-glass" style="color:#aaa;font-size:20px;"></i>
    <?php get_search_form(); ?>
  </div>
</div>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="mobile-overlay"></div>

<!-- Mobile Menu -->
<nav class="mobile-menu" id="mobile-menu" aria-label="Mobile navigation">
  <button class="mobile-menu-close" id="mobile-menu-close" aria-label="Close menu">&times;</button>
  <div class="mobile-nav">
    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>"><?php esc_html_e('Men', 'kickz'); ?></a>
    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>?cat=women"><?php esc_html_e('Women', 'kickz'); ?></a>
    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>?cat=kids"><?php esc_html_e('Kids', 'kickz'); ?></a>
    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>?cat=brands"><?php esc_html_e('Brands', 'kickz'); ?></a>
    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>?orderby=date"><?php esc_html_e('New Arrivals', 'kickz'); ?></a>
    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>?cat=sale" class="sale"><?php esc_html_e('Sale', 'kickz'); ?></a>
  </div>
</nav>

<!-- Announcement Bar -->
<?php if (get_theme_mod('kickz_topbar_show', true)) : ?>
<div class="announcement-bar">
  <?php echo esc_html(get_theme_mod('kickz_topbar_text', '⚡ FREE SHIPPING ON ORDERS OVER $75')); ?>
</div>
<?php endif; ?>

<!-- Site Header -->
<header class="site-header" id="site-header">
  <div class="container">
    <div class="header-inner">

      <!-- Logo -->
      <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" rel="home">
        <?php if (has_custom_logo()) : ?>
          <?php the_custom_logo(); ?>
        <?php else : ?>
          KICKZ<span class="bolt">⚡</span>
        <?php endif; ?>
      </a>

      <!-- Primary Nav -->
      <nav class="main-nav" aria-label="Primary navigation">
        <?php
        $shop_url = get_permalink(wc_get_page_id('shop'));
        $nav_items = [
            ['Men',          $shop_url . '?cat=men',         false],
            ['Women',        $shop_url . '?cat=women',       false],
            ['Kids',         $shop_url . '?cat=kids',        false],
            ['Brands',       $shop_url . '?cat=brands',      false],
            ['New Arrivals', $shop_url . '?orderby=date',    false],
            ['Sale',         $shop_url . '?cat=sale',        true],
        ];
        foreach ($nav_items as [$label, $url, $is_sale]) :
            $class = $is_sale ? ' class="sale"' : '';
        ?>
          <a href="<?php echo esc_url($url); ?>"<?php echo $class; ?>>
            <?php echo esc_html($label); ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <!-- Header Actions -->
      <div class="header-actions">
        <button class="header-icon-btn" id="search-toggle" aria-label="Search">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <?php if (is_user_logged_in()) : ?>
          <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" class="header-icon-btn" aria-label="My Account">
            <i class="fa-solid fa-circle-user"></i>
          </a>
        <?php else : ?>
          <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" class="header-icon-btn" aria-label="Sign in">
            <i class="fa-regular fa-circle-user"></i>
          </a>
        <?php endif; ?>
        <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="header-icon-btn" aria-label="Shopping cart">
          <i class="fa-solid fa-bag-shopping"></i>
          <span class="cart-count"><?php echo esc_html(WC()->cart->get_cart_contents_count()); ?></span>
        </a>
        <button class="header-icon-btn hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>

    </div>
  </div>
</header>
