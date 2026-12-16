<?php
$landingPage = $landingPage ?? 'home';
$isAboutPage = $landingPage === 'about';
?>
<header class="landing-header">
  <div class="landing-container landing-nav">
    <a class="brand landing-brand" href="index.php" aria-label="AMR Payroll home">
      <span class="brand-mark">A</span>
      <span><strong>AMR</strong><small>PAYROLL SYSTEM</small></span>
    </a>
    <nav class="landing-links" aria-label="Landing navigation">
      <a href="index.php"<?php echo $landingPage === 'home' ? ' class="is-active" aria-current="page"' : ''; ?>>Home</a>
      <a href="<?php echo $isAboutPage ? 'index.php#landing-modules' : '#landing-modules'; ?>">Modules</a>
      <a href="<?php echo $isAboutPage ? 'index.php#landing-cycle' : '#landing-cycle'; ?>">Payroll cycle</a>
      <a href="about.php"<?php echo $isAboutPage ? ' class="is-active" aria-current="page"' : ''; ?>>About us</a>
    </nav>
    <div class="landing-nav-actions">
      <button id="landing-quick-login" class="btn btn-sm" type="button" hidden>Quick login</button>
      <?php if ($isAboutPage): ?>
        <a class="btn btn-primary" href="index.php?auth=1">Sign in</a>
      <?php else: ?>
        <button id="landing-nav-cta" class="btn btn-primary" type="button">Sign in</button>
      <?php endif; ?>
    </div>
  </div>
</header>
