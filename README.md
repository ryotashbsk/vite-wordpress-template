# Vite-WordPress

#### 概要

Docker + Viteの開発環境です。  
Dockerがない場合は、[公式サイト](https://docs.docker.com/get-docker/)からインストールしてください。

動作確認済み各種環境のバージョン：  
| 環境 | バージョン |
| -------- | -------- |
| Node.js | 20.17.0 |
| pnpm | 9.12.3 |

#### 開発環境初回構築手順

1. node_modulesをインストール  
   `pnpm i`

1. dockerの立ち上げ  
   `pnpm run docker:init`

1. wordpressのセットアップ  
   `pnpm run shell:setup-wp`

1. Advanced Custom Fields Pro と メディア の設置（/temp/フォルダがなければスキップ）  
   リポジトリルートの/temp/フォルダ内にそれぞれzipにて用意しています。  
   zipを解凍して、
   advanced-custom-fields-proは`/dist/wp-content/plugins/`に、  
   uploadsは、`/dist/wp-content/`に設置してください。

1. viteによるローカルホスト機動  
   `pnpm run dev`

#### コマンド

| Command                             | Description                                               |
| ----------------------------------- | --------------------------------------------------------- |
| **`dev`**                           | フロントエンド起動                                        |
| **`build`**                         | フロントエンドビルド                                      |
| **`lint:stylelint`**                | scss/cssのリンター実行                                    |
| **`docker:init`**                   | Docker初期化                                              |
| **`docker:start`**                  | Docker起動                                                |
| **`docker:stop`**                   | Docker停止                                                |
| **`docker:delete`**                 | Dokcerコンテナ・ネットワーク・ボリューム・イメージを削除  |
| **`task:format`**                   | prettierによるソースのフォーマット                        |
| **`task:clean`**                    | Viteのmanifest.json削除                                   |
| **`task:optimize-images:watch`**    | 画像の差分監視&圧縮                                       |
| **`task:optimize-images:no-watch`** | 画像の圧縮(ビルド時など一度しか実行したいときに使用)      |
| **`task:export-wp-db`**             | ローカルDBエクスポート（./docker/mysql/initdb.sqlに出力） |
| **`task:import-wp-db`**             | ローカルDBインポート                                      |
| **`task:setup-wp`**                 | WordPressのセットアップ                                   |
| **`task:zip-theme`**                | WordPressテーマのzip圧縮（リポジトリのルートに出力）      |

#### ローカル環境 URL

| URL                           | 説明                                          | ID/PW            |
| ----------------------------- | --------------------------------------------- | ---------------- |
| http://localhost              | /distをドキュメントルートとしたローカルサイト |                  |
| http://localhost/wp-login.php | ローカル WordPress 管理画面                   | admin / password |
| http://localhost:8888         | ローカル phpMyAdmin                           |                  |

#### CSSのbackground-image: url() による画像・SVGアイコンの読み込み方法

画像の場合：  
`background-image: url('#{$images}/XXX.png');`  
出力：`/wp-content/themes/my-theme/assetes/images/`

SVGアイコンの場合：  
`background-image: url('/src/icon/XXX.svg');`  
出力：viteにより自動でbase64データのURL としてインライン化されます
