<?php
$theme = require __DIR__ . '/app/config_theme.php';
$site  = require __DIR__ . '/app/config_site.php';
require __DIR__ . '/app/core/autoload.php';
require __DIR__ . '/app/core/functions.php';
site_head('Mentions légales & RGPD');
include __DIR__ . '/master/modules/mod_' . $theme['site_header'] . '.php';
?>
<section class="section">
  <div class="wrap-1200">
    <h1>Mentions légales</h1>

    <h2>Éditeur du site</h2>
    <p>Raison sociale : <?php echo htmlspecialchars($site['company_name']); ?><br>
       Adresse : <?php echo htmlspecialchars($site['address_line1']); ?>, <?php echo htmlspecialchars($site['postal_code'] . ' ' . $site['city']); ?>, <?php echo htmlspecialchars($site['country']); ?><br>
       Email : <?php echo htmlspecialchars($site['email']); ?></p>

    <h2>Hébergement</h2>
    <p>Hébergeur : OVHcloud<br>
       Adresse : 2 rue Kellermann, 59100 Roubaix, France<br>
       Site web : https://www.ovhcloud.com</p>

    <h2>Propriété intellectuelle</h2>
    <p>L'ensemble des éléments présents sur ce site (textes, images, graphismes, logo, icônes, etc.) est protégé par le droit de la propriété intellectuelle. Toute reproduction, représentation, modification, publication, adaptation de tout ou partie des éléments du site est interdite, sauf autorisation écrite préalable.</p>

    <h2 id="rgpd">Données personnelles (RGPD)</h2>
    <p>Les informations collectées via les formulaires de ce site (nom, prénom, adresse e-mail, message, etc.) sont enregistrées dans un fichier informatisé par l'éditeur du site afin de répondre aux demandes des utilisateurs et assurer le suivi commercial.</p>
    <p>Les données sont conservées pour une durée maximale de 3 ans à compter du dernier contact et ne sont pas transmises à des tiers, sauf obligation légale.</p>

    <h3>Base légale du traitement</h3>
    <p>Les traitements de données sont fondés sur l'intérêt légitime de l'éditeur et/ou sur le consentement de l'utilisateur lorsque celui-ci est requis.</p>

    <h3>Vos droits</h3>
    <p>Conformément au RGPD et à la loi Informatique et Libertés modifiée, vous disposez des droits suivants :</p>
    <ul>
      <li>Droit d'accès, de rectification et de suppression de vos données,</li>
      <li>Droit d'opposition et de limitation du traitement,</li>
      <li>Droit à la portabilité de vos données,</li>
      <li>Droit de retirer votre consentement à tout moment.</li>
    </ul>
    <p>Pour exercer ces droits, vous pouvez contacter l'éditeur du site à l'adresse e-mail indiquée ci-dessus. Vous disposez également du droit d'introduire une réclamation auprès de la CNIL (www.cnil.fr).</p>

    <h2 id="cookies">Cookies et traceurs</h2>
    <p>Ce site peut utiliser des cookies nécessaires à son bon fonctionnement (session, préférences) ainsi que, le cas échéant, des cookies de mesure d'audience anonymisés. Lors de votre première visite, un bandeau d'information vous permet d'accepter ou de refuser les cookies soumis au consentement.</p>

    <h2>Limitation de responsabilité</h2>
    <p>L'éditeur ne pourra être tenu responsable des dommages directs ou indirects causés au matériel de l'utilisateur lors de l'accès au site, résultant soit de l'utilisation d'un matériel ne répondant pas aux spécifications techniques, soit de l'apparition d'un bug ou d'une incompatibilité.</p>
  </div>
</section>

<?php site_footer($site); ?>
