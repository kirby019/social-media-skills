<!-- Trust Badges -->
<section class="trust-bar">
  <div class="container">
    <div class="trust-grid">
      <div class="trust-item">
        <span class="trust-icon">🚚</span>
        <div class="trust-text">
          <h4><?php echo esc_html(get_theme_mod('kickz_trust1_title', 'Free Shipping')); ?></h4>
          <p><?php echo esc_html(get_theme_mod('kickz_trust1_desc', 'On orders over $75')); ?></p>
        </div>
      </div>
      <div class="trust-item">
        <span class="trust-icon">📦</span>
        <div class="trust-text">
          <h4><?php echo esc_html(get_theme_mod('kickz_trust2_title', 'Easy Returns')); ?></h4>
          <p><?php echo esc_html(get_theme_mod('kickz_trust2_desc', '30-day return policy')); ?></p>
        </div>
      </div>
      <div class="trust-item">
        <span class="trust-icon">🔒</span>
        <div class="trust-text">
          <h4><?php echo esc_html(get_theme_mod('kickz_trust3_title', 'Secure Checkout')); ?></h4>
          <p><?php echo esc_html(get_theme_mod('kickz_trust3_desc', '100% secure payments')); ?></p>
        </div>
      </div>
      <div class="trust-item">
        <span class="trust-icon">🎧</span>
        <div class="trust-text">
          <h4><?php echo esc_html(get_theme_mod('kickz_trust4_title', 'Support')); ?></h4>
          <p><?php echo esc_html(get_theme_mod('kickz_trust4_desc', "We're here to help")); ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Newsletter -->
<section class="newsletter-section">
  <div class="container">
    <?php
    $nl_title = get_theme_mod('kickz_newsletter_title', "Join The\nKICKZ Club");
    $nl_desc  = get_theme_mod('kickz_newsletter_desc',  'Get exclusive drops, early access to sales, and members-only perks.');
    ?>
    <h2 class="newsletter-title"><?php echo nl2br(esc_html($nl_title)); ?></h2>
    <p class="newsletter-desc"><?php echo esc_html($nl_desc); ?></p>
    <form class="newsletter-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="kickz_newsletter">
      <?php wp_nonce_field('kickz_newsletter', 'kickz_nl_nonce'); ?>
      <input type="email" name="email" placeholder="<?php esc_attr_e('Your email address', 'kickz'); ?>" required>
      <button type="submit"><?php esc_html_e('Subscribe', 'kickz'); ?></button>
    </form>
  </div>
</section>

<!-- Site Footer -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">

      <!-- Brand column -->
      <div class="footer-brand">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" style="color:#fff;">
          KICKZ<span class="bolt" style="color:var(--lime);">⚡</span>
        </a>
        <p class="footer-desc">
          <?php esc_html_e("Your go-to destination for the freshest kicks. Top brands, unbeatable style, fast shipping.", 'kickz'); ?>
        </p>
        <div class="footer-social">
          <a href="#" class="social-link" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" class="social-link" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
          <a href="#" class="social-link" aria-label="Twitter/X"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="#" class="social-link" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          <a href="#" class="social-link" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        </div>
      </div>

      <!-- Shop links -->
      <div class="footer-col">
        <h5><?php esc_html_e('Shop', 'kickz'); ?></h5>
        <ul>
          <?php
          $shop_url  = get_permalink(wc_get_page_id('shop'));
          $shop_cats = [
              'Men'         => '?cat=men',
              'Women'       => '?cat=women',
              'Kids'        => '?cat=kids',
              'New Arrivals'=> '?orderby=date',
              'Sale'        => '?cat=sale',
              'All Brands'  => '?cat=brands',
          ];
          foreach ($shop_cats as $label => $query) :
          ?>
            <li><a href="<?php echo esc_url($shop_url . $query); ?>"><?php echo esc_html($label); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Help links -->
      <div class="footer-col">
        <h5><?php esc_html_e('Help', 'kickz'); ?></h5>
        <ul>
          <?php
          $help_pages = [
              'FAQ'             => '/faq',
              'Shipping'        => '/shipping',
              'Returns'         => '/returns',
              'Size Guide'      => '/size-guide',
              'Track Your Order' => '/track-order',
              'Contact Us'      => '/contact',
          ];
          foreach ($help_pages as $label => $slug) :
          ?>
            <li><a href="<?php echo esc_url(home_url($slug)); ?>"><?php echo esc_html($label); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- About links -->
      <div class="footer-col">
        <h5><?php esc_html_e('About', 'kickz'); ?></h5>
        <ul>
          <?php
          $about_pages = [
              'Our Story'      => '/about',
              'Careers'        => '/careers',
              'Press'          => '/press',
              'Sustainability' => '/sustainability',
              'Privacy Policy' => '/privacy-policy',
              'Terms of Use'   => '/terms-of-use',
          ];
          foreach ($about_pages as $label => $slug) :
          ?>
            <li><a href="<?php echo esc_url(home_url($slug)); ?>"><?php echo esc_html($label); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

    </div><!-- /.footer-grid -->

    <div class="footer-bottom">
      <p>&copy; <?php echo esc_html(gmdate('Y')); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'kickz'); ?></p>
      <div class="footer-payments">
        <span class="payment-badge">VISA</span>
        <span class="payment-badge">MC</span>
        <span class="payment-badge">AMEX</span>
        <span class="payment-badge">PayPal</span>
        <span class="payment-badge">Apple Pay</span>
        <span class="payment-badge">Google Pay</span>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
