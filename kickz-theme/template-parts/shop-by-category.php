<?php
$categories = kickz_get_categories(6);
$shop_url   = get_permalink(wc_get_page_id('shop'));

$fallback_cats = [
    ['slug' => 'sneakers', 'name' => 'Sneakers', 'class' => 'cat-sneakers'],
    ['slug' => 'running',  'name' => 'Running',  'class' => 'cat-running'],
    ['slug' => 'casual',   'name' => 'Casual',   'class' => 'cat-casual'],
    ['slug' => 'kids',     'name' => 'Kids',     'class' => 'cat-kids'],
    ['slug' => 'boots',    'name' => 'Boots',    'class' => 'cat-boots'],
    ['slug' => 'slides',   'name' => 'Slides',   'class' => 'cat-slides'],
];

$cat_classes = ['cat-sneakers', 'cat-running', 'cat-casual', 'cat-kids', 'cat-boots', 'cat-slides'];
?>

<section class="categories-section">
  <div class="container">

    <div class="section-header">
      <h2 class="section-title"><?php esc_html_e('Shop By Category', 'kickz'); ?></h2>
      <a href="<?php echo esc_url($shop_url); ?>" class="view-all">
        <?php esc_html_e('View All', 'kickz'); ?>
      </a>
    </div>

    <div class="categories-grid">
      <?php if (!empty($categories) && !is_wp_error($categories)) :
        foreach ($categories as $idx => $cat) :
          $cat_url    = get_term_link($cat);
          $thumb_id   = get_term_meta($cat->term_id, 'thumbnail_id', true);
          $thumb_url  = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'kickz-cat') : '';
          $css_class  = $cat_classes[$idx % count($cat_classes)];
      ?>
        <a href="<?php echo esc_url($cat_url); ?>" class="category-card <?php echo esc_attr($css_class); ?>" aria-label="<?php echo esc_attr("Shop {$cat->name}"); ?>">
          <div class="category-image-wrap">
            <div class="category-paint-bg"></div>
            <?php if ($thumb_url) : ?>
              <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($cat->name); ?>" loading="lazy">
            <?php else : ?>
              <div style="display:flex;align-items:center;justify-content:center;height:100%;font-size:48px;">👟</div>
            <?php endif; ?>
          </div>
          <span class="category-label"><?php echo esc_html($cat->name); ?></span>
        </a>
      <?php endforeach;
      else :
        foreach ($fallback_cats as $cat) :
      ?>
        <a href="<?php echo esc_url(add_query_arg('cat', $cat['slug'], $shop_url)); ?>"
           class="category-card <?php echo esc_attr($cat['class']); ?>"
           aria-label="<?php echo esc_attr("Shop {$cat['name']}"); ?>">
          <div class="category-image-wrap">
            <div class="category-paint-bg"></div>
            <div style="display:flex;align-items:center;justify-content:center;height:100%;font-size:56px;position:relative;z-index:2;">
              <?php
              $icons = ['sneakers'=>'👟','running'=>'🏃','casual'=>'⭐','kids'=>'🌈','boots'=>'🥾','slides'=>'🩴'];
              echo $icons[$cat['slug']] ?? '👟';
              ?>
            </div>
          </div>
          <span class="category-label"><?php echo esc_html($cat['name']); ?></span>
        </a>
      <?php endforeach;
      endif; ?>
    </div>

  </div>
</section>
