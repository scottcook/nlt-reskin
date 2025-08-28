<?php
/**
 * NLTR Child Theme — functions.php
 * Front-end assets + basic theme supports for the reskin.
 */

if ( ! defined('NLT_CHILD_VER') ) {
  $theme = wp_get_theme();
  define('NLT_CHILD_VER', $theme->get('Version') ?: '0.1.0');
}

// Quick image URI helper
function nlt_img_uri( $file ){
  return trailingslashit( get_stylesheet_directory_uri() ) . 'assets/img/' . ltrim($file, '/');
}

// Make sure core block CSS is present on the front-end.
add_action('wp_enqueue_scripts', function () {
  // These are the key handles WordPress uses for block/front-end styles.
  wp_enqueue_style('wp-block-library');          // Core block CSS
  wp_enqueue_style('wp-block-library-theme');    // Block theme adjustments (if present)
  wp_enqueue_style('global-styles');             // theme.json styles (since WP 5.9+)
  wp_enqueue_style('classic-theme-styles');      // classic theme base styles (WP 6.1+)
}, 200);

/**
 * Theme supports (keep minimal; reskin, not rebuild)
 */
add_action('after_setup_theme', function () {
  add_theme_support('wp-block-styles');  // signals we want front-end block CSS
  add_theme_support('align-wide');
  add_theme_support('editor-styles');    // you already have this

  // Custom logo support for header branding
  add_theme_support('custom-logo', [
    'height'      => 100,
    'width'       => 400,
    'flex-height' => true,
    'flex-width'  => true,
  ]);

  // Editor styles to make Gutenberg resemble the front end
  add_theme_support('editor-styles');
  add_editor_style('assets/css/editor.css');

  register_nav_menus([
    'primary' => __('Primary Menu', 'nlt'),
    'footer'  => __('Footer Menu', 'nlt'),
  ]);

  // Register a custom block pattern category for this child theme
  if (function_exists('register_block_pattern_category')) {
    register_block_pattern_category('nlt-reskin-child', [
      'label' => __('NLT Reskin (Child)', 'nlt-reskin-child'),
    ]);
  }
});

/**
 * Enqueue parent/child styles + scripts
 */
add_action('wp_enqueue_scripts', function () {
  if (is_admin()) return;

  // Parent stylesheet
  $parent = wp_get_theme(get_template());
  wp_enqueue_style('parent-style',
    trailingslashit(get_template_directory_uri()) . 'style.css',
    [], $parent ? $parent->get('Version') : null);

  // Child theme main stylesheet (our Figma design styles)
  $child_css_path = get_stylesheet_directory() . '/style.css';
  $child_css_ver  = (defined('WP_DEBUG') && WP_DEBUG && file_exists($child_css_path))
    ? filemtime($child_css_path)
    : NLT_CHILD_VER;
  wp_enqueue_style('nlt-child-style',
    trailingslashit(get_stylesheet_directory_uri()) . 'style.css',
    ['parent-style'], $child_css_ver);

  // Optional: Load additional assets if they exist
  $tokens_file = get_stylesheet_directory() . '/assets/css/tahoe-css-tokens.css';
  if (file_exists($tokens_file)) {
    $tokens_ver = (defined('WP_DEBUG') && WP_DEBUG) ? filemtime($tokens_file) : NLT_CHILD_VER;
    wp_enqueue_style('tahoe-tokens',
      trailingslashit(get_stylesheet_directory_uri()) . 'assets/css/tahoe-css-tokens.css',
      ['nlt-child-style'], $tokens_ver);
  }

  $app_css_file = get_stylesheet_directory() . '/assets/css/app.css';
  if (file_exists($app_css_file)) {
    $app_css_ver = (defined('WP_DEBUG') && WP_DEBUG) ? filemtime($app_css_file) : NLT_CHILD_VER;
    wp_enqueue_style('nlt-app-style',
      trailingslashit(get_stylesheet_directory_uri()) . 'assets/css/app.css',
      ['nlt-child-style'], $app_css_ver);
  }

  // jQuery (already loaded by parent theme)
  wp_enqueue_script('jquery');
  
  // Load placeholder fix script for development only
  if (defined('WP_DEBUG') && WP_DEBUG) {
    $placeholder_js = get_stylesheet_directory() . '/placeholder-fix.js';
    if (file_exists($placeholder_js)) {
      $placeholder_ver = filemtime($placeholder_js);
      wp_enqueue_script('nlt-placeholder-fix',
        trailingslashit(get_stylesheet_directory_uri()) . 'placeholder-fix.js',
        [], $placeholder_ver, true);
    }
  }

  // Optional: Load child theme JS if it exists
  $app_js_file = get_stylesheet_directory() . '/assets/js/app.js';
  if (file_exists($app_js_file)) {
    $app_js_ver = (defined('WP_DEBUG') && WP_DEBUG) ? filemtime($app_js_file) : NLT_CHILD_VER;
    wp_enqueue_script('nlt-child-app',
      trailingslashit(get_stylesheet_directory_uri()) . 'assets/js/app.js',
      ['jquery'], $app_js_ver, true);
  }
}, 20);

// Dequeue non-critical legacy assets from the parent theme where possible (e.g., on the reskinned homepage)
add_action('wp_enqueue_scripts', function () {
  if (!is_front_page()) return;

  // Styles
  wp_dequeue_style('site-css');
  wp_dequeue_style('swiper-css');
  wp_dequeue_style('datepicker-css');

  // Scripts
  wp_dequeue_script('foundation-js');
  wp_dequeue_script('site-js');
  wp_dequeue_script('swiper-js');
  // Parent events-related scripts that cause errors on non-events pages
  wp_dequeue_script('my_loadmore');
  wp_dequeue_script('datepicker-js');
  wp_dequeue_script('moment-js');
  wp_dequeue_script('custom-moment-js');
}, 999);




/**
 * Add Google Fonts for Figma design
 */
add_action('wp_enqueue_scripts', function() {
  wp_enqueue_style('google-fonts', 
    'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;600;700&display=swap', 
    [], null);
}, 5);

// Avoid inline styles in head; rely on stylesheets and editor styles

/**
 * Ensure child theme is active and working in local development
 */
add_action('wp_footer', function() {
  if (WP_DEBUG) {
    echo '<!-- NLT Child Theme Active: ' . get_stylesheet() . ' -->';
    echo '<!-- Theme Version: ' . NLT_CHILD_VER . ' -->';
  }
});

/**
 * Prevent parent from dequeuing core block styles on front-end.
 */
add_action('after_setup_theme', function () {
  if (function_exists('remove_block_library_css')) {
    remove_action('wp_enqueue_scripts', 'remove_block_library_css', 100);
  }
}, 0);

/**
 * Register block pattern category
 */
add_action('init', function () {
  if ( function_exists('register_block_pattern_category') ) {
    register_block_pattern_category(
      'nlt-reskin-child',
      ['label' => __('NLT Reskin (Child)', 'nlt-reskin-child')]
    );
  }
});

/**
 * Ensure WordPress loads patterns from child theme
 */
add_action('after_setup_theme', function() {
  add_theme_support('block-patterns');
});

/**
 * Force refresh pattern cache (for development)
 */
if (defined('WP_DEBUG') && WP_DEBUG) {
  add_action('init', function() {
    if (isset($_GET['refresh_patterns'])) {
      wp_cache_delete('block_pattern_categories', 'core');
      wp_cache_delete('core_block_patterns', 'core');
    }
  });
}



/**
 * Debug: Show registered patterns (remove after testing)
 */
if (defined('WP_DEBUG') && WP_DEBUG) {
  add_action('wp_footer', function() {
    if (current_user_can('edit_posts')) {
      $patterns = WP_Block_Patterns_Registry::get_instance()->get_all_registered();
      $nlt_patterns = array_filter($patterns, function($pattern) {
        return strpos($pattern['name'], 'nlt-reskin-child/') === 0;
      });
      echo '<!-- NLT Patterns Registered: ' . count($nlt_patterns) . ' -->';
      foreach ($nlt_patterns as $pattern) {
        echo '<!-- Pattern: ' . esc_html($pattern['title']) . ' -->';
      }
    }
  });
}

/**
 * Optional: Allow SVG upload for brand assets (comment out if not needed)
 */
// add_filter('upload_mimes', function ($mimes) {
//   $mimes['svg'] = 'image/svg+xml';
//   return $mimes;
// });

