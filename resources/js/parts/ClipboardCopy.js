export class ClipboardCopy {
  constructor() {
    this.clipboardEl = document.getElementById('js-clipboard-target');
    this.btn = document.getElementById('js-clipboard-btn');
    this.coppiedMessageEl = document.getElementById('js-coppied-message');
  }

  run() {
    this.#clipboard()
  }

  #clipboard() {
    if (this.btn) {
      this.btn.addEventListener('click', () => {
        const text = this.clipboardEl.textContent;
        navigator.clipboard.writeText(text);
        this.coppiedMessageEl.classList.remove('hidden');
      });
    }
  }
}
