<?php
/**
 * Theme Header
 * Ensures core hooks are present so styles/scripts load correctly.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if (function_exists('wp_body_open')) { wp_body_open(); } ?>

<header class="site-header" role="banner" data-node-id="383:225">
  <div class="container">
    <div class="brand">
      <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
        <img src="<?php echo nlt_img_uri('logo.png'); ?>" alt="<?php bloginfo('name'); ?>" data-node-id="383:226">
      </a>
    </div>

    <nav class="site-nav" role="navigation" aria-label="<?php esc_attr_e('Primary Menu'); ?>" data-node-id="383:227">
      <div class="nav-links" data-node-id="383:228">
        <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'menu menu--primary',
          'fallback_cb'    => '__return_false',
          'items_wrap'     => '<div class="nav-text" data-node-id="383:230">%3$s</div>',
        ]);
        
        // Fallback navigation if no menu is set
        if (!has_nav_menu('primary')) {
          echo '<div class="nav-text" data-node-id="383:230">Explore&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Stay&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Eat & Drink&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Make a Difference&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Stories</div>';
        }
        ?>
      </div>
      
      <div class="header-actions" data-node-id="383:231">
        <div class="header-signup-wrapper" data-node-id="383:232">
          <a href="#" class="header-signup" data-node-id="383:233">Sign Up</a>
        </div>
        <div class="header-weather" data-node-id="383:234">
          <svg class="weather-icon" data-node-id="383:235" viewBox="0 0 24 24" width="22" height="22">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
          </svg>
          <span class="weather-temp" data-node-id="383:237">73º</span>
        </div>
      </div>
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

<main id="content" class="site-content" role="main">
