<header class="site-header header-topbar">
  <div class="wrap-1200">
    <div class="header-inner">
      <div class="logo">
        <?php echo htmlspecialchars($site['company_name'] ?? 'Mon Site'); ?>
      </div>
      <nav class="main-nav">
        <?php if (!empty($site['menu']) && is_array($site['menu'])): ?>
          <?php foreach ($site['menu'] as $item): ?>
            <?php
              if (!empty($item['show_desktop']) === false) { continue; }
              $href = $item['url'] ?? '#';
            ?>
            <a href="<?php echo htmlspecialchars($href); ?>">
              <?php echo htmlspecialchars($item['label']); ?>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </nav>
    </div>
  </div>
</header>
