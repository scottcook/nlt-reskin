<?php
/**
 * Title: Hero Enhanced – Full Homepage Hero
 * Slug: nlt-reskin-child/hero-enhanced
 * Categories: nlt-reskin-child
 * Inserter: yes
 */
?>
<!-- wp:cover {"url":"/wp-content/themes/nlt-reskin-child/assets/img/hero-bg.jpg","dimRatio":40,"overlayColor":"black","focalPoint":{"x":0.08,"y":0.5},"minHeight":898,"align":"full","className":"hero-section"} -->
<div class="wp-block-cover alignfull hero-section" style="min-height:898px">
  <span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-40 has-background-dim"></span>
  <img class="wp-block-cover__image-background hero-bg-image" alt="Lake Tahoe Scenic View" src="/wp-content/themes/nlt-reskin-child/assets/img/hero-bg.jpg" data-object-fit="cover" data-object-position="8% 50%"/>
  
  <!-- wp:group {"className":"hero-overlay"} -->
  <div class="wp-block-group hero-overlay"></div>
  <!-- /wp:group -->
  
  <div class="wp-block-cover__inner-container">
    <!-- wp:group {"layout":{"type":"constrained","contentSize":"1124px"},"className":"hero-content"} -->
    <div class="wp-block-group hero-content">
      <!-- wp:heading {"level":1,"className":"hero-title","textColor":"white","fontSize":"6-x-large"} -->
      <h1 class="wp-block-heading hero-title has-white-color has-text-color has-6-x-large-font-size">Journey Deeper</h1>
      <!-- /wp:heading -->
      
      <!-- wp:paragraph {"className":"hero-subtitle","textColor":"white","fontSize":"x-large"} -->
      <p class="hero-subtitle has-white-color has-text-color has-x-large-font-size">On the surface, Lake Tahoe is breathtaking. But just wait until you dive in. Here, there are layers to every experience. Depth to every discovery. New perspectives everywhere you turn. So, journey deeper. And see what lies beneath.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"},"className":"hero-actions"} -->
    <div class="wp-block-group hero-actions">
      <div class="hero-action-bar">
        <!-- wp:html -->
        <a class="action-btn action-btn--plan" href="/things-to-do/" aria-label="Plan Your Trip">
          <svg class="action-icon" width="20" height="22" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
          </svg>
          <span>Plan Your Trip</span>
        </a>
        <!-- /wp:html -->
        
        <!-- wp:html -->
        <a class="action-btn action-btn--event" href="/events/" aria-label="Plan Your Event">
          <svg class="action-icon" width="30" height="30" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
          </svg>
          <span>Plan Your Event</span>
        </a>
        <!-- /wp:html -->
        
        <!-- wp:html -->
        <a class="action-btn action-btn--journey" href="/travel-info/" aria-label="Discover Your Journey">
          <svg class="action-icon" width="23" height="24" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
          </svg>
          <span>Discover Your Journey</span>
        </a>
        <!-- /wp:html -->
      </div>
    </div>
    <!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->
