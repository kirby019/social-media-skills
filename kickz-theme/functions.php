<?php
defined('ABSPATH') || exit;

/* ========================================
   THEME SETUP
======================================== */
function kickz_setup() {
    load_theme_textdomain('kickz', get_template_directory() . '/languages');
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    register_nav_menus([
        'primary'  => __('Primary Navigation', 'kickz'),
        'footer'   => __('Footer Navigation', 'kickz'),
        'mobile'   => __('Mobile Navigation', 'kickz'),
    ]);
    add_image_size('kickz-hero',    1600, 800, true);
    add_image_size('kickz-product', 600,  600, true);
    add_image_size('kickz-thumb',   400,  400, true);
    add_image_size('kickz-cat',     300,  300, true);
}
add_action('after_setup_theme', 'kickz_setup');

/* ========================================
   ENQUEUE ASSETS
======================================== */
function kickz_assets() {
    $ver = wp_get_theme()->get('Version');
    $uri = get_template_directory_uri();

    // Google Fonts
    wp_enqueue_style(
        'kickz-fonts',
        'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700;800;900&family=Caveat:wght@600;700&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style('kickz-style', get_stylesheet_uri(), ['kickz-fonts'], $ver);

    // Font Awesome (icons)
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
        [],
        '6.5.0'
    );

    // Main JS
    wp_enqueue_script('kickz-main', $uri . '/assets/js/main.js', [], $ver, true);

    // Localize for AJAX and config
    wp_localize_script('kickz-main', 'kickzConfig', [
        'ajaxUrl'   => admin_url('admin-ajax.php'),
        'nonce'     => wp_create_nonce('kickz_nonce'),
        'cartUrl'   => wc_get_cart_url(),
        'shopUrl'   => get_permalink(wc_get_page_id('shop')),
    ]);

    // Comment reply
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'kickz_assets');

/* ========================================
   SIDEBARS / WIDGET AREAS
======================================== */
function kickz_widgets_init() {
    register_sidebar([
        'name'          => __('Shop Sidebar', 'kickz'),
        'id'            => 'shop-sidebar',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);
    register_sidebar([
        'name'          => __('Footer Col 1', 'kickz'),
        'id'            => 'footer-1',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ]);
}
add_action('widgets_init', 'kickz_widgets_init');

/* ========================================
   CUSTOMIZER
======================================== */
function kickz_customizer(WP_Customize_Manager $wp_customize) {

    // ── Hero Section ──────────────────────────────────────
    $wp_customize->add_section('kickz_hero', [
        'title'    => __('Hero Slider', 'kickz'),
        'priority' => 30,
    ]);

    $hero_fields = [
        ['kickz_hero_eyebrow_1', __('Slide 1 Eyebrow Text', 'kickz'), 'Step Into'],
        ['kickz_hero_title_1',   __('Slide 1 Title', 'kickz'),        'YOUR\nVIBE'],
        ['kickz_hero_sub_1',     __('Slide 1 Subtitle', 'kickz'),     "Fresh kicks. Top brands.\n100% you."],
        ['kickz_hero_btn_1',     __('Slide 1 Button Text', 'kickz'),  'Shop Now'],
        ['kickz_hero_eyebrow_2', __('Slide 2 Eyebrow Text', 'kickz'), 'Run Your'],
        ['kickz_hero_title_2',   __('Slide 2 Title', 'kickz'),        'WORLD'],
        ['kickz_hero_sub_2',     __('Slide 2 Subtitle', 'kickz'),     "Performance meets style.\nPush your limits."],
        ['kickz_hero_btn_2',     __('Slide 2 Button Text', 'kickz'),  'Shop Running'],
        ['kickz_hero_eyebrow_3', __('Slide 3 Eyebrow Text', 'kickz'), 'Own The'],
        ['kickz_hero_title_3',   __('Slide 3 Title', 'kickz'),        'STREETS'],
        ['kickz_hero_sub_3',     __('Slide 3 Subtitle', 'kickz'),     "Street-ready kicks.\nBold looks. Real comfort."],
        ['kickz_hero_btn_3',     __('Slide 3 Button Text', 'kickz'),  'Shop Streetwear'],
    ];

    foreach ($hero_fields as [$id, $label, $default]) {
        $wp_customize->add_setting($id, ['default' => $default, 'sanitize_callback' => 'sanitize_textarea_field']);
        $wp_customize->add_control($id, ['label' => $label, 'section' => 'kickz_hero', 'type' => 'textarea']);
    }

    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("kickz_hero_image_$i", ['sanitize_callback' => 'absint']);
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, "kickz_hero_image_$i", [
            'label'     => sprintf(__('Slide %d Image', 'kickz'), $i),
            'section'   => 'kickz_hero',
            'mime_type' => 'image',
        ]));

        $wp_customize->add_setting("kickz_hero_btn_url_$i", ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);
        $wp_customize->add_control("kickz_hero_btn_url_$i", [
            'label'   => sprintf(__('Slide %d Button URL', 'kickz'), $i),
            'section' => 'kickz_hero',
            'type'    => 'url',
        ]);
    }

    // ── Announcement Bar ──────────────────────────────────
    $wp_customize->add_section('kickz_topbar', [
        'title'    => __('Announcement Bar', 'kickz'),
        'priority' => 25,
    ]);
    $wp_customize->add_setting('kickz_topbar_text', [
        'default'           => '⚡ FREE SHIPPING ON ORDERS OVER $75',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('kickz_topbar_text', [
        'label'   => __('Announcement Text', 'kickz'),
        'section' => 'kickz_topbar',
        'type'    => 'text',
    ]);
    $wp_customize->add_setting('kickz_topbar_show', [
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ]);
    $wp_customize->add_control('kickz_topbar_show', [
        'label'   => __('Show Announcement Bar', 'kickz'),
        'section' => 'kickz_topbar',
        'type'    => 'checkbox',
    ]);

    // ── Promo Banners ──────────────────────────────────────
    $wp_customize->add_section('kickz_promos', [
        'title'    => __('Promo Banners', 'kickz'),
        'priority' => 50,
    ]);

    $promo_fields = [
        ['kickz_promo1_title', __('Promo 1 Title', 'kickz'),       "STUDENTS GET\n10% OFF"],
        ['kickz_promo1_btn',   __('Promo 1 Button', 'kickz'),      'Get Your Code'],
        ['kickz_promo1_url',   __('Promo 1 URL', 'kickz'),         '#'],
        ['kickz_promo2_title', __('Promo 2 Title', 'kickz'),       'JOIN THE CLUB'],
        ['kickz_promo2_desc',  __('Promo 2 Description', 'kickz'), 'Exclusive drops, early access & members-only perks'],
        ['kickz_promo2_btn',   __('Promo 2 Button', 'kickz'),      'Join Now'],
        ['kickz_promo2_url',   __('Promo 2 URL', 'kickz'),         '#'],
        ['kickz_promo3_title', __('Promo 3 Title', 'kickz'),       'FREE RETURNS'],
        ['kickz_promo3_desc',  __('Promo 3 Description', 'kickz'), "Not vibing with your kicks?\nReturn it, no stress."],
        ['kickz_promo3_btn',   __('Promo 3 Button', 'kickz'),      'Learn More'],
        ['kickz_promo3_url',   __('Promo 3 URL', 'kickz'),         '#'],
    ];

    foreach ($promo_fields as [$id, $label, $default]) {
        $wp_customize->add_setting($id, ['default' => $default, 'sanitize_callback' => 'sanitize_textarea_field']);
        $wp_customize->add_control($id, ['label' => $label, 'section' => 'kickz_promos', 'type' => 'textarea']);
    }

    // ── Trust Badges ──────────────────────────────────────
    $wp_customize->add_section('kickz_trust', [
        'title'    => __('Trust Badges', 'kickz'),
        'priority' => 55,
    ]);
    $trust_items = [
        ['kickz_trust1_title', 'Free Shipping',    'kickz_trust1_desc', 'On orders over $75'],
        ['kickz_trust2_title', 'Easy Returns',     'kickz_trust2_desc', '30-day return policy'],
        ['kickz_trust3_title', 'Secure Checkout',  'kickz_trust3_desc', '100% secure payments'],
        ['kickz_trust4_title', 'Support',          'kickz_trust4_desc', "We're here to help"],
    ];
    foreach ($trust_items as [$tid, $tdef, $did, $ddef]) {
        $wp_customize->add_setting($tid, ['default' => $tdef, 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($tid, ['label' => $tid, 'section' => 'kickz_trust', 'type' => 'text']);
        $wp_customize->add_setting($did, ['default' => $ddef, 'sanitize_callback' => 'sanitize_text_field']);
        $wp_customize->add_control($did, ['label' => $did, 'section' => 'kickz_trust', 'type' => 'text']);
    }

    // ── Newsletter ──────────────────────────────────────
    $wp_customize->add_section('kickz_newsletter', [
        'title'    => __('Newsletter Section', 'kickz'),
        'priority' => 60,
    ]);
    $wp_customize->add_setting('kickz_newsletter_title', [
        'default'           => "Join The\nKICKZ Club",
        'sanitize_callback' => 'sanitize_textarea_field',
    ]);
    $wp_customize->add_control('kickz_newsletter_title', [
        'label'   => __('Newsletter Title', 'kickz'),
        'section' => 'kickz_newsletter',
        'type'    => 'textarea',
    ]);
    $wp_customize->add_setting('kickz_newsletter_desc', [
        'default'           => 'Get exclusive drops, early access to sales, and members-only perks.',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('kickz_newsletter_desc', [
        'label'   => __('Newsletter Description', 'kickz'),
        'section' => 'kickz_newsletter',
        'type'    => 'text',
    ]);
}
add_action('customize_register', 'kickz_customizer');

/* ========================================
   WOOCOMMERCE HELPERS
======================================== */

// Remove default WC wrappers, use our own
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10);
add_action('woocommerce_before_main_content', fn() => print('<main class="site-main woo-main"><div class="container">'), 10);
add_action('woocommerce_after_main_content',  fn() => print('</div></main>'), 10);

// Remove sidebar on shop pages, use full-width
add_filter('woocommerce_product_thumbnails_columns', fn() => 4);
add_filter('loop_shop_per_page', fn() => 12, 20);
add_filter('loop_shop_columns', fn() => 4);

// WC breadcrumb defaults
add_filter('woocommerce_breadcrumb_defaults', fn($defaults) => array_merge($defaults, [
    'delimiter'   => ' <span>›</span> ',
    'wrap_before' => '<nav class="breadcrumb" aria-label="Breadcrumb">',
    'wrap_after'  => '</nav>',
    'before'      => '',
    'after'       => '',
]));

/* ========================================
   AJAX: ADD TO CART
======================================== */
function kickz_ajax_add_to_cart() {
    check_ajax_referer('kickz_nonce', 'nonce');
    $product_id = absint($_POST['product_id'] ?? 0);
    $qty        = absint($_POST['qty'] ?? 1);
    if (!$product_id) wp_send_json_error('Invalid product');
    $added = WC()->cart->add_to_cart($product_id, $qty);
    if ($added) {
        wp_send_json_success([
            'count'   => WC()->cart->get_cart_contents_count(),
            'message' => __('Added to cart', 'kickz'),
        ]);
    }
    wp_send_json_error(__('Could not add to cart', 'kickz'));
}
add_action('wp_ajax_kickz_add_to_cart',        'kickz_ajax_add_to_cart');
add_action('wp_ajax_nopriv_kickz_add_to_cart', 'kickz_ajax_add_to_cart');

/* ========================================
   AJAX: WISHLIST TOGGLE
======================================== */
function kickz_ajax_wishlist_toggle() {
    check_ajax_referer('kickz_nonce', 'nonce');
    $product_id = absint($_POST['product_id'] ?? 0);
    if (!$product_id) wp_send_json_error('Invalid product');

    $wishlist = (array) (WC()->session->get('kickz_wishlist') ?? []);
    if (in_array($product_id, $wishlist)) {
        $wishlist = array_diff($wishlist, [$product_id]);
        $active   = false;
    } else {
        $wishlist[] = $product_id;
        $active     = true;
    }
    WC()->session->set('kickz_wishlist', array_values($wishlist));
    wp_send_json_success(['active' => $active, 'count' => count($wishlist)]);
}
add_action('wp_ajax_kickz_wishlist_toggle',        'kickz_ajax_wishlist_toggle');
add_action('wp_ajax_nopriv_kickz_wishlist_toggle', 'kickz_ajax_wishlist_toggle');

/* ========================================
   HELPER: GET NEW ARRIVALS PRODUCTS
======================================== */
function kickz_get_new_arrivals(int $limit = 8): WP_Query {
    return new WP_Query([
        'post_type'      => 'product',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'meta_query'     => [
            ['key' => '_stock_status', 'value' => 'instock'],
        ],
        'tax_query' => [
            ['taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => 'exclude-from-catalog', 'operator' => 'NOT IN'],
        ],
    ]);
}

/* ========================================
   HELPER: GET PRODUCT CATEGORIES
======================================== */
function kickz_get_categories(int $number = 6): array {
    return get_terms([
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'number'     => $number,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'exclude'    => [get_option('default_product_cat')],
    ]);
}

/* ========================================
   BODY CLASSES
======================================== */
add_filter('body_class', function(array $classes): array {
    if (is_front_page())  $classes[] = 'is-front-page';
    if (is_woocommerce()) $classes[] = 'is-woo-page';
    return $classes;
});

/* ========================================
   TITLE TAG FALLBACK
======================================== */
add_filter('document_title_parts', function(array $title): array {
    if (empty($title['site']) ?? false) {
        $title['site'] = get_bloginfo('name');
    }
    return $title;
});

/* ========================================
   DISABLE GUTENBERG ON HOMEPAGE
======================================== */
add_filter('use_block_editor_for_post', function(bool $use, WP_Post $post): bool {
    if ((int) $post->ID === (int) get_option('page_on_front')) return false;
    return $use;
}, 10, 2);

/* ========================================
   CART FRAGMENT (update cart count in header)
======================================== */
add_filter('woocommerce_add_to_cart_fragments', function(array $fragments): array {
    $fragments['.cart-count'] = '<span class="cart-count">' . WC()->cart->get_cart_contents_count() . '</span>';
    return $fragments;
});
