<?php
$theme = require __DIR__ . '/app/config_theme.php';
$site  = require __DIR__ . '/app/config_site.php';
require __DIR__ . '/app/core/autoload.php';
require __DIR__ . '/app/core/functions.php';
site_head('Contact – Site vitrine exemple');
include __DIR__ . '/master/modules/mod_' . $theme['site_header'] . '.php';
?>
<section class="contact-section">
  <div class="wrap-1200">
    <div class="contact-card" data-anim="fade-up">
      <div class="contact-form-col">
        <h1>Contact <?php echo htmlspecialchars($site['company_name']); ?></h1>

        <form method="post" action="contact_submit.php">
          <div class="contact-form-row">
            <div class="contact-form-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="5" width="18" height="14" rx="2"></rect>
              <polyline points="3 7 12 13 21 7"></polyline>
            </svg></div>
            <div class="contact-form-field">
              <input type="text" name="nom" placeholder="Nom et prénom *" required>
            </div>
          </div>

          <div class="contact-form-row">
            <div class="contact-form-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
  <path d="M3 9l9-7 9 7"></path>
  <path d="M9 22V12h6v10"></path>
</svg>
</div>
            <div class="contact-form-field">
              <input type="text" name="adresse" placeholder="Adresse">
            </div>
          </div>

          <div class="contact-form-row">
            <div class="contact-form-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
  <rect x="3" y="5" width="18" height="14" rx="2"></rect>
  <line x1="3" y1="10" x2="21" y2="10"></line>
</svg>
</div>
            <div class="contact-form-field">
              <input type="text" name="code_postal" placeholder="Code postal">
            </div>
          </div>

          <div class="contact-form-row">
            <div class="contact-form-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
  <path d="M3 21V8l6-3v16"></path>
  <path d="M15 21V3l6 6v12"></path>
</svg>
</div>
            <div class="contact-form-field">
              <input type="text" name="ville" placeholder="Ville">
            </div>
          </div>

          <div class="contact-form-row">
            <div class="contact-form-icon"> <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M22 16.92V21a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3 5.18 2 2 0 0 1 5 3h4.09a1 1 0 0 1 1 .75l1.35 5a1 1 0 0 1-.3 1L9.91 12.7a16 16 0 0 0 7.39 7.39l2-1.27a1 1 0 0 1 1 .05z"></path>
    </svg></div>
            <div class="contact-form-field">
              <input type="text" name="telephone" placeholder="Numéro de téléphone *" required>
            </div>
          </div>

          <div class="contact-form-row">
            <div class="contact-form-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="5" width="18" height="14" rx="2"></rect>
              <polyline points="3 7 12 13 21 7"></polyline>
            </svg></div>
            <div class="contact-form-field">
              <input type="email" name="email" placeholder="Adresse mail *" required>
            </div>
          </div>

          <div class="contact-form-row">
            <div class="contact-form-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
  <path d="M3 21V8l6-3v16"></path>
  <path d="M15 21V3l6 6v12"></path>
</svg>
</div>
            <div class="contact-form-field">
              <textarea name="message" placeholder="Votre demande *" required></textarea>
            </div>
          </div>

          <div class="contact-form-bottom">
            <label>
              <input type="checkbox" name="rgpd" required>
              <span>
                En soumettant ce formulaire, j'accepte que les informations saisies soient exploitées dans le cadre de la demande de devis / d'informations et de la relation commerciale qui peut en découler.
              </span>
            </label>

            <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars($site['recaptcha_sitekey']); ?>"></div>

            <div class="contact-submit">
              <button type="submit">Envoyer</button>
            </div>

            <p style="margin-top:8px;text-align:center;">Merci de remplir les champs obligatoires *</p>
          </div>
        </form>
      </div>

      <div class="contact-info-col">
        <div style="text-align:center;">
          <div class="contact-avatar">
            <img src="<?php echo htmlspecialchars($site['contact_photo']); ?>" alt="Photo contact">
          </div>
          <div class="contact-company"><?php echo htmlspecialchars($site['company_name']); ?></div>
          <div class="contact-address">
            <?php echo htmlspecialchars($site['address_line1']); ?><br>
            <?php echo htmlspecialchars($site['postal_code'] . ' ' . $site['city']); ?>
          </div>
          <div class="contact-phone">☎ <?php echo htmlspecialchars($site['phone']); ?></div>
          <div class="contact-email">✉ <a href="mailto:<?php echo htmlspecialchars($site['email']); ?>"><?php echo htmlspecialchars($site['email']); ?></a></div>
        </div>

        <div>
          <div class="contact-links">
            <a href="/mentions-legales.php">Mentions légales</a>
            <a href="/mentions-legales.php#cookies">Cookies</a>
            <a href="/mentions-legales.php#rgpd">Politique de confidentialité</a>
          </div>
          <div class="contact-rgpd-note">
            * Pour connaître et exercer vos droits, notamment de retrait de votre consentement à l'utilisation des données collectées par ce formulaire, veuillez consulter notre politique de confidentialité.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php site_footer($site); ?>
