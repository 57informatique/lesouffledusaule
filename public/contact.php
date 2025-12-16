<?php
require __DIR__ . '/../app/core/autoload.php';
require __DIR__ . '/../app/core/functions.php';
site_head('Contact – Site vitrine exemple');
include __DIR__ . '/../master/modules/module_header_topbar.php';
?>
<section class="section">
  <div class="wrap-1200">
    <h1>Contact</h1>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc feugiat lectus non magna viverra, vel blandit mi faucibus.</p>
    <form method="post" action="#">
      <div>
        <label>Nom<br><input type="text" name="nom" required></label>
      </div>
      <div>
        <label>Email<br><input type="email" name="email" required></label>
      </div>
      <div>
        <label>Message<br><textarea name="message" rows="5" required></textarea></label>
      </div>
      <button type="submit" class="btn-primary">Envoyer</button>
    </form>
  </div>
</section>

<?php site_footer(); ?>
