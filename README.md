# 3Dプリンター予約アプリ（サンプルサイト用）
## 1. 概要
職場の業務効率化を目的に予約アプリを作成しました。  
※ ここではサンプル用サイトのコードを管理

管理している機械の予約管理やメンテナンス作業の業務負荷を削減するために、要件定義からデプロイまで一貫して開発を行いました。  
なおアプリ開発に至った詳細な経緯や開発時に意識したことなどは以下のQiita記事で紹介しています。  
[Laravel + AWSで予約アプリを作成してみた！（要件定義～デプロイまで）](https://qiita.com/yoshikingcorporation/private/32f25935eac79331a3d4
)

## 2. 使用技術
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

## 3. ER図
<img width="2568" height="1151" alt="ER図-物理設計（テーブル設計）" src="https://github.com/user-attachments/assets/71243a00-af79-4468-b6e1-6cd9b5f4d051" />

## 4. インフラ構成図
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

## 5. 
