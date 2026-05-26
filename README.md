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
部品交換や点検の時期についてはアプリが自動で算出を行ってくれます。  
従来のスプレッドシートに記録をまとめる工程がなくなり、メンテナンス時期がすぐに分かるようになります。

<img width="1917" height="1120" alt="image" src="https://github.com/user-attachments/assets/6e5bca94-5348-4c4d-a101-565899e9b944" />

## 4. 使用技術
### フロントエンド
- HTML / Blade
- TailwindCSS
- JavaScript

### バッグエンド
- PHP 8.5
- Laravel 13.x
- MySQL 8.4
- Apache

### インフラ
- Docker
- RDS
- EC2（Amazon Linux 2023）
- AWS Certificate Manager（ACM）
- Application Load Balancer（ALB）
- CI/CD（GitHub Actions）
- CloudWatch

## 5. ER図
<img width="2568" height="1151" alt="ER図-物理設計（テーブル設計）" src="https://github.com/user-attachments/assets/71243a00-af79-4468-b6e1-6cd9b5f4d051" />

## 6. インフラ構成図
わかりやすさのため、一般利用者と開発者の2パターンに分けて構成図を記載します。

### 一般利用者
<img width="1134" height="649" alt="image" src="https://github.com/user-attachments/assets/f69b154e-9f94-4164-b49f-1b81a9eee28e" />

- 通信のHTTPS化はプロキシサーバ構成で実装
- 運用簡素化のためRDSを採用
- メンテナンス性と障害性を考慮してWEBサーバ2台構成で運用

### 開発者
<img width="1110" height="770" alt="image" src="https://github.com/user-attachments/assets/e7347a4e-d894-416b-ae46-9de85e1497de" />

- GitHub ActionsによるCI/CDを実装
- CloudWatchによるリソース監視・アラート通知を実装
- WEBサーバはEC2インスタンスにDockerで環境構築を実施 
