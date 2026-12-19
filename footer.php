<?php
/**
 * The footer for our theme.
 */
?>
<footer class="site-footer">
  <div class="footer-branding">
  <div class="footer-logo-wrap">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="American Reiki Academy home"><img class="footer-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Alexandra_Savithri_Amba_logo.png' ); ?>" alt="American Reiki Academy logo" width="150" height="150" loading="lazy" decoding="async"></a>
  </div>

  <div class="whatsapp-btn-container">
  <a class="whatsapp-btn" href="https://www.whatsapp.com/channel/0029VbEK80rFHWq3dywT2t1C" target="_blank" rel="noopener noreferrer">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
      <path fill="#25D366" d="M12.04 2C6.58 2 2.14 6.44 2.13 11.9c0 1.75.46 3.46 1.33 4.97L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21h.01c5.46 0 9.9-4.44 9.9-9.9 0-2.64-1.03-5.13-2.9-7-1.87-1.87-4.36-2.9-7.01-2.93z"/>
      <path fill="#FFFFFF" d="M17.2 14.2c-.28-.14-1.66-.82-1.92-.91-.26-.1-.45-.14-.64.14-.19.28-.73.91-.9 1.1-.16.19-.33.21-.61.07-.28-.14-1.19-.44-2.27-1.4-.84-.75-1.41-1.68-1.57-1.96-.16-.28-.02-.43.12-.57.13-.12.28-.33.42-.49.14-.16.19-.28.28-.47.09-.19.05-.35-.02-.49-.07-.14-.64-1.54-.88-2.11-.23-.55-.47-.48-.64-.49l-.55-.01c-.19 0-.49.07-.75.35-.26.28-.99.97-.99 2.36 0 1.39 1.01 2.74 1.15 2.93.14.19 1.99 3.04 4.82 4.26.67.29 1.2.46 1.61.59.68.22 1.29.19 1.78.11.54-.08 1.66-.68 1.9-1.34.23-.66.23-1.22.16-1.34-.07-.12-.26-.19-.54-.33z"/>
    </svg>
    <span>Join Our WhatsApp Channel</span>
  </a>
  </div>
  </div>

  <div class="footer-navigation">
  <p class="footer-org"><span class="footer-org-name">American Reiki Academy</span> &middot; <span class="footer-org-name">Vedic Healing Center</span><br><br>Los Angeles, California &middot; Serving students worldwide</p>

  <div class="footer-links">
    <a href="mailto:hello@reikiacademy.org">Contact</a>
    <a href="<?php echo esc_url( ara_content_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>
    <a href="<?php echo esc_url( ara_content_url( 'terms-conditions' ) ); ?>">Terms</a>
  </div>

  <nav class="footer-socials" aria-label="Social media">
    <a class="social-icon" href="https://www.instagram.com/americanreikiacademy" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm0 2h10c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3zm11 1.5a1 1 0 100 2 1 1 0 000-2zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"/></svg>
    </a>
    <a class="social-icon" href="https://www.facebook.com/AmericanReikiMaster" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z"/></svg>
    </a>
    <a class="social-icon" href="https://www.youtube.com/@AlexandraJuliani" aria-label="YouTube" target="_blank" rel="noopener noreferrer">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M23.5 6.2a3 3 0 00-2.11-2.13C19.55 3.57 12 3.57 12 3.57s-7.55 0-9.39.5A3 3 0 00.5 6.2 31.2 31.2 0 000 12a31.2 31.2 0 00.61 5.8 3 3 0 002.11 2.13c1.84.5 9.39.5 9.39.5s7.55 0 9.39-.5a3 3 0 002.11-2.13A31.2 31.2 0 0024 12a31.2 31.2 0 00-.5-5.8zM9.55 15.57V8.43L15.82 12l-6.27 3.57z"/></svg>
    </a>
  </nav>
  </div>

  <p class="footer-disclaimer"><strong>Disclaimer:</strong> All healing services, spiritual teachings, classes, and practices offered through this website are intended to support personal and spiritual well-being. They are not a substitute for medical or psychological diagnosis, treatment, or professional care. No medical claims are made, and no specific outcomes are guaranteed. Please consult a qualified healthcare professional regarding any medical or psychological concerns.</p>

  <div class="footer-copyright"><p class="footer-copy">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Alexandra Savithri Amba, M.A. All rights reserved.</p></div>
</footer>
<button type="button" class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'alexandra' ); ?>" hidden>
  <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M12 5.24.9 12.3l1.5 1.5L11 9.2V19h2V9.2l4.6 4.6 1.5-1.5z"/></svg>
</button>
<?php wp_footer(); ?>
</body>
</html>
