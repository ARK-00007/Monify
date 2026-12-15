<style>
  /* Monifyy Unified Header & Slide-Out Menu */
  .site-header {
    height: 48px;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 0 18px;
    position: sticky;
    top: 0;
    z-index: 100;
    background: #ffffff;
    border-bottom: 1px solid #e0efe5;
    font-family: Arial, Helvetica, sans-serif;
  }

  .menu-button {
    width: 27px;
    padding: 0;
    border: 0;
    background: none;
    display: grid;
    gap: 4px;
    cursor: pointer;
  }

  .menu-button span {
    width: 24px;
    height: 2px;
    background: #111111;
    display: block;
  }

  .site-header .brand {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #208b25;
    font-size: 20px;
    font-weight: bold;
    text-decoration: none;
    letter-spacing: normal;
  }

  .site-header .brand img {
    width: 28px;
    height: 28px;
    object-fit: contain;
    border-radius: 50%;
  }

  .header-nav-links {
    margin-left: auto;
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .header-nav-links a.nav-item {
    color: #171b19;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
  }

  .header-nav-links a.nav-item:hover {
    color: #078f37;
  }

  .account-nav {
    display: flex;
    gap: 10px;
    margin-left: 8px;
  }

  .account-nav a {
    min-width: 92px;
    padding: 5px 15px;
    border-radius: 20px;
    background: #e5e5e5;
    color: #078f37;
    font-size: 12px;
    font-weight: bold;
    text-align: center;
    text-decoration: none;
    text-transform: uppercase;
  }

  .account-nav a:last-child {
    background: #078e39;
    color: #ffffff;
  }

  body.menu-open {
    overflow: hidden;
  }

  .menu-backdrop {
    position: fixed;
    inset: 0;
    z-index: 999;
    background: rgba(0, 0, 0, 0.35);
    font-family: Arial, Helvetica, sans-serif;
  }

  .menu-backdrop[hidden] {
    display: none;
  }

  .menu-panel {
    position: absolute;
    top: 0;
    bottom: 0;
    left: 0;
    width: min(300px, 85%);
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow-y: auto;
    border-right: 2px solid #111111;
    border-radius: 0 20px 20px 0;
    background: #ffffff;
    box-shadow: 4px 0 14px rgba(0, 0, 0, 0.15);
  }

  .menu-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 16px;
    border-bottom: 1.5px solid #cccccc;
  }

  .menu-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 24px;
    font-weight: bold;
    text-decoration: none;
    background: linear-gradient(to right, #1b9aaa, #38b000);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .menu-brand img {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
  }

  .menu-close {
    border: 0;
    background: transparent;
    color: #111111;
    font-size: 26px;
    font-weight: bold;
    line-height: 1;
    cursor: pointer;
  }

  .menu-links {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 20px;
    margin-bottom: auto;
  }

  .menu-links a {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 14px;
    border-radius: 12px;
    color: #111111;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.25;
    text-decoration: none;
    transition: background-color 0.2s;
  }

  .menu-links a:hover {
    background-color: #e6f9ea;
    color: #138a36;
  }

  .menu-icon {
    flex: 0 0 28px;
    font-size: 20px;
    line-height: 1;
    text-align: center;
  }

  .user-card {
    border: 2px solid #1b5e3a;
    border-radius: 14px;
    padding: 14px;
    text-align: center;
    background-color: #f6fcf8;
    margin-top: 20px;
  }

  .user-name {
    margin: 0 0 4px;
    font-size: 18px;
    font-weight: bold;
    color: #111111;
  }

  .logout-button {
    font-size: 15px;
    font-weight: bold;
    color: #1b5e3a;
    text-decoration: none;
  }

  .logout-button:hover {
    text-decoration: underline;
  }

  @media (max-width: 760px) {
    .header-nav-links { display: none; }
    .account-nav { margin-left: auto; gap: 6px; }
    .account-nav a { min-width: 0; padding: 5px 10px; font-size: 11px; }
  }
</style>

<header class="site-header" id="home">
  <button class="menu-button" type="button" aria-label="Open menu"
          aria-controls="site-menu" aria-expanded="false">
    <span></span><span></span><span></span>
  </button>

  <a class="brand" href="index.html">
    <img src="images/monify_logo.jpg" alt="Monifyy logo">
    <strong>Monifyy</strong>
  </a>

  <div class="header-nav-links">
    <a class="nav-item" href="index.html">Home</a>
    <a class="nav-item" href="articles.php">Articles</a>
    <a class="nav-item" href="gov_insights.php">Gov Insights</a>
  </div>

  <nav class="account-nav" id="navAuthButtons">
    <a href="log_in.html">Log In</a>
    <a href="sign_up.html">Sign Up</a>
  </nav>
</header>

<div class="menu-backdrop" hidden>
  <aside class="menu-panel" id="site-menu" role="dialog"
         aria-modal="true" aria-label="Main menu">
    <div class="menu-header">
      <a class="menu-brand" href="index.html">
        <img src="images/monify_logo.jpg" alt="">
        <strong>Monifyy</strong>
      </a>
      <button class="menu-close" type="button" aria-label="Close menu">&times;</button>
    </div>

    <nav class="menu-links" aria-label="Main navigation">
      <a href="index.html">
        <span class="menu-icon">&#127968;</span>
        <span>Home</span>
      </a>
      <a href="Financial_overview.html">
        <span class="menu-icon">&#128202;</span>
        <span>Financial Overview</span>
      </a>
      <a href="add_expense.html">
        <span class="menu-icon">&#128179;</span>
        <span>Add Expense</span>
      </a>
      <a href="articles.php">
        <span class="menu-icon">&#128240;</span>
        <span>Articles &amp; Guides</span>
      </a>
      <a href="gov_insights.php">
        <span class="menu-icon">&#127963;</span>
        <span>Government Budget &amp; Policy</span>
      </a>
    </nav>

    <div class="user-card">
      <p class="user-name" id="userProfileName">Guest User</p>
      <a class="logout-button" href="log_in.html">Log Out &gt;</a>
    </div>
  </aside>
</div>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const menuToggle = document.querySelector(".menu-button");
    const menuBackdrop = document.querySelector(".menu-backdrop");
    const menuClose = document.querySelector(".menu-close");

    function setMenuOpen(isOpen) {
      if (!menuBackdrop) return;
      menuBackdrop.hidden = !isOpen;
      if (menuToggle) menuToggle.setAttribute("aria-expanded", String(isOpen));
      document.body.classList.toggle("menu-open", isOpen);
    }

    if (menuToggle) menuToggle.addEventListener("click", () => setMenuOpen(true));
    if (menuClose) menuClose.addEventListener("click", () => setMenuOpen(false));
    if (menuBackdrop) {
      menuBackdrop.addEventListener("click", (e) => {
        if (e.target === menuBackdrop) setMenuOpen(false);
      });
      menuBackdrop.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => setMenuOpen(false));
      });
    }
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && menuBackdrop && !menuBackdrop.hidden) {
        setMenuOpen(false);
      }
    });
  });
</script>