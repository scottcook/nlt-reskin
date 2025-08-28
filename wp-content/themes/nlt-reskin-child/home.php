<?php
if ( is_front_page() ) {
  get_header('minimal');
  $page = get_page_by_path('home-reskin');
  if ( $page ) { echo apply_filters('the_content', $page->post_content ); }
  get_footer();
  return;
}
get_header();
if ( have_posts() ) {
  echo '<main class="site-main">';
  while ( have_posts() ) { the_post(); get_template_part( 'content', get_post_format() ); }
  echo '</main>';
  the_posts_navigation();
} else {
  get_template_part( 'content', 'none' );
}
get_footer();
