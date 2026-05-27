# 3Dプリンター予約アプリ（サンプルサイト用）
## 1. 概要
3Dプリンターの予約管理とメンテナンス管理が一括で行えるアプリサービスです。  
職場で保有している3Dプリンターの運用・管理業務の効率化を目的に予約アプリを作成しました。  

アプリ開発に至った詳細な経緯や開発時に意識したことなどは以下のQiita記事で紹介しています。  
[【Qiita】Laravel + AWSで予約アプリを作成してみた！（要件定義～デプロイまで）](https://qiita.com/yoshikingcorporation/private/32f25935eac79331a3d4
)

## 2. URL
開発した予約アプリのサンプル用サイトへ以下のURLからアクセスすることができます。

https://reserveapp.org

サンプルアカウントも作成しており、実際に操作いただくことも可能です。

|アカウント   |メールアドレス  |パスワード |
|------------|---------------|----------|
|一般利用者   |testuser@mail  |testuser  |
|管理者ユーザ |adminuser@mail |adminuser |

操作方法の具体的な手順は以下の記事で紹介しています。  
[【Qiita】作成した予約アプリの紹介](https://qiita.com/yoshikingcorporation/private/4bd1cfc4c982422b67e3)

## 3. アプリ紹介
簡易的に開発したアプリについて説明していきます。
このアプリでは大きく2つの機能を備えています。

### 予約管理機能
予約状況はカレンダー形式で一目で確認することができます。

<img width="1913" height="1123" alt="image" src="https://github.com/user-attachments/assets/928dc729-6755-4eae-bc7f-82467facd8a9" />

運用面としては3Dプリンターの利用予約を、承認フローを用いて管理することができます。自職場の利用者を優先したい、といったニーズに応えるために作成しました。

<img width="1910" height="1113" alt="image" src="https://github.com/user-attachments/assets/cee37253-0c86-4614-9f1a-07e688a51e8e" />

承認フローの変更も行うことができ、状況に応じたフレキシブルな運用が可能です。

<img width="1916" height="1121" alt="image" src="https://github.com/user-attachments/assets/ee7a41ab-43a4-45e9-bf6d-614d10cc2b68" />

### メンテナンス管理機能
部品交換や点検の時期についてはアプリが自動で算出を行ってくれます。これによりメンテナンス時期がすぐに把握できるようなります。

<img width="1917" height="1120" alt="image" src="https://github.com/user-attachments/assets/6e5bca94-5348-4c4d-a101-565899e9b944" />

## 4. 開発背景
従来は3Dプリンターの予約はoutlookで管理、メンテナンス管理はスプレッドシートに記録をつけて運用を行っていたのですが以下のような課題を抱えていました。

- 3Dプリンターの他部署利用者が増加したため自部署の利用者が制限されるようになった
- スプレッドシートへの記録が面倒、転記を忘れてしまうこともあり運用面で課題があった

これらの課題を解決するために予約管理とメンテナンス管理を一元化したWebアプリを開発しました。

## 5. 使用技術
### フロントエンド
- HTML / Blade
- TailwindCSS
- JavaScript

### バックエンド
- PHP 8.5
- Laravel 13.x
- MySQL 8.4
- Apache

### テスト
LaravelのFeatureテストで主要機能の動作を確認済です。
- 予約処理
- 認可・認証処理
- メンテナンス管理の処理

また、GitHub Actionsによりプルリクエスト時に自動テストされるようにしています。

### インフラ
- Docker
- RDS
- EC2（Amazon Linux 2023）
- AWS Certificate Manager（ACM）
- Application Load Balancer（ALB）
- CI/CD（GitHub Actions）
- CloudWatch

## 6. ER図
<img width="2568" height="1151" alt="ER図-物理設計（テーブル設計）" src="https://github.com/user-attachments/assets/71243a00-af79-4468-b6e1-6cd9b5f4d051" />

## 7. インフラ構成図
わかりやすさのため、一般利用者と開発者の2パターンに分けて構成図を記載します。

### 一般利用者
<img width="1134" height="649" alt="image" src="https://github.com/user-attachments/assets/f69b154e-9f94-4164-b49f-1b81a9eee28e" />

- 通信のHTTPS化はプロキシサーバ構成で実装
- 運用簡素化のためRDSを採用
- メンテナンス性と可用性を考慮してWEBサーバ2台構成で運用

### 開発者
<img width="1110" height="770" alt="image" src="https://github.com/user-attachments/assets/e7347a4e-d894-416b-ae46-9de85e1497de" />

- GitHub ActionsによるCI/CDを実装
- CloudWatchによるリソース監視・アラート通知を実装
- WEBサーバはEC2インスタンスにDockerで環境構築を実施 

## 8. 環境構築の方法
最後にローカル環境での環境構築（=開発環境の環境構築）方法を紹介します。  
なお手順簡略化のため今回は`sail`で開発環境を構築しました。

### 環境変数の設定
ローカル上の任意のディレクトリに移動して、`dev`ブランチの内容をクローンします。完了すると`reservation-system`というディレクトリが作成されるので`cd`コマンドでディレクトリ内へ移動します。  
`sail`起動には

この状態でのファイル構成は以下のように


```
cp .env.example .env

sudo vim .env
>>>
# DB部分書き換え
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password

# docker内のファイル権限の設定
WWWUSER=1000
WWWGROUP=1000

# 初期ユーザのパラメータ定義
MASTER_NAME="master1234"
MASTER_PASSWORD='master1234'
MASTER_EMAIL='master1234@mail'
<<<

(docker desktopを起動)
docker compose up -d

# composerインストール
docker compose exec laravel.test composer install

sudo chown -R $(whoami):$(whoami) ./vendor/bin/sail
./vendor/bin/sail composer install

./vendor/bin/sail artisan key:generate

./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed

./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

ホームディレクトリより`.bashrc`ファイルに編集モードでアクセス、以下の内容を追加するとエイリアス設定できる。
```
alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'
```


ファイル構成は以下のようになっています（主なもののみ抜粋）。

```bash
.
├── README.md
├── .env.example
├── app
│   ├── Exceptions
│   │   ├── FormErrorMsgException.php
│   │   └── OverlappingReservationException.php
│   ├── Http
│   │   ├── Controllers
│   │   │   └── # アプリのロジック処理を管理
│   │   └── Requests
│   │       └── # バリデーションチェック処理
│   ├── Models
│   │   └── DBモデルを管理
│   └── Services
│       └── # ロジック処理の詳細を記述
├── compose.yaml
├── composer.json
├── composer.lock
├── database
│   ├── migrations
│   │   └── # マイグレーション実行ファイルを格納
│   └── seeders
│       └── # DB初期データ作成ファイルを格納
├── package-lock.json
├── package.json
├── phpstan.neon
├── phpunit.xml
├── prod_files
│   └── # 本番環境用のdocker情報等を格納（開発環境下では使用しない）
├── resources
│   ├── css
│   ├── js
│   └── views
│       └── # 各ページのBlade・HTMLコードを格納
├── routes
│   ├── console.php
│   └── web.php
├── tests
│   └── # テストコードを格納
└── vite.config.js
```
