<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>
<?php the_title(); ?> | <?php echo get_bloginfo(); ?></title>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header>
  <div class="container">
    <div class="header-nav">
      <nav>
        <div class="header-logo"> <a href="<?php echo esc_url(home_url('/home')); ?>"> <img src="<?php echo $website_logo = get_field('website_logo', 'option'); ?>" alt=""> </a> </div>
        <div class="menu">
          <ul class="main-menu <?php echo is_front_page() ? 'home-page-header' : ''; ?>">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'main-menu',
                    'container' => false,
                    'items_wrap' => '%3$s',
                )
            );
            ?>
          </ul>
          <div class="toggle"> <span class="toggle-icon"></span> </div>
          <?php
          $header_sign_button_display = get_field( 'header_sign_button_display', 'option' );
          $header_sign_button = get_field( 'header_sign_button', 'option' );
          if ( $header_sign_button_display ) {
              if ( $header_sign_button != NULL ) {
                  ?>
          <div class="header-btn sign-btn"><a href="<?php echo get_field('header_sign_button_link', 'option'); ?>" class="common-btn"><i class="fa-solid fa-user"></i><span><?php echo $header_sign_button; ?></span></a></div>
          <?php } } ?>
          <?php
          $header_button_display = get_field( 'header_button_display', 'option' );
          $header_button = get_field( 'header_button', 'option' );
          if ( $header_button_display ) {
              if ( $header_button != NULL ) {
                  ?>
          <div class="header-btn"> <a href="<?php echo get_field('header_button_link', 'option'); ?>" class="common-btn"><?php echo $header_button; ?></a> </div>
          <?php } } ?>
        </div>
      </nav>
    </div>
  </div>
</header>
<div class="main-wrapper">
