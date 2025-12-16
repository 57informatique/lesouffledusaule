<?php include __DIR__ . '/../../master/modules/mod_mobile_menu.php'; ?>

<?php if (!isset($site)) { $site = require __DIR__ . '/../../app/config_site.php'; } ?>
<footer class="site-footer">
  <div class="footer-top">
    <div class="wrap-1200 footer-grid">
      <div class="footer-col">
        <h3><?php echo htmlspecialchars($site['company_name']); ?></h3>
        <p><?php echo htmlspecialchars($site['tagline']); ?></p>
      </div>
      <div class="footer-col">
        <h3>Navigation</h3>
        <ul>
          <li><a href="/index.php">Accueil</a></li>
          <li><a href="/galerie.php">Galerie</a></li>
          <li><a href="/custom1.php">Services</a></li>
          <li><a href="/contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h3>Contact</h3>
        <p><?php echo htmlspecialchars($site['address_line1']); ?><br>
           <?php echo htmlspecialchars($site['postal_code'] . ' ' . $site['city']); ?></p>
        <p>Tél : <a href="tel:<?php echo preg_replace('/\s+/', '', $site['phone']); ?>"><?php echo htmlspecialchars($site['phone']); ?></a></p>
        <p>Mail : <a href="mailto:<?php echo htmlspecialchars($site['email']); ?>"><?php echo htmlspecialchars($site['email']); ?></a></p>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="wrap-1200 footer-bottom-inner">
      <span>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site['company_name']); ?> – Tous droits réservés.</span>
      <span class="footer-links">
        <a href="/mentions-legales.php">Mentions légales</a>
        <a href="/mentions-legales.php#cookies">Cookies</a>
        <a href="/mentions-legales.php#rgpd">Politique de confidentialité</a>
      </span>
    </div>
  </div>
</footer>
