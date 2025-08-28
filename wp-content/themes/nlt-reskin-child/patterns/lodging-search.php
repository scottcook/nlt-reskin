<?php
/**
 * Title: Lodging Search – Booking Form
 * Slug: nlt-reskin-child/lodging-search
 * Categories: nlt-reskin-child
 * Inserter: yes
 */
?>
<!-- wp:group {"align":"full","className":"hp-lodging","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull hp-lodging">
  <!-- wp:heading {"level":2,"className":"h2","fontSize":"3-x-large","textAlign":"center"} -->
  <h2 class="wp-block-heading h2 has-3-x-large-font-size has-text-align-center">Find Your Perfect Tahoe Stay</h2>
  <!-- /wp:heading -->
  
  <!-- wp:paragraph {"fontSize":"x-large","textAlign":"center"} -->
  <p class="has-x-large-font-size has-text-align-center">From luxury resorts to cozy cabins, discover accommodations that match your Tahoe adventure</p>
  <!-- /wp:paragraph -->
  
  <!-- wp:group {"className":"lodging-search","layout":{"type":"constrained"}} -->
  <div class="wp-block-group lodging-search">
    <!-- wp:html -->
    <label>
      <span>Check-in Date</span>
      <input type="date" placeholder="Select date" aria-label="Check-in date"/>
    </label>
    <!-- /wp:html -->
    
    <!-- wp:html -->
    <label>
      <span>Check-out Date</span>
      <input type="date" placeholder="Select date" aria-label="Check-out date"/>
    </label>
    <!-- /wp:html -->
    
    <!-- wp:html -->
    <label>
      <span>Guests</span>
      <select aria-label="Number of guests">
        <option value="1">1 Guest</option>
        <option value="2">2 Guests</option>
        <option value="3">3 Guests</option>
        <option value="4">4 Guests</option>
        <option value="5">5+ Guests</option>
      </select>
    </label>
    <!-- /wp:html -->
    
    <!-- wp:html -->
    <label>
      <span>Property Type</span>
      <select aria-label="Property type">
        <option value="all">All Types</option>
        <option value="hotel">Hotels</option>
        <option value="cabin">Cabins</option>
        <option value="vacation-rental">Vacation Rentals</option>
        <option value="resort">Resorts</option>
      </select>
    </label>
    <!-- /wp:html -->
    
    <!-- wp:buttons -->
    <div class="wp-block-buttons">
      <!-- wp:button {"backgroundColor":"primary","className":"search-btn"} -->
      <div class="wp-block-button search-btn">
        <a class="wp-block-button__link has-primary-background-color has-background wp-element-button">SEARCH LODGING</a>
      </div>
      <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->
  </div>
  <!-- /wp:group -->
  
  <!-- wp:group {"className":"grid lodging-cards","layout":{"type":"constrained"}} -->
  <div class="wp-block-group grid lodging-cards">
    <!-- wp:group {"className":"lodging-card"} -->
    <div class="wp-block-group lodging-card">
      <!-- wp:image -->
      <figure class="wp-block-image">
        <img src="/wp-content/themes/nlt-reskin-child/assets/img/lodging-1.jpg" alt="Luxury Resort"/>
      </figure>
      <!-- /wp:image -->
      
      <!-- wp:heading {"level":3,"fontSize":"large"} -->
      <h3 class="wp-block-heading has-large-font-size">Luxury Lakefront Resorts</h3>
      <!-- /wp:heading -->
      
      <!-- wp:paragraph -->
      <p>Experience world-class amenities with stunning lake views</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
    
    <!-- wp:group {"className":"lodging-card"} -->
    <div class="wp-block-group lodging-card">
      <!-- wp:image -->
      <figure class="wp-block-image">
        <img src="/wp-content/themes/nlt-reskin-child/assets/img/lodging-2.jpg" alt="Cozy Cabin"/>
      </figure>
      <!-- /wp:image -->
      
      <!-- wp:heading {"level":3,"fontSize":"large"} -->
      <h3 class="wp-block-heading has-large-font-size">Cozy Mountain Cabins</h3>
      <!-- /wp:heading -->
      
      <!-- wp:paragraph -->
      <p>Rustic charm meets modern comfort in the heart of nature</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
    
    <!-- wp:group {"className":"lodging-card"} -->
    <div class="wp-block-group lodging-card">
      <!-- wp:image -->
      <figure class="wp-block-image">
        <img src="/wp-content/themes/nlt-reskin-child/assets/img/lodging-3.jpg" alt="Vacation Rental"/>
      </figure>
      <!-- /wp:image -->
      
      <!-- wp:heading {"level":3,"fontSize":"large"} -->
      <h3 class="wp-block-heading has-large-font-size">Vacation Rentals</h3>
      <!-- /wp:heading -->
      
      <!-- wp:paragraph -->
      <p>Home away from home with all the space your group needs</p>
      <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</div>
<!-- /wp:group -->
