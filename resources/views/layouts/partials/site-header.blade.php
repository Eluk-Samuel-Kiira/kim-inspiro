<style>
  /* ===== HEADER & BRAND LOCKUP ===== */
  header.site-header {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 5vw;
    color: var(--plum-deep);
    transition: background .35s ease, color .35s ease, box-shadow .35s ease, padding .35s ease;
  }

  .brand-lockup {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
  }

  .brand-lockup .logo-mark {
    height: 72px;
    width: auto;
    display: block;
    transition: height .35s ease, filter .35s ease;
  }

  .brand-lockup .logo-c { display: block; }
  .brand-lockup .logo-w { display: none; }

.brand-lockup .brand-word {
  font-family: var(--brand);
  font-style: italic;
  font-weight: 700;
  /* Match visual cap-height of a 72px logo */
  font-size: clamp(38px, 4.4vw, 62px);
  line-height: 0.95;
  color: var(--plum);
  white-space: nowrap;
  transition: color .35s ease;
}

  header.site-header.scrolled:not(.dark) {
    background: rgba(251, 245, 249, .88);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px -18px rgba(42, 15, 39, .45);
    padding: 12px 5vw;
  }
  header.site-header.scrolled:not(.dark) .brand-lockup .logo-mark {
    height: 56px;
  }
  header.site-header.scrolled:not(.dark) .brand-lockup .brand-word {
    font-size: clamp(30px, 3.4vw, 48px);
  }

  header.site-header.dark .brand-lockup .logo-mark {
    height: 56px;                   /* match the scrolled logo size */
  }

  header.site-header.dark .brand-word {
    font-size: clamp(30px, 3.4vw, 48px);  /* match the scrolled word size */
    color: #fff !important;
  }

  header.site-header.dark {
    background: var(--plum-deep) !important;
    color: #fff !important;
    box-shadow: 0 10px 30px -18px rgba(0, 0, 0, .7);
    padding: 18px 5vw;
  }
  header.site-header.dark .logo-c { display: none; }
  header.site-header.dark .logo-w { display: block; filter: brightness(0) invert(1); }
  header.site-header.dark .brand-word { color: #fff !important; }
  header.site-header.dark .desktop-nav a { color: #fff; }
  header.site-header.dark .mobile-menu-btn span { background: #fff; }

  .desktop-nav {
    display: flex;
    gap: 28px;
    font-size: 13px;
    letter-spacing: .16em;
    text-transform: uppercase;
    align-items: center;
  }
  .desktop-nav a { position: relative; color: inherit; text-decoration: none; }
  .desktop-nav a::after {
    content: "";
    position: absolute;
    left: 0; bottom: -6px;
    width: 0; height: 2px;
    background: var(--berry);
    transition: width .35s ease;
  }
  .desktop-nav a:hover::after { width: 100%; }
  header.site-header.dark .desktop-nav a::after { background: var(--blush); }

  .mobile-menu-btn {
    display: none;
    background: transparent;
    border: 0;
    padding: 8px;
    cursor: pointer;
    flex-direction: column;
    gap: 5px;
    z-index: 110;
  }
  .mobile-menu-btn span {
    display: block;
    width: 26px; height: 2px;
    background: currentColor;
    transition: transform .3s ease, opacity .3s ease;
  }

  .mobile-backdrop {
    position: fixed; inset: 0;
    background: rgba(42, 15, 39, .55);
    backdrop-filter: blur(4px);
    opacity: 0; visibility: hidden;
    transition: opacity .35s ease, visibility .35s ease;
    z-index: 120;
  }
  .mobile-backdrop.open { opacity: 1; visibility: visible; }

  .mobile-sidebar {
    position: fixed;
    top: 0; right: 0; bottom: 0;
    width: min(82vw, 340px);
    background: var(--paper);
    color: var(--plum-deep);
    z-index: 130;
    transform: translateX(100%);
    transition: transform .38s cubic-bezier(.2, .7, .2, 1);
    display: flex;
    flex-direction: column;
    padding: 24px 26px 32px;
    box-shadow: -20px 0 50px rgba(42, 15, 39, .25);
  }
  .mobile-sidebar.open { transform: translateX(0); }

  .mobile-sidebar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 22px;
    border-bottom: 1px solid rgba(92, 34, 84, .15);
  }
  .mobile-sidebar-header .logo-mark { height: 54px; }
  .mobile-sidebar-header .brand-word { font-size: 24px; }

  .mobile-close-btn {
    background: transparent; border: 0;
    font-size: 34px; line-height: 1;
    color: var(--plum); cursor: pointer;
    padding: 4px 8px;
  }

  .mobile-nav {
    display: flex; flex-direction: column;
    gap: 6px; padding: 26px 0; flex: 1;
  }
  .mobile-nav-link {
    padding: 14px 10px;
    font-size: 13px; letter-spacing: .18em;
    text-transform: uppercase; font-weight: 500;
    color: var(--plum-deep);
    border-bottom: 1px solid rgba(92, 34, 84, .08);
    transition: color .25s ease, padding-left .25s ease;
  }
  .mobile-nav-link:hover { color: var(--berry); padding-left: 16px; }

  .mobile-sidebar-footer { padding-top: 16px; }

  @media (max-width: 860px) {
    header.site-header { padding: 12px 5vw; }
    .desktop-nav { display: none; }
    .mobile-menu-btn { display: flex; }
    .brand-lockup .logo-mark { height: 56px; }
    .brand-lockup .brand-word { font-size: 26px; }
  }
</style>

<header id="hdr" class="site-header">
  <a href="{{ url('/') }}" class="brand-lockup" aria-label="Kim Inspirations">
    <img class="logo-mark logo-c" src="{{ asset('assets/logo.png') }}" alt="Kim Inspirations Logo">
    <img class="logo-mark logo-w" src="{{ asset('assets/logo.png') }}" alt="Kim Inspirations Logo">
    <span class="brand-word">Kim Inspirations</span>
  </a>

  <nav class="desktop-nav">
    <a href="{{ url('/#story') }}">Story</a>
    <a href="{{ url('/#services') }}">Services</a>
    <a href="{{ url('/#team') }}">Team</a>
    <a href="{{ url('/#voices') }}">Voices</a>
    <a href="{{ route('blog.index') }}">Blog</a>
    <a href="{{ url('/#contact') }}">Contact</a>
  </nav>

  <button type="button" class="mobile-menu-btn" id="openMobileMenu" aria-label="Open Menu" aria-expanded="false">
    <span></span>
    <span></span>
    <span></span>
  </button>
</header>

<div class="mobile-backdrop" id="mobileBackdrop"></div>
<aside class="mobile-sidebar" id="mobileSidebar" aria-hidden="true">
  <div class="mobile-sidebar-header">
    <a href="{{ url('/') }}" class="brand-lockup">
      <img class="logo-mark logo-c" src="{{ asset('assets/logo.png') }}" alt="Kim Inspirations">
      <span class="brand-word">Kim Inspirations</span>
    </a>
    <button type="button" class="mobile-close-btn" id="closeMobileMenu" aria-label="Close Menu">&times;</button>
  </div>

  <nav class="mobile-nav">
    <a href="{{ url('/#story') }}" class="mobile-nav-link">Story</a>
    <a href="{{ url('/#services') }}" class="mobile-nav-link">Services</a>
    <a href="{{ url('/#team') }}" class="mobile-nav-link">Team</a>
    <a href="{{ url('/#voices') }}" class="mobile-nav-link">Voices</a>
    <a href="{{ route('blog.index') }}" class="mobile-nav-link">Blog</a>
    <a href="{{ url('/#contact') }}" class="mobile-nav-link">Contact</a>
  </nav>

  <div class="mobile-sidebar-footer">
    <a href="tel:+256751805111" class="btn solid mag w-100 text-center">Book / Call Us</a>
  </div>
</aside>

<script>
  (function initMobileMenu() {
    const openBtn = document.getElementById('openMobileMenu');
    const closeBtn = document.getElementById('closeMobileMenu');
    const sidebar = document.getElementById('mobileSidebar');
    const backdrop = document.getElementById('mobileBackdrop');
    if (!openBtn || !sidebar || !backdrop) return;

    const openMenu = () => {
      sidebar.classList.add('open');
      backdrop.classList.add('open');
      sidebar.setAttribute('aria-hidden', 'false');
      openBtn.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    };

    const closeMenu = () => {
      sidebar.classList.remove('open');
      backdrop.classList.remove('open');
      sidebar.setAttribute('aria-hidden', 'true');
      openBtn.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    };

    openBtn.addEventListener('click', openMenu);
    closeBtn?.addEventListener('click', closeMenu);
    backdrop.addEventListener('click', closeMenu);
    sidebar.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));

    addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && sidebar.classList.contains('open')) closeMenu();
    });
  })();
</script>