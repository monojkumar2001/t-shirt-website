(() => {
  const qs = (s, r = document) => r.querySelector(s);
  const qsa = (s, r = document) => [...r.querySelectorAll(s)];

  class CartDrawer extends HTMLElement {
    connectedCallback() {
      if (this._ready) return;
      this._ready = true;
      this.overlay = qs('[data-cart-overlay]', this);
      this.closeBtn = qs('[data-cart-close]', this);
      this.overlay?.addEventListener('click', () => this.close());
      this.closeBtn?.addEventListener('click', () => this.close());
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && this.classList.contains('is-open')) this.close();
      });
      document.addEventListener('cart:refresh', () => this.refresh());
      document.addEventListener('cart:updated', () => this.refresh());
      document.addEventListener('vs:cart-added', () => this.refresh());
    }

    open() {
      this.classList.add('is-open');
      this.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      this.refresh();
    }

    close() {
      this.classList.remove('is-open');
      this.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }

    async refresh() {
      try {
        const root = (window.Shopify && window.Shopify.routes && window.Shopify.routes.root) || '/';
        const cart = await fetch(root + 'cart.js', { headers: { Accept: 'application/json' } }).then((r) => r.json());
        qsa('[data-cart-count], .cart-count-bubble span[aria-hidden="true"]').forEach((el) => {
          el.textContent = String(cart.item_count || 0);
          const bubble = el.closest('.cart-count-bubble') || (el.classList.contains('cart-count-bubble') ? el : null);
          if (bubble) bubble.hidden = !cart.item_count;
        });
        const host = qs('[data-cart-items]', this);
        const empty = qs('[data-cart-empty]', this);
        const foot = qs('[data-cart-foot]', this);
        if (!host) return;
        host.innerHTML = '';
        if (!cart.items || !cart.items.length) {
          if (empty) empty.hidden = false;
          if (foot) foot.hidden = true;
          return;
        }
        if (empty) empty.hidden = true;
        if (foot) foot.hidden = false;
        cart.items.forEach((item) => {
          const row = document.createElement('div');
          row.className = 'cart-line';
          row.innerHTML = `
            <img src="${item.image || ''}" alt="" width="72" height="88" loading="lazy">
            <div>
              <div><strong>${item.product_title}</strong></div>
              <div>${item.variant_title || ''}</div>
              <div>${item.quantity} × ${(item.final_line_price / 100).toLocaleString(undefined, { style: 'currency', currency: cart.currency || 'USD' })}</div>
            </div>`;
          host.appendChild(row);
        });
        const total = qs('[data-cart-total]', this);
        if (total) {
          total.textContent = (cart.total_price / 100).toLocaleString(undefined, {
            style: 'currency',
            currency: cart.currency || 'USD',
          });
        }
      } catch (_) {}
    }

    // Dawn-compatible hooks used by Vitrine after-add drawer mode
    getSectionsToRender() {
      return [{ id: 'cart-drawer', section: this.dataset.sectionId || 'cart-drawer' }];
    }

    renderContents() {
      this.open();
      this.refresh();
    }
  }

  if (!customElements.get('cart-drawer')) customElements.define('cart-drawer', CartDrawer);

  document.addEventListener('click', (e) => {
    const toggle = e.target.closest('[data-cart-drawer-toggle], [aria-controls="cart-drawer"], #cart-icon-bubble');
    if (!toggle) return;
    const drawer = qs('cart-drawer');
    if (!drawer) return;
    e.preventDefault();
    drawer.open();
  });

  // measure sticky header for Vitrine height calc
  const header = qs('.site-header');
  const setHeaderVar = () => {
    if (!header) return;
    document.documentElement.style.setProperty('--header-height', `${header.offsetHeight}px`);
    document.documentElement.style.setProperty('--header-group-height', `${header.offsetHeight}px`);
  };
  setHeaderVar();
  addEventListener('resize', setHeaderVar);
})();
