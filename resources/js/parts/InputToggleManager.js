export class InputToggleManager {
  constructor() {

    // 設定画面で制御したい要素を格納
    this.setting = {
      isApproval: {
        targetEl: document.getElementById('js-approval-settings'),
        triggerEl: document.getElementById('manual_approval'),
        removerEl: document.getElementById('auto_approval'),
      },

      threshold: {
        targetEl: document.getElementById('js-input-threshold-days'),
        triggerEl: document.getElementById('semi_approval'),
        removerEl: document.getElementById('all_approval'),
      },
    };

    this.createReservation = {
      targetEl: document.getElementById('js-runtime-toggle'),
      triggerEl: document.getElementById('is_maintenance'),
    }
  }

  run() {
    this.#radioButtonInputControle(
      this.setting.isApproval.targetEl,
      this.setting.isApproval.triggerEl,
      this.setting.isApproval.removerEl
    );
    this.#radioButtonInputControle(
      this.setting.threshold.targetEl,
      this.setting.threshold.triggerEl,
      this.setting.threshold.removerEl
    );

    this.#checkboxInputControle(
      this.createReservation.targetEl,
      this.createReservation.triggerEl
    );
  }

  // チェックボックスの選択状況に応じて表示非表示を切り替え
  #checkboxInputControle(targetEl, triggerEl) {
    if (!triggerEl) return;
    if (triggerEl.checked === true) {
      this.#inactiveForm(targetEl);
    }

    triggerEl.addEventListener('click', () => {
      targetEl.classList.toggle('js-disabled');

      if (targetEl.classList.contains('js-disabled')) {
        this.#inactiveForm(targetEl);
      } else {
        this.#activeForm(targetEl);
      }
    });
  }

  // ラジオボタンに応じて任意の入力欄の表示・非表示を切り替え
  #radioButtonInputControle(targetEl, triggerEl, removerEl) {
    if (!removerEl) return;
    if (removerEl.checked === true) {
      this.#inactiveForm(targetEl);
    }

    removerEl.addEventListener('click', () => this.#inactiveForm(targetEl));
    triggerEl.addEventListener('click', () => this.#activeForm(targetEl));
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
