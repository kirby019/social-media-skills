<?php
$promos = [
    [
        'class' => 'promo-banner-1',
        'title' => get_theme_mod('kickz_promo1_title', "STUDENTS GET\n10% OFF"),
        'desc'  => get_theme_mod('kickz_promo1_desc',  ''),
        'btn'   => get_theme_mod('kickz_promo1_btn',   'Get Your Code'),
        'url'   => get_theme_mod('kickz_promo1_url',   '#'),
        'deco'  => '🙂',
        'icon'  => '🎓',
    ],
    [
        'class' => 'promo-banner-2',
        'title' => get_theme_mod('kickz_promo2_title', 'JOIN THE CLUB'),
        'desc'  => get_theme_mod('kickz_promo2_desc',  'Exclusive drops, early access & members-only perks'),
        'btn'   => get_theme_mod('kickz_promo2_btn',   'Join Now'),
        'url'   => get_theme_mod('kickz_promo2_url',   '#'),
        'deco'  => '👑',
        'icon'  => '⭐',
    ],
    [
        'class' => 'promo-banner-3',
        'title' => get_theme_mod('kickz_promo3_title', 'FREE RETURNS'),
        'desc'  => get_theme_mod('kickz_promo3_desc',  "Not vibing with your kicks?\nReturn it, no stress."),
        'btn'   => get_theme_mod('kickz_promo3_btn',   'Learn More'),
        'url'   => get_theme_mod('kickz_promo3_url',   '#'),
        'deco'  => '📦',
        'icon'  => '🔄',
    ],
];
?>

<section class="promo-banners-section">
  <div class="container">
    <div class="promo-grid">
      <?php foreach ($promos as $promo) : ?>
      <div class="promo-banner <?php echo esc_attr($promo['class']); ?>">

        <span class="promo-deco" aria-hidden="true"><?php echo esc_html($promo['deco']); ?></span>

        <div>
          <h3 class="promo-title">
            <?php echo nl2br(esc_html($promo['title'])); ?>
          </h3>
          <?php if ($promo['desc']) : ?>
            <p class="promo-desc"><?php echo nl2br(esc_html($promo['desc'])); ?></p>
          <?php endif; ?>
        </div>

        <a href="<?php echo esc_url($promo['url']); ?>" class="btn btn-primary" style="align-self:flex-start;">
          <?php echo esc_html($promo['btn']); ?>
          <span class="btn-icon" aria-hidden="true">›</span>
        </a>

        <span class="promo-icon" aria-hidden="true"><?php echo esc_html($promo['icon']); ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
