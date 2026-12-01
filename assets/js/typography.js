(() => {
  const reduced = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Rotates the visible word. Plays once unless data-loop is set; looping exposes a pause button.
  if (!customElements.get('nova-rotator')) {
    customElements.define('nova-rotator', class extends HTMLElement {
      connectedCallback() {
        this.words = Array.from(this.querySelectorAll('.nova-type__word'));
        if (this.timer || this.words.length < 2 || reduced()) return;
        this.index = 0;
        this.loop = this.hasAttribute('data-loop');
        this.button = this.querySelector('.nova-type__pause');
        if (this.button && this.loop) {
          this.button.hidden = false;
          this.onToggle = () => (this.timer ? this.stop() : this.start());
          this.button.addEventListener('click', this.onToggle);
        }
        this.start();
      }

      disconnectedCallback() {
        this.stop();
        this.button?.removeEventListener('click', this.onToggle);
      }

      start() {
        const interval = Math.max(1500, Math.min(10000, Number(this.dataset.interval) || 2500));
        this.timer = setInterval(() => this.advance(), interval);
        this.button?.setAttribute('aria-pressed', 'false');
      }

      stop() {
        clearInterval(this.timer);
        this.timer = null;
        this.button?.setAttribute('aria-pressed', 'true');
      }

      advance() {
        this.words[this.index].classList.remove('is-active');
        this.index = (this.index + 1) % this.words.length;
        this.words[this.index].classList.add('is-active');
        if (!this.loop && this.index === this.words.length - 1) this.stop();
      }
    });
  }

  // CSS runs the loop; the script only adds the pause control.
  if (!customElements.get('nova-marquee')) {
    customElements.define('nova-marquee', class extends HTMLElement {
      connectedCallback() {
        this.button = this.querySelector('.nova-type__pause');
        if (!this.button || this.onToggle || reduced()) return;
        this.button.hidden = false;
        this.onToggle = () => {
          const paused = !this.hasAttribute('data-paused');
          this.toggleAttribute('data-paused', paused);
          this.button.setAttribute('aria-pressed', String(paused));
        };
        this.button.addEventListener('click', this.onToggle);
      }

      disconnectedCallback() {
        this.button?.removeEventListener('click', this.onToggle);
        this.onToggle = null;
      }
    });
  }

  // Holds a hand-drawn mark undrawn until the heading is visible.
  if (!customElements.get('nova-draw')) {
    customElements.define('nova-draw', class extends HTMLElement {
      connectedCallback() {
        if (this.observer || !this.hasAttribute('data-draw') || reduced() || !('IntersectionObserver' in window)) return;
        this.setAttribute('data-pending', '');
        this.observer = new IntersectionObserver((entries) => {
          if (!entries.some((entry) => entry.isIntersecting)) return;
          this.observer.disconnect();
          this.removeAttribute('data-pending');
        }, { threshold: 0.6 });
        this.observer.observe(this);
      }

      disconnectedCallback() {
        this.observer?.disconnect();
        this.observer = null;
        this.removeAttribute('data-pending');
      }
    });
  }
})();
