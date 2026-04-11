export class SettingInputManager {
  constructor() {
    this.isApprovalEl = {
      triggerShowEl: document.getElementById('manual_approval'),
      triggerHiddenEl: document.getElementById('auto_approval'),
      observeEl: document.getElementById('js-approval-settings'),
    }

    this.thresholdEl = {
      triggerShowEl: document.getElementById('input_threshold'),
      triggerHiddenEl: document.getElementById('non_input_threshold'),
      observeEl: document.getElementById('js-input-threshold-days'),
    };
  }

  run() {
    this.#formInputControlle(this.isApprovalEl);
    this.#formInputControlle(this.thresholdEl);
  }

  // ラジオボタンに応じて任意の入力欄の表示・非表示を切り替え
  #formInputControlle(targetEl) {
    targetEl.triggerHiddenEl.addEventListener('click', () => {
      targetEl.observeEl.disabled = true;
      targetEl.observeEl.classList.add('hidden');
    });

    targetEl.triggerShowEl.addEventListener('click', () => {
      targetEl.observeEl.disabled = false;
      targetEl.observeEl.classList.remove('hidden');
    });

  }
}
