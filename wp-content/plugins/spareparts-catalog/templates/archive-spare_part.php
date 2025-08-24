<?php
get_header();
?>
<div class="sp-archive container">
  <h1><?php post_type_archive_title(); ?></h1>
  <form method="get" class="sp-filter">
    <div>
      <label><?php _e('Category','spareparts'); ?></label>
      <?php
      wp_dropdown_categories([
        'show_option_all' => __('All Categories','spareparts'),
        'taxonomy' => 'part_category',
        'name' => 'category',
        'orderby' => 'name',
        'selected' => isset($_GET['category']) ? sanitize_text_field( wp_unslash($_GET['category']) ) : '',
        'hierarchical' => true,
        'value_field' => 'slug',
        'hide_empty' => false
      ]);
      ?>
    </div>
    <div><label><?php _e('Code','spareparts'); ?></label><input type="text" name="code" value="<?php echo isset($_GET['code']) ? esc_attr( wp_unslash($_GET['code']) ) : ''; ?>"></div>
    <div><label><?php _e('Model','spareparts'); ?></label><input type="text" name="model" value="<?php echo isset($_GET['model']) ? esc_attr( wp_unslash($_GET['model']) ) : ''; ?>"></div>
    <div><label><?php _e('Brand','spareparts'); ?></label><input type="text" name="brand" value="<?php echo isset($_GET['brand']) ? esc_attr( wp_unslash($_GET['brand']) ) : ''; ?>"></div>
    <div><button type="submit"><?php _e('Filter','spareparts'); ?></button> <a class="sp-clear" href="<?php echo get_post_type_archive_link('spare_part'); ?>"><?php _e('Clear','spareparts'); ?></a></div>
  </form>

  <div class="sp-grid">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <article <?php post_class('sp-card'); ?>>
        <a href="<?php the_permalink(); ?>" class="sp-thumb"><?php the_post_thumbnail('medium'); ?></a>
        <div class="sp-card-body">
          <h2 class="sp-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <ul class="sp-attrs">
            <?php
              $pairs = [
                __('Code','spareparts') => get_post_meta(get_the_ID(), 'sp_code', true),
                __('Model','spareparts') => get_post_meta(get_the_ID(), 'sp_model', true),
                __('Brand','spareparts') => get_post_meta(get_the_ID(), 'sp_brand', true),
              ];
              foreach ($pairs as $k=>$v) { if ($v) printf('<li><strong>%s:</strong> %s</li>', esc_html($k), esc_html($v)); }
            ?>
          </ul>
          <?php echo do_shortcode('[sp_whatsapp_button]'); ?>
        </div>
      </article>
    <?php endwhile; else: ?>
      <p><?php _e('No spare parts found.','spareparts'); ?></p>
    <?php endif; ?>
  </div>

  <div class="sp-pagination"><?php the_posts_pagination(); ?></div>
</div>
<?php get_footer(); ?>
