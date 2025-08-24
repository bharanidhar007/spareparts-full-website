<?php
get_header();
the_post();
?>
<div class="sp-single container">
  <article <?php post_class('sp-single-card'); ?>>
    <header>
      <h1 class="sp-single-title"><?php the_title(); ?></h1>
      <div class="sp-breadcrumbs">
        <a href="<?php echo esc_url( home_url('/') ); ?>"><?php bloginfo('name'); ?></a> »
        <a href="<?php echo esc_url( get_post_type_archive_link('spare_part') ); ?>"><?php _e('Spare Parts','spareparts'); ?></a>
        <?php
          $cats = wp_get_post_terms( get_the_ID(), 'part_category' );
          if ( $cats ) {
            echo ' » <a href="' . esc_url( get_term_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
          }
        ?>
      </div>
    </header>
    <div class="sp-content">
      <div class="sp-gallery"><?php the_post_thumbnail('large'); ?></div>
      <div class="sp-details">
        <ul class="sp-attrs">
          <?php
            $pairs = [
              __('Category','spareparts') => ( $cats ? $cats[0]->name : '' ),
              __('Code','spareparts')     => get_post_meta(get_the_ID(), 'sp_code', true),
              __('Model','spareparts')    => get_post_meta(get_the_ID(), 'sp_model', true),
              __('Brand','spareparts')    => get_post_meta(get_the_ID(), 'sp_brand', true),
              __('Height','spareparts')   => get_post_meta(get_the_ID(), 'sp_height', true),
              __('Width','spareparts')    => get_post_meta(get_the_ID(), 'sp_width', true),
            ];
            foreach ($pairs as $k=>$v) { if ($v) printf('<li><strong>%s:</strong> %s</li>', esc_html($k), esc_html($v)); }
          ?>
        </ul>
        <?php echo do_shortcode('[sp_whatsapp_button]'); ?>
      </div>
    </div>
    <div class="sp-description"><?php the_content(); ?></div>
  </article>
</div>

<?php
// Basic Product schema
$schema = [
  "@context" => "https://schema.org/",
  "@type" => "Product",
  "name" => get_the_title(),
  "category" => $cats ? $cats[0]->name : '',
  "sku" => get_post_meta(get_the_ID(), 'sp_code', true),
  "brand" => [ "@type" => "Brand", "name" => get_post_meta(get_the_ID(), 'sp_brand', true) ],
  "url" => get_permalink(),
];
echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';

get_footer();
