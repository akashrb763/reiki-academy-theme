  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col footer-about">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo">
            <?php bloginfo( 'name' ); ?><span><?php bloginfo( 'description' ); ?></span>
          </a>
          <p><?php esc_html_e( 'A premium institute dedicated to traditional Reiki education and authentic Indian spiritual philosophies. Led by Alexandra, under the guidance of traditional Vedic lineages.', 'reiki-academy' ); ?></p>
        </div>
        <div class="footer-col">
          <h3><?php esc_html_e( 'Offerings', 'reiki-academy' ); ?></h3>
          <ul>
            <li><a href="<?php echo esc_url( home_url( '/private-sessions' ) ); ?>"><?php esc_html_e( 'Private Sessions', 'reiki-academy' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/learn-reiki' ) ); ?>"><?php esc_html_e( 'Learn Reiki', 'reiki-academy' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/learn-vedic-healing' ) ); ?>"><?php esc_html_e( 'Learn Vedic Healing', 'reiki-academy' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/meditation-sacred-sound' ) ); ?>"><?php esc_html_e( 'Meditation & Sacred Sound', 'reiki-academy' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/pilgrimages' ) ); ?>"><?php esc_html_e( 'Pilgrimages', 'reiki-academy' ); ?></a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h3><?php esc_html_e( 'Resources', 'reiki-academy' ); ?></h3>
          <ul>
            <li><a href="<?php echo esc_url( home_url( '/podcast' ) ); ?>"><?php esc_html_e( 'Podcast', 'reiki-academy' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'About Alexandra', 'reiki-academy' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact & Book', 'reiki-academy' ); ?></a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h3><?php esc_html_e( 'Contact', 'reiki-academy' ); ?></h3>
          <p style="opacity: 0.8; font-weight: 300;">info@reikiacademy.com<br>Rishikesh, India & Remote Globally</p>
          <p style="margin-top: 1.5rem; opacity: 0.8; font-weight: 300;"><?php esc_html_e( 'Connect with peace.', 'reiki-academy' ); ?></p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All Rights Reserved. Developed by', 'reiki-academy' ); ?> <a href="https://moxfold.com" target="_blank" style="color: var(--color-gold-temple); font-weight: 500;">moxfold</a>.</p>
        <p><a href="#"><?php esc_html_e( 'Privacy Policy', 'reiki-academy' ); ?></a> | <a href="#"><?php esc_html_e( 'Terms of Service', 'reiki-academy' ); ?></a></p>
      </div>
    </div>
  </footer>

  <!-- Booking Collapsible Drawer -->
  <div class="booking-drawer-overlay" id="bookingDrawerOverlay"></div>
  <div class="booking-drawer" id="bookingDrawer">
    <button class="booking-drawer-close" id="bookingDrawerClose" aria-label="<?php esc_attr_e( 'Close Booking Drawer', 'reiki-academy' ); ?>">&times;</button>
    <div class="booking-drawer-content">
      <h3><?php esc_html_e( 'Book a Session', 'reiki-academy' ); ?></h3>
      <p><?php esc_html_e( 'Enter your information below to request an alignment call or healing session with Alexandra.', 'reiki-academy' ); ?></p>
      
      <form class="booking-drawer-form" id="bookingDrawerForm">
        <div class="form-group">
          <label class="form-label" for="book-name"><?php esc_html_e( 'Your Name', 'reiki-academy' ); ?></label>
          <input type="text" id="book-name" class="form-input" required>
        </div>
        
        <div class="form-group">
          <label class="form-label" for="book-phone"><?php esc_html_e( 'Phone Number', 'reiki-academy' ); ?></label>
          <input type="tel" id="book-phone" class="form-input" required>
        </div>
        
        <div class="form-group">
          <label class="form-label" for="book-email"><?php esc_html_e( 'Email Address', 'reiki-academy' ); ?></label>
          <input type="email" id="book-email" class="form-input" required>
        </div>
        
        <div class="form-group">
          <label class="form-label" for="book-date"><?php esc_html_e( 'Preferred Date', 'reiki-academy' ); ?></label>
          <input type="date" id="book-date" class="form-input" required>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem;"><?php esc_html_e( 'Send Booking Request', 'reiki-academy' ); ?></button>
      </form>

      <div class="booking-drawer-success" id="bookingDrawerSuccess" style="display: none; text-align: center; padding: 3rem 1rem;">
        <span style="font-size: 3.5rem; color: var(--color-forest); display: block; margin-bottom: 1rem;">✦</span>
        <h4 style="font-size: 1.8rem; margin-bottom: 0.5rem;"><?php esc_html_e( 'Thank You', 'reiki-academy' ); ?></h4>
        <p style="font-size: 1rem; color: var(--color-charcoal); font-weight: 300;"><?php esc_html_e( 'We will contact you.', 'reiki-academy' ); ?></p>
      </div>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>
