# Personalの起動・検証手順

## 確認済み環境

PHP 8.4.27、CI4 4.6.0、MariaDB 11.8.9、Chromium 156。PHP拡張はintl、mbstring、mysqli、sqlite3、PHPUnitのXML関連拡張。CSSは既存のビルド済みファイルを使用する。ログイン・ログイン済み画面が参照する `public/assets/vendor` はGit管理外。手元の通常の静的アセットを配置する。隔離検証ではBootstrap 5.3.3、Bootstrap Icons 1.11.3、Flatpickr 4.6.13、Axios 1.13.2を既存ビューが指定するパスに置いた。ログイン画面は `bs5.3/css/bootstrap.css`、ログイン済み画面は `bs5.3/css/bootstrap.min.css` を参照する。

## PHPの自動テスト

```sh
composer install --no-interaction --prefer-dist
find app tests -name '*.php' -print0 | xargs -0 -n1 php -l
composer test -- --no-coverage
```

PHPUnitはCI4のテストグループのSQLiteインメモリDBを使用。PRの作成・更新時にPHP CIで上記を実行する。

## MariaDBとChromiumのPersonal単独検証

1. テスト専用MariaDBを起動し、空の `personal_fixture` DBを作る。 `mariadb --no-defaults --socket="$PERSONAL_TEST_DB_SOCKET" -uroot personal_fixture < tests/browser/fixture.sql` を隔離インスタンスだけに実行する。通知テーブルは契約v0.6のテスト専用フィクスチャ。試行ごとに新しい隔離DBを用意する。
2. ローカルの `.env` で `app.baseURL = 'http://127.0.0.1:8766/'`、`CI_ENVIRONMENT = production`、`database.default.hostname`・`port`・`database`・`username`・`password` を隔離DBに設定する。アプリ用DBユーザーにはテストDB内のSELECT、INSERT、UPDATE、DELETEだけを許可する。 `php spark serve --host 127.0.0.1 --port 8766` で起動する。ユーザー領域のPHPラッパーを使う場合は `--php` で同じラッパーを指定する。
3. ChromiumとNode.jsを用意する。別の作業ディレクトリに `npm install --prefix "$PERSONAL_TEST_TOOLS" playwright-core` でインストールし、 `NODE_PATH="$PERSONAL_TEST_TOOLS/node_modules"` を設定する。 `PERSONAL_TEST_DB_SOCKET` は隔離DBのソケット、必要に応じ `CHROMIUM_BIN` と `MARIADB_BIN` を各バイナリパスに設定して `node tests/browser/staff-notifications.cjs` を実行する。スクリプトは障害再現のため隔離DBにトリガーを作り、架空スタッフの認証行を削除する。
4. 通知取得と確認の通信を観測する。HOMEへの通常ナビゲーションで表示し、確認クリック時のPOSTだけを追加通信として観測する。既存の希望休は申請・取下げを実際に行い、カレンダー、シフト詳細、あなたの設定も確認する。

## 人間による実機確認

1. テスト用スタッフA（`fake-a` / `fake-pw`）でログインする。メニュー下・月切替上に未確認2件が日時の新しい順（同時刻はID降順）に表示され、月移動後も2件ある。別スタッフや既確認の通知は表示されない。
2. 1件ずつ「確認」を押す。成功後に上方へ約300msでフェードし、残りが詰まる。全件確認すると欄が消え、ページ遷移は起きない。ログアウトして再ログインしても消えたまま。スタッフB（`fake-b` / `fake-pw`）の通知は残る。動きの軽減を有効にしている場合は即時に消える。
3. 開発者ツールで確認POSTだけをブロックして「確認」を押す。失敗メッセージが表示され、行が残る。ブロックを解除して再操作できる。テスト用の障害操作は隔離環境のみで行う。

## FIXIEとの両アプリ結合・展開

TEST-007の正式DDL、TEST-016、TEST-021のFIXIE範囲は未実施。FIXIE側のFEAT-003のDDLを空の隔離共有DBへ先に適用し、FIXIEのFEAT-004とPersonalのFEAT-005・006を同じDBに接続する。FIXIEで架空シフトを2名へ公開し、通知の登録件数と監査列を確認する。Personalに両名でログインし、Aだけ確認してDBで対象1行の監査更新、Bの未確認維持、Aの再ログイン後の非表示を確認。準備が揃い次第、取り込み・展開はFEAT-003のスキーマ適用を先行し、FEAT-004とPersonalを揃えて行う。本番DDLと最終受入れは人間の承認が必要。
