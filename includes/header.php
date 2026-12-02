  <!-- Preloader (home only) -->
  <?php if ($page === 'home') { ?>
  <div class="loader" aria-hidden="true">
    <div class="loader-words">
      <span>Source</span><span>Make</span><span>Ship</span><span>Sell</span>
    </div>
    <div class="loader-count"><span class="loader-num">0</span>%</div>
    <div class="loader-bar"><i></i></div>
  </div>
  <?php } ?>

  <div class="grain" aria-hidden="true"></div>
  <div class="cursor" aria-hidden="true"><span class="cursor-label"></span></div>

  <header class="nav">
    <a href="/" class="nav-logo" aria-label="Arsalan Ahmed home">
      <img src="/assets/images/logo/aa05-wordmark-white.svg" alt="AA05" class="logo-img" width="500" height="100">
      <span class="logo-text">Arsalan Ahmed</span>
    </a>

    <nav class="nav-links" aria-label="Main">
      <a href="/" class="<?php echo $page === 'home' ? 'active' : ''; ?>">Home</a>
      <a href="/services" class="<?php echo $page === 'services' ? 'active' : ''; ?>">Services</a>
      <a href="/about" class="<?php echo $page === 'about' ? 'active' : ''; ?>">About</a>
      <a href="/contact" class="<?php echo $page === 'contact' ? 'active' : ''; ?>">Contact</a>
    </nav>

    <a href="/contact" class="nav-cta magnetic" data-cursor="Let's talk">Start a project</a>

    <button class="nav-burger" aria-label="Open menu" aria-expanded="false">
      <span></span><span></span>
    </button>
  </header>

  <div class="menu" aria-hidden="true">
    <nav class="menu-links">
      <a href="/"><span>Home</span></a>
      <a href="/services"><span>Services</span></a>
      <a href="/about"><span>About</span></a>
      <a href="/contact"><span>Contact</span></a>
    </nav>
    <a class="menu-mail" href="mailto:info@arsalanahmed.online">info@arsalanahmed.online</a>
  </div>

  <main id="smooth">
