<?php
/**
 * Front Page — NLTR Child Theme
 * Lean wrapper that renders the block editor content using our minimal header/footer.
 */
get_header('minimal');
?>

<main id="main" class="nlt-front container" role="main">
  <?php
  while ( have_posts() ) : the_post();
    the_content();
  endwhile;
  ?>
</main>

<?php get_footer(); ?>