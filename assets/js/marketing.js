(() => {
  const reduced = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Runs once when the element first enters the viewport, then disconnects.
  const onVisible = (element, callback) => {
    if (!('IntersectionObserver' in window)) return callback();
    const observer = new IntersectionObserver((entries) => {
      if (!entries.some((entry) => entry.isIntersecting)) return;
      observer.disconnect();
      callback();
    }, { threshold: 0.25 });
    observer.observe(element);
    return observer;
  };

  if (!customElements.get('nova-stats')) {
    customElements.define('nova-stats', class extends HTMLElement {
      connectedCallback() {
        if (this.observer || !this.hasAttribute('data-count') || reduced()) return;
        this.observer = onVisible(this, () => this.count());
      }

      disconnectedCallback() {
        this.observer?.disconnect();
        this.observer = null;
        cancelAnimationFrame(this.frame);
      }

      count() {
        const lang = document.documentElement.lang || undefined;
        const numbers = Array.from(this.querySelectorAll('.nova-mkt__number')).map((node) => {
          const decimals = Number(node.dataset.decimals) || 0;
          // Reserve the final width so counting never shifts the layout.
          node.style.minInlineSize = `${node.getBoundingClientRect().width}px`;
          return {
            node,
            final: node.textContent,
            target: Number(node.dataset.value) || 0,
            format: new Intl.NumberFormat(lang, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }),
          };
        });
        const start = performance.now();
        const duration = 1400;
        const step = (now) => {
          const progress = Math.min(1, (now - start) / duration);
          const eased = 1 - (1 - progress) ** 3;
          for (const item of numbers) {
            item.node.textContent = progress < 1 ? item.format.format(item.target * eased) : item.final;
          }
          if (progress < 1) this.frame = requestAnimationFrame(step);
        };
        this.frame = requestAnimationFrame(step);
      }
    });
  }

  if (!customElements.get('nova-meters')) {
    customElements.define('nova-meters', class extends HTMLElement {
      connectedCallback() {
        if (this.observer || !this.hasAttribute('data-fill') || reduced()) return;
        // Fills are complete in the markup; hold them empty only while the script can release them.
        this.setAttribute('data-pending', '');
        this.observer = onVisible(this, () => this.removeAttribute('data-pending'));
      }

      disconnectedCallback() {
        this.observer?.disconnect();
        this.observer = null;
        this.removeAttribute('data-pending');
      }
    });
  }

  if (!customElements.get('nova-countdown')) {
    customElements.define('nova-countdown', class extends HTMLElement {
      connectedCallback() {
        this.due = Number(this.dataset.due);
        this.units = Object.fromEntries(Array.from(this.querySelectorAll('[data-unit]')).map((node) => [node.dataset.unit, node]));
        if (!this.due || this.timer) return;
        this.tick();
        this.timer = setInterval(() => this.tick(), 'seconds' in this.units ? 1000 : 15000);
      }

      disconnectedCallback() {
        clearInterval(this.timer);
        this.timer = null;
      }

      tick() {
        let remaining = Math.max(0, Math.floor((this.due - Date.now()) / 1000));
        if (remaining === 0) {
          this.disconnectedCallback();
          this.querySelector('.nova-mkt__items')?.setAttribute('hidden', '');
          this.querySelector('.nova-mkt__expired')?.removeAttribute('hidden');
          if (this.hasAttribute('data-hide-link')) this.querySelector('.nova-mkt__actions')?.setAttribute('hidden', '');
          return;
        }
        const values = { days: Math.floor(remaining / 86400) };
        remaining %= 86400;
        values.hours = Math.floor(remaining / 3600);
        values.minutes = Math.floor((remaining % 3600) / 60);
        values.seconds = remaining % 60;
        for (const [unit, node] of Object.entries(this.units)) {
          const text = String(values[unit]).padStart(2, '0');
          if (node.textContent !== text) node.textContent = text;
        }
      }
    });
  }
})();
