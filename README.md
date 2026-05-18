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

## 主要な機能
- ユーザ登録
- 認証・認可
- 権限操作
- 予約作成 / 編集 / 削除
- 承認フロー設定
- メンテナンス管理
- 重複予約防止

## ER図
下記リンクで公開しています。

<img width="761" height="584" alt="ER図-論理設計 drawio" src="https://github.com/user-attachments/assets/9c1052f7-f04c-4d4a-8886-e93d4d943641" />


[ER図（論理設計・物理設計）](https://drive.google.com/file/d/1RG1alZbn001o3uttiWKOM1C-59qudipA/view?usp=sharing)

