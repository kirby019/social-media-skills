<?php get_header(); ?>

<div class="page-hero">
  <div class="container">
    <h1><?php the_title(); ?></h1>
    <div class="breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'kickz'); ?></a>
      <span>›</span>
      <?php the_title(); ?>
    </div>
  </div>
</div>

<main id="main" class="site-main">
  <div class="container" style="padding-top:48px;padding-bottom:64px;max-width:860px;">
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <?php if (has_post_thumbnail()) : ?>
          <div style="margin-bottom:32px;border-radius:var(--radius-lg);overflow:hidden;">
            <?php the_post_thumbnail('large', ['style' => 'width:100%;height:auto;']); ?>
          </div>
        <?php endif; ?>
        <div class="entry-content" style="line-height:1.8;font-size:16px;color:var(--gray-800);">
          <?php the_content(); ?>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>
