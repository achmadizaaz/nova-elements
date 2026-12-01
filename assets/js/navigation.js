(() => {
  const reduced = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Navigation Menu: menu button, submenu disclosure buttons, Escape and outside-click closing.
  if (!customElements.get('nova-menu')) {
    customElements.define('nova-menu', class extends HTMLElement {
      connectedCallback() {
        if (this.events) return;
        this.events = new AbortController();
        const options = { signal: this.events.signal };
        this.toggle = this.querySelector('.nova-nav__toggle');
        this.classList.add('is-enhanced');
        if (this.toggle) {
          this.toggle.hidden = false;
          this.toggle.addEventListener('click', () => this.setOpen(!this.hasAttribute('data-open')), options);
        }
        const label = this.dataset.submenuLabel || 'Show submenu for %s';
        for (const item of this.querySelectorAll('.menu-item-has-children')) {
          const link = item.querySelector(':scope > a');
          const submenu = item.querySelector(':scope > .sub-menu');
          if (!link || !submenu || item.querySelector(':scope > .nova-nav__sub-toggle')) continue;
          submenu.id ||= `${this.querySelector('.nova-nav__panel')?.id || 'nova-menu'}-sub-${Math.random().toString(36).slice(2, 8)}`;
          const button = document.createElement('button');
          button.type = 'button';
          button.className = 'nova-nav__sub-toggle';
          button.setAttribute('aria-expanded', 'false');
          button.setAttribute('aria-controls', submenu.id);
          button.setAttribute('aria-label', label.replace('%s', link.textContent.trim()));
          link.after(button);
        }
        this.addEventListener('click', (event) => {
          const button = event.target.closest?.('.nova-nav__sub-toggle');
          if (!button || !this.contains(button)) return;
          const item = button.parentElement;
          const open = !item.hasAttribute('data-open');
          for (const sibling of item.parentElement.children) if (sibling !== item) this.closeItem(sibling);
          this.setItem(item, open);
        }, options);
        this.addEventListener('keydown', (event) => {
          if (event.key !== 'Escape') return;
          const item = event.target.closest?.('[data-open].menu-item-has-children');
          if (item) {
            this.closeItem(item);
            item.querySelector(':scope > .nova-nav__sub-toggle')?.focus();
          } else if (this.hasAttribute('data-open')) {
            this.setOpen(false);
            this.toggle?.focus();
          }
        }, options);
        this.addEventListener('focusout', (event) => {
          for (const item of this.querySelectorAll('.menu-item-has-children[data-open]')) {
            if (!item.contains(event.relatedTarget)) this.closeItem(item);
          }
        }, options);
        document.addEventListener('click', (event) => {
          if (this.contains(event.target)) return;
          for (const item of this.querySelectorAll('.menu-item-has-children[data-open]')) this.closeItem(item);
          if (this.hasAttribute('data-open')) this.setOpen(false);
        }, options);
      }

      disconnectedCallback() {
        this.events?.abort();
        this.events = null;
      }

      setOpen(open) {
        this.toggleAttribute('data-open', open);
        this.toggle?.setAttribute('aria-expanded', String(open));
      }

      setItem(item, open) {
        item.toggleAttribute('data-open', open);
        item.querySelector(':scope > .nova-nav__sub-toggle')?.setAttribute('aria-expanded', String(open));
      }

      closeItem(item) {
        if (!item.hasAttribute?.('data-open')) return;
        for (const child of item.querySelectorAll('[data-open]')) this.setItem(child, false);
        this.setItem(item, false);
      }
    });
  }

  // Table of Contents: builds a nested list from the page headings and highlights the section in view.
  if (!customElements.get('nova-toc')) {
    const slug = (text) => text.normalize('NFKD').replace(/[̀-ͯ]/g, '').toLowerCase().trim()
      .replace(/[^\p{L}\p{N}]+/gu, '-').replace(/^-+|-+$/g, '').slice(0, 60) || 'section';

    customElements.define('nova-toc', class extends HTMLElement {
      connectedCallback() {
        if (this.built) return;
        this.built = true;
        // Wait for the rest of the document so headings after the widget are found.
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => this.build(), { once: true });
        else queueMicrotask(() => this.build());
      }

      disconnectedCallback() {
        this.observer?.disconnect();
        this.built = false;
      }

      build() {
        if (!this.isConnected) return;
        const list = this.querySelector('.nova-nav__toc');
        const levels = (this.dataset.levels || 'h2,h3').split(',').filter((tag) => /^h[2-6]$/.test(tag));
        const scope = this.dataset.source === 'page' ? document.body : this.closest('[data-elementor-type]') || document.body;
        const headings = Array.from(scope.querySelectorAll(levels.join(','))).filter((heading) => !this.contains(heading)
          && !heading.closest('[aria-hidden="true"], nova-toc, .nova-widget-notice') && heading.textContent.trim() && heading.getClientRects().length);
        list.replaceChildren();
        if (!headings.length) {
          if (document.body.classList.contains('elementor-editor-active')) {
            this.querySelector('.nova-nav__toc-empty').hidden = false;
            this.hidden = false;
          }
          return;
        }
        // Each heading nests under the nearest earlier heading of a higher level.
        const stack = [{ level: 0, item: null }];
        this.links = new Map();
        for (const heading of headings) {
          if (!heading.id) {
            const base = slug(heading.textContent);
            let id = base;
            for (let n = 2; document.getElementById(id); n++) id = `${base}-${n}`;
            heading.id = id;
          }
          const level = Number(heading.tagName[1]);
          while (stack.at(-1).level >= level) stack.pop();
          const parent = stack.at(-1).item;
          let target = list;
          if (parent) {
            target = parent.querySelector(':scope > ol') || parent.appendChild(document.createElement('ol'));
          }
          const item = document.createElement('li');
          const link = document.createElement('a');
          link.href = `#${encodeURIComponent(heading.id)}`;
          link.textContent = heading.textContent.trim();
          item.append(link);
          target.append(item);
          stack.push({ level, item });
          this.links.set(heading, link);
        }
        this.hidden = false;
        if (this.hasAttribute('data-highlight') && 'IntersectionObserver' in window) this.watch(headings);
      }

      watch(headings) {
        const visible = new Set();
        this.observer = new IntersectionObserver((entries) => {
          for (const entry of entries) entry.isIntersecting ? visible.add(entry.target) : visible.delete(entry.target);
          const current = headings.find((heading) => visible.has(heading));
          if (!current) return;
          for (const link of this.links.values()) link.removeAttribute('aria-current');
          this.links.get(current)?.setAttribute('aria-current', 'location');
        }, { rootMargin: '0px 0px -65% 0px' });
        headings.forEach((heading) => this.observer.observe(heading));
      }
    });
  }

  // Content Slider: buttons, slide picker and optional autoplay over a native scroll-snap track.
  if (!customElements.get('nova-slider')) {
    customElements.define('nova-slider', class extends HTMLElement {
      connectedCallback() {
        this.track = this.querySelector('.nova-nav__slides');
        this.slides = Array.from(this.track?.children || []);
        this.controls = this.querySelector('.nova-nav__controls');
        if (this.events || !this.track || this.slides.length < 2) return;
        this.events = new AbortController();
        const options = { signal: this.events.signal };
        this.index = 0;
        if (this.controls) this.controls.hidden = false;
        this.rotation = this.querySelector('[data-rotation]');
        this.controls?.addEventListener('click', (event) => {
          const button = event.target.closest('button');
          if (!button) return;
          if (button === this.rotation) return this.playing ? this.stop(true) : this.play();
          this.stop(true);
          if (button.dataset.step) this.go(this.index + Number(button.dataset.step));
          if (button.dataset.slide) this.go(Number(button.dataset.slide));
        }, options);
        this.track.addEventListener('scroll', () => {
          if (this.frame) return;
          this.frame = requestAnimationFrame(() => {
            this.frame = null;
            this.index = Math.round(Math.abs(this.track.scrollLeft) / Math.max(1, this.track.clientWidth));
            this.update();
          });
        }, { ...options, passive: true });
        this.track.addEventListener('pointerdown', () => this.stop(true), options);
        this.track.addEventListener('keydown', () => this.stop(true), options);
        this.addEventListener('pointerenter', () => this.hold(true), options);
        this.addEventListener('pointerleave', () => this.hold(false), options);
        this.addEventListener('focusin', () => this.hold(true), options);
        this.addEventListener('focusout', (event) => { if (!this.contains(event.relatedTarget)) this.hold(false); }, options);
        this.update();
        if (this.hasAttribute('data-autoplay') && !reduced()) this.play();
        else this.stop(true);
      }

      disconnectedCallback() {
        this.events?.abort();
        this.events = null;
        clearInterval(this.timer);
      }

      go(index) {
        const count = this.slides.length;
        this.index = ((index % count) + count) % count;
        const direction = getComputedStyle(this.track).direction === 'rtl' ? -1 : 1;
        this.track.scrollTo({ left: direction * this.index * this.track.clientWidth, behavior: reduced() ? 'auto' : 'smooth' });
        this.update();
      }

      update() {
        for (const dot of this.querySelectorAll('.nova-nav__dot')) {
          dot.toggleAttribute('aria-current', Number(dot.dataset.slide) === this.index);
          if (dot.hasAttribute('aria-current')) dot.setAttribute('aria-current', 'true');
        }
      }

      play() {
        clearInterval(this.timer);
        this.playing = true;
        this.held = false;
        const interval = Math.max(4000, Math.min(20000, Number(this.dataset.interval) || 7000));
        this.timer = setInterval(() => { if (!this.held) this.go(this.index + 1); }, interval);
        this.track.setAttribute('aria-live', 'off');
        this.rotation?.setAttribute('aria-pressed', 'false');
      }

      stop() {
        clearInterval(this.timer);
        this.playing = false;
        this.track.setAttribute('aria-live', 'polite');
        this.rotation?.setAttribute('aria-pressed', 'true');
      }

      hold(held) {
        this.held = held;
      }
    });
  }
})();
