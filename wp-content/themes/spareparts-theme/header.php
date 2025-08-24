<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="site-header">
  <div class="site-brand container">
    <div class="brand"><a href="<?php echo esc_url(home_url('/')); ?>" style="color:#fff;text-decoration:none;"><strong><?php bloginfo('name'); ?></strong></a></div>
    <nav class="site-nav"><?php wp_nav_menu(['theme_location'=>'primary','container'=>false]); ?></nav>
  </div>
</header>
<main class="site-main container">
