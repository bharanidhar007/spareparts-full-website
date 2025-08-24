<?php get_header(); ?>
<div class="hero">
  <div>
    <h1><?php bloginfo('name'); ?></h1>
    <p><?php bloginfo('description'); ?></p>
  </div>
  <div style="margin-left:auto;">
    <a href="<?php echo esc_url( home_url('/spare-parts/') ); ?>" class="button">Browse Catalog</a>
  </div>
</div>

<h2>Featured Parts</h2>
<div class="product-grid">
<?php
$items = new WP_Query(['post_type'=>'spare_part','posts_per_page'=>6]);
if ($items->have_posts()) :
  while ($items->have_posts()) : $items->the_post(); ?>
    <div class="product-card">
      <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); ?></a>
      <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
      <?php if ( $code = get_post_meta(get_the_ID(),'sp_code',true) ) echo '<div><strong>Code:</strong> '.esc_html($code).'</div>'; ?>
      <?php echo do_shortcode('[sp_whatsapp_button]'); ?>
    </div>
  <?php endwhile; wp_reset_postdata();
else: ?>
  <p>No featured parts found.</p>
<?php endif; ?>
</div>

<?php get_footer(); ?>
