# 予約WEBアプリ Reservation-system
3Dプリンターの予約管理とメンテナンス管理が行えるWEBアプリです。  
一般ユーザと管理者ユーザの２権限に分かれており、それぞれ以下の操作を行うことができます。  

- 一般ユーザ：予約の追加 / 編集 / 削除  
- 管理者ユーザ：一般ユーザの機能 ＋ 予約承認 / メンテナンス管理

## URL
以下のURLからサービスにアクセスすることができます。

https://reserveapp.org

### テストアカウント
以下のテストアカウントで動作を体験いただけます。

| 権限 | メールアドレス | パスワード |
|---|---|---|
| 一般ユーザ | user@example.com | userpassword |
| 管理者ユーザ | admin@example.com | adminpassword |

## 使用技術
### フロントエンド
- JavaScript
- HTML / CSS （Tailwind CSS v4.x）

### バッグエンド
- PHP 8.5
- Laravel12.x 13.x
- MySQL 8.4

### インフラ
- AWS EC2
- Route53
- Application Load Balancer
- AWS Certificate Manager

### CI/CD
- GitHub Actions
- PHPStan / Larastan
- Pint


