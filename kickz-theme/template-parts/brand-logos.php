<?php
$brands = [
    ['Nike',        'NIKE'],
    ['adidas',      'adidas'],
    ['PUMA',        'PUMA'],
    ['Converse',    'CONVERSE'],
    ['Vans',        'VANS'],
    ['New Balance', 'NEW BALANCE'],
    ['Reebok',      'REEBOK'],
];
?>

<section class="brands-section" aria-label="Featured brands">
  <div class="container">
    <div class="brands-track" id="brands-track">
      <?php foreach ($brands as $brand) :
        [$name, $slug] = $brand;
        $shop_url = get_permalink(wc_get_page_id('shop'));
      ?>
      <a href="<?php echo esc_url(add_query_arg('brand', strtolower($slug), $shop_url)); ?>"
         class="brand-logo"
         aria-label="<?php echo esc_attr("Shop $name"); ?>"
         title="<?php echo esc_attr($name); ?>">
        <span class="brand-logo-text"><?php echo esc_html($name); ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
