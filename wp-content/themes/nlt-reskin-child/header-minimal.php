<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e('Skip to content', 'nlt-reskin-child'); ?></a>
<header class="nlt-header" role="banner">
  <div class="container">
    <div class="nlt-logo">
      <?php
      if ( function_exists('the_custom_logo') && has_custom_logo() ) {
        the_custom_logo();
      } else {
        echo '<a href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . esc_html( get_bloginfo( 'name' ) ) . '</a>';
      }
      ?>
    </div>
    <nav class="nlt-nav" role="navigation" aria-label="<?php echo esc_attr__('Primary', 'nlt-reskin-child'); ?>">
      <?php
      wp_nav_menu([
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'nav-links',
        'fallback_cb'    => false,
        'depth'          => 2,
      ]);
      ?>
    </nav>
  </div>
</header>

<?php
// Render the utility bar on reskinned templates only (homepage, landing, blog index/archives, contact)
if (
  is_front_page()
  || is_page_template('templates/landing.php')
  || is_page_template('templates/contact.php')
  || is_home()        // blog index
  || is_archive()     // category/tag/archives (optional; keep for reskinned blog)
) {
  get_template_part('template-parts/shared/utility-bar');
}
?>
