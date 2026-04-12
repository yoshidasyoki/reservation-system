export class SettingInputManager {
  constructor() {
    this.isApprovalEl = {
      triggerShowEl: document.getElementById('manual_approval'),
      triggerHiddenEl: document.getElementById('auto_approval'),
      observeEl: document.getElementById('js-approval-settings'),
    }

    this.thresholdEl = {
      triggerShowEl: document.getElementById('semi_approval'),
      triggerHiddenEl: document.getElementById('all_approval'),
      observeEl: document.getElementById('js-input-threshold-days'),
    };
  }

  run() {
    this.#formInputControlle(this.isApprovalEl);
    this.#formInputControlle(this.thresholdEl);
  }

  // ラジオボタンに応じて任意の入力欄の表示・非表示を切り替え
  #formInputControlle(targetEl) {
    if (targetEl.triggerHiddenEl.checked === true) {
      this.#inactiveForm(targetEl.observeEl);
    }

    targetEl.triggerHiddenEl.addEventListener('click', () => this.#inactiveForm(targetEl.observeEl));
    targetEl.triggerShowEl.addEventListener('click', () => this.#activeForm(targetEl.observeEl));
  }

  #inactiveForm(target) {
    target.classList.add('text-gray-400');
    const inputEls = target.querySelectorAll('input');
    inputEls.forEach(inputEl => inputEl.disabled = true);
  }

  #activeForm(target) {
    target.classList.remove('text-gray-400');
    const inputEls = target.querySelectorAll('input');
    inputEls.forEach(inputEl => inputEl.disabled = false);
  }
}
