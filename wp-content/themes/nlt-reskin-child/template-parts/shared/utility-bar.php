<?php
/**
 * Utility bar (quick nav for reskinned templates)
 */
?>
<nav class="hp-utility" aria-label="Quick navigation">
  <div class="wrap hp-utility__row">
    <a class="util" href="<?php echo esc_url( home_url('/lodging') ); ?>">🏨 <span>Lodging</span></a>
    <a class="util" href="<?php echo esc_url( home_url('/things-to-do') ); ?>">🎒 <span>Things to Do</span></a>
    <a class="util" href="<?php echo esc_url( home_url('/events') ); ?>">📅 <span>Events</span></a>
    <a class="util" href="<?php echo esc_url( home_url('/travel-info') ); ?>">🚌 <span>Travel Info</span></a>
    <a class="util" href="<?php echo esc_url( home_url('/map') ); ?>">🗺️ <span>Map</span></a>
    <a class="util" href="<?php echo esc_url( home_url('/deals') ); ?>">💫 <span>Deals</span></a>
  </div>
</nav>


