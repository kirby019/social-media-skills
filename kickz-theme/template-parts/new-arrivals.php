<?php
$products = kickz_get_new_arrivals(8);
$shop_url = get_permalink(wc_get_page_id('shop'));
if (!$products->have_posts()) return;
?>

<section class="new-arrivals-section">
  <div class="container">

    <div class="section-header">
      <h2 class="section-title"><?php esc_html_e('New Arrivals', 'kickz'); ?></h2>
      <a href="<?php echo esc_url(add_query_arg('orderby', 'date', $shop_url)); ?>" class="view-all">
        <?php esc_html_e('View All', 'kickz'); ?>
      </a>
    </div>

    <div class="product-carousel-wrap">
      <button class="carousel-btn prev" id="arrivals-prev" aria-label="Previous products">‹</button>

      <div class="product-grid" id="arrivals-grid">
        <?php
        $visible = 0;
        while ($products->have_posts()) :
          $products->the_post();
          global $product;
          if (!$product instanceof WC_Product) continue;

          $product_id = get_the_ID();
          $img_id     = $product->get_image_id();
          $img_url    = $img_id ? wp_get_attachment_image_url($img_id, 'kickz-product') : wc_placeholder_img_src('kickz-product');
          $img_alt    = $img_id ? get_post_meta($img_id, '_wp_attachment_image_alt', true) : get_the_title();
          $price      = $product->get_price_html();
          $category   = wc_get_product_category_list($product_id, ', ', '', '');
          $hidden     = $visible >= 4 ? ' style="display:none;"' : '';
          $visible++;
        ?>
        <div class="product-card" data-product-id="<?php echo esc_attr($product_id); ?>"<?php echo $hidden; ?>>
          <div class="product-image-wrap">
            <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
              <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" loading="lazy">
            </a>
            <span class="product-badge">NEW</span>
            <button
              class="wishlist-btn"
              data-product-id="<?php echo esc_attr($product_id); ?>"
              aria-label="<?php esc_attr_e('Add to wishlist', 'kickz'); ?>"
              aria-pressed="false">
              <i class="fa-regular fa-heart"></i>
            </button>
          </div>
          <div class="product-info">
            <a href="<?php the_permalink(); ?>">
              <h3 class="product-name"><?php the_title(); ?></h3>
            </a>
            <?php if ($category) : ?>
              <p class="product-category"><?php echo wp_kses_post($category); ?></p>
            <?php endif; ?>
            <div class="product-price"><?php echo wp_kses_post($price); ?></div>
            <?php
            $attributes = $product->get_variation_attributes();
            if (!empty($attributes['attribute_pa_color']) || !empty($attributes['attribute_color'])) :
              $color_attr = $attributes['attribute_pa_color'] ?? $attributes['attribute_color'] ?? [];
              $terms      = is_array($color_attr) ? $color_attr : [$color_attr];
            ?>
            <div class="product-colors" aria-label="<?php esc_attr_e('Available colors', 'kickz'); ?>">
              <?php
              $swatch_map = [
                'black' => '#111', 'white' => '#f5f5f5', 'blue' => '#4A90E2',
                'red'   => '#E25454', 'green' => '#5DB85D', 'yellow' => '#F5D020',
                'gray'  => '#999', 'pink' => '#FF9EC4', 'purple' => '#9B59B6',
                'brown' => '#8B6914', 'orange' => '#E27A1B', 'navy' => '#1B2F72',
              ];
              $shown = 0;
              foreach ($terms as $color_slug) :
                if ($shown >= 4) break;
                $color_hex = $swatch_map[strtolower($color_slug)] ?? '#cccccc';
              ?>
                <span
                  class="color-swatch<?php echo $shown === 0 ? ' active' : ''; ?>"
                  style="background:<?php echo esc_attr($color_hex); ?>;"
                  title="<?php echo esc_attr(ucfirst($color_slug)); ?>"
                  aria-label="<?php echo esc_attr(ucfirst($color_slug)); ?>"
                  role="button"
                  tabindex="0">
                </span>
              <?php
                $shown++;
              endforeach;
              ?>
            </div>
            <?php endif; ?>
            <button
              class="btn btn-primary kickz-add-to-cart"
              style="margin-top:12px;width:100%;justify-content:center;font-size:11px;padding:10px 16px;"
              data-product-id="<?php echo esc_attr($product_id); ?>"
              aria-label="<?php echo esc_attr("Add {$product->get_name()} to cart"); ?>">
              <?php esc_html_e('Add to Cart', 'kickz'); ?>
              <span class="btn-icon" aria-hidden="true">+</span>
            </button>
          </div>
        </div>
        <?php
        endwhile;
        wp_reset_postdata();
        ?>
      </div>

      <button class="carousel-btn next" id="arrivals-next" aria-label="Next products">›</button>
    </div>

  </div>
</section>
