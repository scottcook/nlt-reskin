<?php
/**
 * Footer Template — NLTR Child Theme
 * Simple, semantic footer.
 */
?>

<footer class="site-footer" role="contentinfo">
  <div class="footer-content container">
    <p class="footer-text">&copy; <?php echo esc_html( date('Y') ); ?> <?php echo esc_html( get_bloginfo('name') ); ?>.</p>
    <?php
    wp_nav_menu([
      'theme_location' => 'footer',
      'container'      => 'nav',
      'container_class'=> 'nlt-footer-nav',
      'container_aria_label' => __('Footer', 'nlt-reskin-child'),
      'menu_class'     => 'footer-links',
      'fallback_cb'    => false,
      'depth'          => 1,
    ]);
    ?>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>