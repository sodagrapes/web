<?php
session_start();
require_once 'connect.php';

// Optional: check login
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Baewear Store</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <style>
  :root{
    --hero-image:url("https://images.unsplash.com/photo-1520975954732-35dd222996f2?q=80&w=1600&auto=format&fit=crop");
    --bg-top:#ededed;--bg-bottom:#ededed;
    --ink:#2b2b2b;--muted:#8c8c8c;
    --pill:#f0f0f0; --pill-text:#000;
    --swap-speed:220ms;
  }
/* ---------------- GLOBAL RESET ---------------- */
* { box-sizing: border-box; }

html, body { height: 100%; }

body {
  margin: 0;
  font-family: Inter, system-ui, Arial;
  color: var(--ink);
}

/* ---------------- BACKGROUND ---------------- */
.site-bg {
  position: fixed;
  inset: 0;
  z-index: -1;
  background: linear-gradient(180deg, var(--bg-top), var(--bg-bottom));
}

/* ---------------- HEADER ---------------- */
.site-header {
  position: sticky;
  top: 0;
  z-index: 100;
  backdrop-filter: blur(6px);
}

.header-inner {
  max-width: 1280px;
  margin: 0 auto;
  padding: 12px 20px 6px;
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  gap: 16px;
  align-items: center;
}

/* ---------------- SEARCH ---------------- */
.search {
  display: flex;
  align-items: center;
  gap: 8px;
  max-width: 320px;
  width: 100%;
}

.search input {
  width: 100%;
  border: 0;
  border-bottom: 1px solid rgba(0, 0, 0, .18);
  background: transparent;
  color: var(--ink);
  padding: 6px 0;
  font-size: 14px;
  outline: none;
}

.search input::placeholder { color: var(--muted); }

/* ---------------- BRAND & ACTIONS ---------------- */
.brand-and-nav {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
}

.brand {
  margin: 0;
  font-size: 36px;
  letter-spacing: .5px;
  font-weight: 600;
  color: #5a5a5a;
}

.actions {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

.icon-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: 1px solid rgba(0, 0, 0, .12);
  background: transparent;
  color: #5a5a5a;
  display: grid;
  place-items: center;
  cursor: pointer;
}

/* ---------------- NAVIGATION ---------------- */
.main-nav {
  position: relative;
  display: flex;
  gap: 26px;
  font-size: 14px;
  align-items: center;
}

.nav-link {
  background: transparent;
  border: 0;
  padding: 0;
  margin: 0;
  font: inherit;
  cursor: pointer;
  color: #6c6c6c;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  text-transform: lowercase;
}

.nav-link:hover { color: #222; }

.caret {
  transition: transform .18s ease;
  transform-origin: 50% 45%;
}

.nav-link[aria-expanded="true"] .caret { transform: rotate(180deg); }

.nav-menu {
  position: absolute;
  top: calc(100% + 10px);
  transform: translateX(-50%);
  min-width: 240px;
  padding: 12px 16px;
  border-radius: 8px;
  background: #0f0f10;
  color: #fff;
  box-shadow: 0 18px 60px rgba(0, 0, 0, .35);
  z-index: 300;
}

.menu-inner {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.menu-inner a {
  color: #eaeaea;
  text-decoration: none;
  font-size: 14px;
  line-height: 1.25;
}

.menu-inner a:hover {
  color: #fff;
  text-decoration: underline;
}

.nav-menu[hidden] { display: none; }

/* ---------------- HERO SECTION ---------------- */
.hero-full {
  position: relative;
  width: 100%;
  height: 100vh;
  min-height: 520px;
  overflow: hidden;
}

.hero-media {
  position: absolute;
  inset: 0;
  background-image: var(--hero-image);
  background-size: cover;
  background-position: center;
}

.hero-gradient {
  position: absolute;
  inset: 0;
  background: linear-gradient(to bottom, rgba(0, 0, 0, .25), transparent 55%);
}

/* ---------------- CONTENT ---------------- */
.content {
  max-width: 1280px;
  margin: 0 auto 120px;
  padding: 0 20px;
}

.arrivals { padding: 60px 0 40px; }

.crumbs {
  color: #444;
  font-family: "Space Mono", monospace;
  font-size: 14px;
  margin: 0 0 36px 6px;
}

.crumbs a {
  color: #222;
  text-decoration: underline;
  text-underline-offset: 2px;
}

.crumbs span {
  opacity: .85;
  margin: 0 8px;
}

/* ---------------- PRODUCT GRID ---------------- */
.grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 80px 60px;
  align-items: start;
}

.item { text-align: center; }

.photo {
  position: relative;
  width: 85%;
  aspect-ratio: 1 / 1.3;
  border-radius: 10px;
  overflow: hidden;
  cursor: pointer;
}

.photo::before, .photo::after {
  content: "";
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  transition: opacity var(--swap-speed) ease;
}

.photo::before {
  background-image: var(--back-image, url('front.jpg'));
  opacity: 1;
}

.photo::after {
  background-image: var(--front-image, url('back.jpg'));
  opacity: 0;
}

.photo:hover::after { opacity: 1; }

/* ---------------- PRODUCT META ---------------- */
.meta {
  margin-top: 18px;
  text-align: center;
  color: #111;
  font-family: "Space Mono", monospace;
}

.pill {
  display: inline-block;
  background: var(--pill);
  color: var(--pill-text);
  padding: 6px 12px;
  border-radius: 999px;
  font-size: 12px;
  letter-spacing: .08em;
  text-transform: lowercase;
  margin-bottom: 14px;
}

.name {
  margin: 0 0 8px;
  font-weight: 400;
  font-size: 16px;
  letter-spacing: .04em;
  text-transform: lowercase;
  color: #000;
}

.price {
  font-size: 14px;
  color: #555;
}

/* ---------------- RESPONSIVE ---------------- */
@media (max-width: 1200px) {
  .grid { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 900px) {
  .grid { grid-template-columns: repeat(2, 1fr); }
  .brand { font-size: 32px; }
}

@media (max-width: 560px) {
  .grid { grid-template-columns: 1fr; }
  .photo { width: 90%; }
  .brand { font-size: 28px; }
}
  </style>
</head>
<body>
  <div class="site-bg" aria-hidden="true"></div>

  <header class="site-header">
    <div class="header-inner">
      <form class="search" onsubmit="return false;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" placeholder="search our store" />
      </form>

      <div class="brand-and-nav">
        <h1 class="brand">baewear</h1>

        <nav class="main-nav" id="mainNav">
          <a class="nav-link" href="sale.php">sale</a>
          <a class="nav-link" href="about.php">about us</a>

          <button class="nav-link nav-toggle" data-key="categories" aria-expanded="false">
            categories
            <svg class="caret" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>

          <button class="nav-link nav-toggle" data-key="newArrivals" aria-expanded="false">
            new arrivals
            <svg class="caret" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>

          <div id="navMenu" class="nav-menu" hidden>
            <div class="menu-inner" id="menuInner"></div>
          </div>
        </nav>
      </div>

      <div class="actions">
        <a class="icon-btn" href="contact.php" aria-label="Customer service">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 12a9 9 0 1 1 18 0"></path><path d="M7 12v5a2 2 0 0 0 2 2h2"></path><path d="M17 12v3a2 2 0 0 1-2 2h-1"></path>
          </svg>
        </a>

        <?php if ($isLoggedIn): ?>
          <a class="icon-btn" href="account.php" aria-label="Account">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle>
            </svg>
          </a>
        <?php else: ?>
          <a class="icon-btn" href="index.php" aria-label="Login">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
              <polyline points="10 17 15 12 10 7"></polyline>
              <line x1="15" y1="12" x2="3" y2="12"></line>
            </svg>
          </a>
        <?php endif; ?>

        <a class="icon-btn" href="cart.php" aria-label="Cart">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M6 2l3 3h6l3-3"></path><path d="M6 2l-2 6v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-2-6"></path>
          </svg>
        </a>
      </div>
    </div>
  </header>

  <section class="hero-full" data-hero="https://i.pinimg.com/originals/33/24/3c/33243c7131f5403186190524733a6059.gif">
    <div class="hero-media"></div>
    <div class="hero-gradient"></div>
  </section>

  <main class="content">
    <section id="arrivals" class="arrivals">
      <div class="crumbs"><a href="#">home</a> <span>›</span> <span>new arrivals</span></div>

      <div class="grid">
        <?php
        $products = [
          ['img1' => 'floral1.png', 'img2' => 'floral2.png', 'name' => 'Floral Shirt', 'price' => 799],
          ['img1' => 'betty-back.png', 'img2' => 'betty-front.png', 'name' => 'Betty Boop Oversized Pants', 'price' => 999],
          ['img1' => 'skirt-back.png', 'img2' => 'skirt-front.png', 'name' => 'Mini Denim Skirt', 'price' => 1050],
          ['img1' => 'male-back.png', 'img2' => 'male-front.png', 'name' => "Men's Washed Loose Wide Leg Jeans", 'price' => 1040],
          ['img1' => 'leopants-back.png', 'img2' => 'leopants-front.png', 'name' => 'Leopard Print Denim Jeans', 'price' => 799],
          ['img1' => 'pantanga-back.png', 'img2' => 'pantanga-front.png', 'name' => 'Waist Pocket Wide Leg Loose Casual Sweatpants', 'price' => 950],
          ['img1' => 'sandu-back.png', 'img2' => 'sandu-front.png', 'name' => 'Retro Y2K Sexy Halter Patchwork Faux Fur Cross Letter Print Bodycon Camisole', 'price' => 350],
          ['img1' => 'damit-back.png', 'img2' => 'damit-front.png', 'name' => "Men's White Cropped Boxy Vintage T-Shirt, Summer", 'price' => 399],
          ['img1' => 'bstar.jpg', 'img2' => 'fstar.jpg', 'name' => 'A unique halter top designed with layered, frayed denim stars. It’s the perfect blend of cute and edgy.', 'price' => 680],
          ['img1' => 'bgray.jpg', 'img2' => 'fgray.jpg', 'name' => 'Trendy short-sleeve crop top featuring double layers, bow ties, and a halter strap.', 'price' => 280],
          ['img1' => 'FBLACK.jpg', 'img2' => 'BLACK.jpg', 'name' => 'Vintage-inspired baggy denim pants with oversized fit, contrast stitching, and side pockets.', 'price' => 2200],
          ['img1' => 'FANGAS.jpg', 'img2' => 'ANGAS.jpg', 'name' => 'Loose-fit black cargo pants with multiple pockets, metal rings, and straps.', 'price' => 1600],
          ['img1' => 'back.jpg', 'img2' => 'front.jpg', 'name' => 'Trendy short-sleeve crop top featuring double layers, bow ties, and a halter strap.', 'price' => 399],
          ['img1' => 'fpants.jpg', 'img2' => 'bpants.jpg', 'name' => 'High-waist denim pants with distressed star patch design.', 'price' => 999],
          ['img1' => 'FBROWN.jpg', 'img2' => 'BROWN.jpg', 'name' => 'Washed loose-fit pants with plaid wrap skirt detail, perfect for Y2K grunge streetwear vibes and effortless cool style.', 'price' => 2200],
          ['img1' => 'BCHIN.jpg', 'img2' => 'FCHIN.jpg', 'name' => 'Casual button-up top with bold graphic faces and pink paint splash details.', 'price' => 399],
        ];

        foreach ($products as $p): ?>
          <article class="item">
            <div class="photo" data-front="<?= htmlspecialchars($p['img1']) ?>" data-back="<?= htmlspecialchars($p['img2']) ?>" data-speed="0s"></div>
            <div class="meta">
              <span class="pill">pre-order</span>
              <h3 class="name"><?= htmlspecialchars($p['name']) ?></h3>
              <div class="price">₱<?= number_format($p['price']) ?></div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <script>
    (function(){
      const hero=document.querySelector('.hero-full');
      const src=hero?.getAttribute('data-hero');
      if(src)document.documentElement.style.setProperty('--hero-image',`url(${src})`);
    })();

    (function(){
      const MENUS={
        categories:["top","pants","men","women","kids","accessories"],
        newArrivals:["this week","trending now","back in stock","editor’s picks"]
      };
      const nav=document.getElementById('mainNav');
      const menu=document.getElementById('navMenu');
      const inner=document.getElementById('menuInner');
      let openKey=null;
      function render(list){ inner.innerHTML=list.map(t=>`<a href="#">${t}</a>`).join(""); }
      function positionUnder(btn){
        const navRect=nav.getBoundingClientRect();
        const b=btn.getBoundingClientRect();
        const center=b.left - navRect.left + b.width/2;
        menu.style.left=`${center}px`;
      }
      function closeAll(){
        menu.hidden=true; openKey=null;
        nav.querySelectorAll('.nav-toggle').forEach(b=>b.setAttribute('aria-expanded','false'));
      }
      nav.querySelectorAll('.nav-toggle').forEach(btn=>{
        btn.addEventListener('click',e=>{
          e.stopPropagation();
          const key=btn.dataset.key;
          const isSame=openKey===key && !menu.hidden;
          closeAll();
          if(!isSame){
            render(MENUS[key]); positionUnder(btn);
            btn.setAttribute('aria-expanded','true'); menu.hidden=false; openKey=key;
          }
        });
      });
      window.addEventListener('resize',()=>{
        if(!menu.hidden && openKey){
          const btn=nav.querySelector(`.nav-toggle[data-key="${openKey}"]`);
          if(btn) positionUnder(btn);
        }
      });
      document.addEventListener('click',closeAll);
      document.addEventListener('keydown',e=>{ if(e.key==='Escape') closeAll(); });
    })();

    document.querySelectorAll('.photo').forEach(el=>{
      const f=el.dataset.front, b=el.dataset.back, s=el.dataset.speed;
      if(f) el.style.setProperty('--front-image',`url(${f})`);
      if(b) el.style.setProperty('--back-image', `url(${b})`);
      if(s) el.style.setProperty('--swap-speed', s);
    });
  </script>
</body>
</html>
