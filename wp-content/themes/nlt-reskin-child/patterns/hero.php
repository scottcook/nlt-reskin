<?php
/**
 * Title: Hero – Image + Headline
 * Slug: nlt-reskin-child/hero
 * Categories: nlt-reskin-child
 * Inserter: yes
 */
?>
<!-- wp:cover {"url":"/wp-content/themes/nlt-reskin-child/assets/img/hero-bg.png","dimRatio":50,"overlayColor":"black","focalPoint":{"x":0.08,"y":0.5},"minHeight":700,"align":"full","className":"nlt-hero"} -->
<div class="wp-block-cover alignfull nlt-hero" style="min-height:700px"><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="/wp-content/themes/nlt-reskin-child/assets/img/hero-bg.png" data-object-fit="cover" data-object-position="8% 50%"/>
  <div class="wp-block-cover__inner-container">
    <!-- wp:group {"layout":{"type":"constrained","contentSize":"","wideSize":""},"className":"hero-content"} -->
    <div class="wp-block-group hero-content">
      <!-- wp:heading {"level":1,"className":"hero-title","fontSize":"6-x-large","style":{"layout":{"selfStretch":"fit","flexSize":null}}} -->
      <h1 class="wp-block-heading hero-title has-6-x-large-font-size">Journey Deeper</h1>
      <!-- /wp:heading -->
      
      <!-- wp:paragraph {"className":"hero-subtitle","fontSize":"x-large","style":{"layout":{"selfStretch":"fit","flexSize":null}}} -->
      <p class="hero-subtitle has-x-large-font-size">On the surface, Lake Tahoe is breathtaking. But just wait until you dive in. Here, there are layers to every experience. Depth to every discovery. New perspectives everywhere you turn. So, journey deeper. And see what lies beneath.</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"layout":{"type":"constrained"},"className":"hero-actions"} -->
    <div class="wp-block-group hero-actions">
      <div class="hero-action-bar">
        <a class="action-btn action-btn--plan" href="#">
          <img class="action-icon" src="/wp-content/themes/nlt-reskin-child/assets/img/icon-trip.svg" alt="Plan icon" width="20" height="22"/>
          <span>Plan Your Trip</span>
        </a>
        <a class="action-btn action-btn--event" href="#">
          <img class="action-icon" src="/wp-content/themes/nlt-reskin-child/assets/img/icon-event.svg" alt="Event icon" width="30" height="30"/>
          <span>Plan Your Event</span>
        </a>
        <a class="action-btn action-btn--journey" href="#">
          <img class="action-icon" src="/wp-content/themes/nlt-reskin-child/assets/img/icon-journey.svg" alt="Journey icon" width="23" height="24"/>
          <span>Discover Your Journey</span>
        </a>
      </div>
    </div>
    <!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->
