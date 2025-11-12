// Global search dropdown initialization
document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.querySelector(".search input");
  if (!searchInput) return; // Skip if no search input found
  
  // Get all items from different possible selectors
  let items = document.querySelectorAll(".arrivals .grid a");
  
  // If no items found on current page, create empty array
  if (items.length === 0) {
    items = [];
  }

  const dropdown = document.createElement("div");
  dropdown.classList.add("search-dropdown");
  const headerElement = document.querySelector(".site-header");
  if (headerElement) {
    headerElement.appendChild(dropdown);
  }

  document.addEventListener("click", (e) => {
    if (!e.target.closest(".search")) dropdown.style.display = "none";
  });

  searchInput.addEventListener("input", () => {
    const query = searchInput.value.toLowerCase().trim();
    dropdown.innerHTML = "";
    if (query === "") {
      dropdown.style.display = "none";
      return;
    }

    const matches = Array.from(items).filter(link => {
      const name = link.querySelector(".name")?.textContent.toLowerCase() || "";
      return name.includes(query);
    });

    if (matches.length === 0) {
      dropdown.innerHTML = `<p class="no-result">No items found.</p>`;
      dropdown.style.display = "block";
      return;
    }

    matches.forEach(link => {
      const imgSrc = link.querySelector(".photo")?.dataset.front;
      const name = link.querySelector(".name").textContent;
      const price = link.querySelector(".price").textContent;

      const resultItem = document.createElement("a");
      resultItem.href = link.href;
      resultItem.classList.add("result-item");
      resultItem.innerHTML = `
        <img src="${imgSrc}" alt="${name}">
        <div class="result-info">
          <div class="result-name">${name}</div>
          <div class="result-price">${price}</div>
        </div>
      `;
      dropdown.appendChild(resultItem);
    });

    dropdown.style.display = "block";
  });
});

// Image initialization for photo elements
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll('.photo').forEach(el => {
    const f = el.dataset.front;
    const b = el.dataset.back;
    const s = el.dataset.speed;
    if (f) el.style.setProperty('--front-image', `url('${f}')`);
    if (b) el.style.setProperty('--back-image', `url('${b}')`);
    if (s) el.style.setProperty('--swap-speed', s);
  });
});

// Global cart badge and toast notification (works across pages)
document.addEventListener('DOMContentLoaded', () => {
  // Create badge near cart icon in header
  const cartLink = document.querySelector('a[href="cart.html"].icon-btn');
  if (cartLink) {
    let badge = cartLink.querySelector('.cart-badge');
    if (!badge) {
      badge = document.createElement('span');
      badge.className = 'cart-badge';
      badge.style.cssText = 'position:absolute;top:6px;right:6px;background:#e53935;color:#fff;border-radius:999px;padding:2px 6px;font-size:12px;font-weight:700;pointer-events:none;';
      cartLink.style.position = 'relative';
      cartLink.appendChild(badge);
    }
    const updateCartBadge = () => {
      try {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const count = cart.reduce((s,it)=>s + (parseInt(it.quantity)||0),0);
        badge.textContent = count || '';
        badge.style.display = count ? 'inline-block' : 'none';
      } catch (e) { badge.style.display = 'none'; }
    };
    updateCartBadge();
    // Expose so other scripts can trigger an immediate badge refresh
    window.updateCartBadge = updateCartBadge;

    // Show toast when cart changes in other tabs/windows
    window.addEventListener('storage', (e) => {
      if (e.key === 'cart') {
        updateCartBadge();
        showGlobalToast('Item added to cart!');
      }
    });

    // Also update badge on page visibility (when returning to page)
    document.addEventListener('visibilitychange', () => updateCartBadge());
  }

  // Create a global toast container
  let globalToast = document.getElementById('globalToast');
  if (!globalToast) {
    globalToast = document.createElement('div');
    globalToast.id = 'globalToast';
    globalToast.style.cssText = 'position:fixed;right:18px;bottom:18px;background:#222;color:#fff;padding:10px 14px;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.35);z-index:4000;display:none;font-size:14px;';
    document.body.appendChild(globalToast);
  }

  function showGlobalToast(msg, ms = 1600) {
    if (!globalToast) return;
    globalToast.textContent = msg || 'Item added to cart!';
    globalToast.style.display = 'block';
    setTimeout(() => { globalToast.style.display = 'none'; }, ms);
  }

  // Expose for other scripts to call
  window.showGlobalToast = showGlobalToast;
});

// Global navigation dropdown initializer (categories menu)
document.addEventListener('DOMContentLoaded', () => {
  try {
    const nav = document.getElementById('mainNav') || document.querySelector('.main-nav');
    const menu = document.getElementById('navMenu');
    const inner = document.getElementById('menuInner');
    if (!nav || !menu || !inner) return;

    // Avoid double-init if page already initialized its own menu script
    if (menu.dataset.menuInit === 'true') return;
    menu.dataset.menuInit = 'true';

    // Standard menu entries (kept simple and consistent)
    const MENUS = { categories: ["sale", "men", "women"] };

    // Ensure we control display/animation via class instead of hidden attribute
    if (menu.hasAttribute('hidden')) menu.removeAttribute('hidden');
    menu.style.display = 'none';

    let openKey = null;
    let hoverTimeout = null;

    function render(list) {
      inner.innerHTML = list.map(t => {
        const v = encodeURIComponent(String(t).toLowerCase());
        return `<a href="sale.html?category=${v}">${t}</a>`;
      }).join('');
    }

    function positionUnder(btn) {
      const navRect = nav.getBoundingClientRect();
      const b = btn.getBoundingClientRect();
      const center = b.left - navRect.left + b.width / 2;
      menu.style.left = `${center}px`;
    }

    function openMenuFor(btn) {
      const key = btn.dataset.key;
      render(MENUS[key] || []);
      positionUnder(btn);
      btn.setAttribute('aria-expanded', 'true');
      menu.style.display = 'block';
      // force reflow then add open class for animation
      // eslint-disable-next-line no-unused-expressions
      menu.offsetHeight;
      menu.classList.add('nav-menu--open');
      openKey = key;
    }

    function closeAll() {
      openKey = null;
      nav.querySelectorAll('.nav-toggle').forEach(b => b.setAttribute('aria-expanded', 'false'));
      if (menu) {
        menu.classList.remove('nav-menu--open');
        // hide after transition
        setTimeout(() => { if (!menu.classList.contains('nav-menu--open')) menu.style.display = 'none'; }, 240);
      }
    }

    nav.querySelectorAll('.nav-toggle').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const key = btn.dataset.key;
        const isSame = openKey === key && menu.classList.contains('nav-menu--open');
        clearTimeout(hoverTimeout);
        if (isSame) { closeAll(); return; }
        openMenuFor(btn);
      });

      btn.addEventListener('mouseenter', () => {
        clearTimeout(hoverTimeout);
        openMenuFor(btn);
      });

      btn.addEventListener('mouseleave', () => {
        hoverTimeout = setTimeout(() => closeAll(), 220);
      });
    });

    menu.addEventListener('mouseenter', () => clearTimeout(hoverTimeout));
    menu.addEventListener('mouseleave', () => { hoverTimeout = setTimeout(() => closeAll(), 220); });

    // When a menu item is clicked, close the menu (navigation will proceed)
    inner.addEventListener('click', (e) => {
      const a = e.target.closest('a');
      if (!a) return;
      // allow navigation but close immediately and add small delay to animate
      closeAll();
    });

    // Close on outside click or escape
    document.addEventListener('click', (e) => { if (!e.target.closest('.main-nav')) closeAll(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAll(); });

    // Reposition on resize
    window.addEventListener('resize', () => {
      if (openKey) {
        const btn = nav.querySelector(`.nav-toggle[data-key=\"${openKey}\"]`);
        if (btn) positionUnder(btn);
      }
    });

    // Hide menu when navigating away
    window.addEventListener('beforeunload', () => closeAll());

  } catch (e) {
    // Fail silently — don't break pages that don't follow expected markup
    console.error('menu init error', e);
  }
});
