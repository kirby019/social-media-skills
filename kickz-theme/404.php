<?php get_header(); ?>

<main id="main" class="site-main">
  <div class="container" style="text-align:center;padding:120px 24px;">
    <div style="font-size:120px;line-height:1;margin-bottom:24px;">👟</div>
    <h1 style="font-family:var(--font-heading);font-size:clamp(60px,10vw,120px);line-height:1;margin-bottom:16px;">404</h1>
    <h2 style="font-size:24px;font-weight:700;margin-bottom:12px;">
      <?php esc_html_e("These Kicks Don't Exist", 'kickz'); ?>
    </h2>
    <p style="color:var(--gray-600);font-size:16px;margin-bottom:40px;max-width:400px;margin-left:auto;margin-right:auto;">
      <?php esc_html_e("The page you're looking for has been moved, deleted, or never existed. Let's find you something fresh.", 'kickz'); ?>
    </p>
    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
        <?php esc_html_e('Go Home', 'kickz'); ?>
        <span class="btn-icon">›</span>
      </a>
      <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="btn btn-primary" style="background:var(--purple);">
        <?php esc_html_e('Shop All', 'kickz'); ?>
        <span class="btn-icon" style="background:rgba(255,255,255,0.3);">›</span>
      </a>
    </div>
  </div>
</main>

<?php get_footer(); ?>
