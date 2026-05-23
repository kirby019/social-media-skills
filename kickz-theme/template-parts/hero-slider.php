<?php
$slides = [];
for ($i = 1; $i <= 3; $i++) {
    $img_id   = get_theme_mod("kickz_hero_image_$i");
    $img_url  = $img_id ? wp_get_attachment_image_url($img_id, 'kickz-hero') : '';
    $img_alt  = $img_id ? get_post_meta($img_id, '_wp_attachment_image_alt', true) : "Hero slide $i";

    $slides[] = [
        'eyebrow' => get_theme_mod("kickz_hero_eyebrow_$i", ['Step Into', 'Run Your', 'Own The'][$i - 1]),
        'title'   => get_theme_mod("kickz_hero_title_$i",   ['YOUR' . "\n" . 'VIBE', 'WORLD', 'STREETS'][$i - 1]),
        'sub'     => get_theme_mod("kickz_hero_sub_$i",     ["Fresh kicks. Top brands.\n100% you.", "Performance meets style.\nPush your limits.", "Street-ready kicks.\nBold looks. Real comfort."][$i - 1]),
        'btn'     => get_theme_mod("kickz_hero_btn_$i",     ['Shop Now', 'Shop Running', 'Shop Streetwear'][$i - 1]),
        'url'     => get_theme_mod("kickz_hero_btn_url_$i", get_permalink(wc_get_page_id('shop'))),
        'img'     => $img_url,
        'alt'     => $img_alt,
    ];
}

$paint_colors = ['lime', 'purple', 'pink'];
$badges = ['KICKS THAT HIT DIFFERENT', 'RUN FASTER. LOOK BETTER.', 'STREET IS YOUR RUNWAY.'];
?>

<section class="hero-section" aria-label="Featured promotions">
  <div class="hero-slider" id="hero-slider">

    <?php foreach ($slides as $idx => $slide) :
      $active = $idx === 0 ? ' active' : '';
      $paint  = $paint_colors[$idx % count($paint_colors)];
    ?>
    <div class="hero-slide<?php echo esc_attr($active); ?>" data-slide="<?php echo esc_attr($idx); ?>" aria-hidden="<?php echo $idx === 0 ? 'false' : 'true'; ?>">

      <!-- Background -->
      <div class="hero-bg"></div>
      <div class="hero-paint-stroke lime"></div>
      <div class="hero-paint-stroke purple"></div>

      <!-- Decorative elements -->
      <span class="hero-deco crown" aria-hidden="true">👑</span>
      <span class="hero-deco smiley" aria-hidden="true">🙂</span>
      <span class="hero-deco bolt" aria-hidden="true">⚡</span>

      <div class="container" style="position:relative;z-index:5;width:100%;">
        <div class="hero-content">
          <span class="hero-eyebrow"><?php echo esc_html($slide['eyebrow']); ?></span>
          <h1 class="hero-title">
            <?php echo nl2br(esc_html($slide['title'])); ?>
          </h1>
          <p class="hero-subtitle">
            <?php echo nl2br(esc_html($slide['sub'])); ?>
          </p>
          <a href="<?php echo esc_url($slide['url']); ?>" class="btn btn-primary">
            <?php echo esc_html($slide['btn']); ?>
            <span class="btn-icon" aria-hidden="true">›</span>
          </a>
        </div>
      </div>

      <!-- Hero Image -->
      <?php if ($slide['img']) : ?>
      <div class="hero-image-wrap">
        <img src="<?php echo esc_url($slide['img']); ?>" alt="<?php echo esc_attr($slide['alt']); ?>" loading="<?php echo $idx === 0 ? 'eager' : 'lazy'; ?>">
      </div>
      <?php endif; ?>

      <!-- Hero Badge -->
      <div class="hero-badge" aria-hidden="true">
        <p class="hero-badge-text"><?php echo esc_html($badges[$idx]); ?></p>
        <span style="font-size:18px;">⚡</span>
      </div>

    </div>
    <?php endforeach; ?>

    <!-- Slider Controls -->
    <div class="slider-controls" role="group" aria-label="Slider controls">
      <button class="slider-arrow prev" id="slider-prev" aria-label="Previous slide">‹</button>
      <span class="slider-counter" aria-live="polite" aria-atomic="true">
        <span id="slider-current">1</span> / <span id="slider-total"><?php echo count($slides); ?></span>
      </span>
      <button class="slider-arrow next" id="slider-next" aria-label="Next slide">›</button>
    </div>

  </div>
</section>
