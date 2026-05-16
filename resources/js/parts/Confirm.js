export class Confirm {
  constructor() {
    this.confirmList = [
      {
        elsName: '.js-update-confirm',
        message: '予約を変更します。よろしいでしょうか？',
      },
      {
        elsName: '.js-cancel-confirm',
        message: '取消を行います。よろしいでしょうか？',
      },
      {
        elsName: '.js-reject-confirm',
        message: '予約を拒否します。よろしいでしょうか？',
      },
      {
        elsName: '.js-recode-confirm',
        message: '記録を保存します。よろしいでしょうか？',
      },
      {
        elsName: '.js-disable-account-confirm',
        message: 'アカウントを無効化します。よろしいでしょうか？\n※ 一度無効化したアカウントは復元できません！'
      }
    ];
  }

  run() {
    this.confirmList.forEach((item) => {
      const confirmEls = document.querySelectorAll(item.elsName);

      if (confirmEls.length === 0) return;

      confirmEls.forEach((confirmEl) => {
        confirmEl.addEventListener('click', (e) => {
          if (!confirm(item.message)) {
            e.preventDefault()
          }
        });

        return;
      });
    });
  }
}
