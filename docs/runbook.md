# 試作の起動・検証

> **[新案件]** 実行環境、起動・テストコマンド、手動確認手順、必要な設定と未検証事項を新案件用に記入する。

## [削除] 今回の実装範囲

開始HEAD `1bfbd33` は仕様文書の基点。
PHP/CI4が配送データ参照・集約・入力組立・所有権を担当、Python/Flaskがメモリ内ジョブ・OR-Toolsを担当する。
現在のWeb入口は**架空データ専用**。SQL Serverや実住所の外部送信には接続していない。
地図はローカル同梱Leafletで架空座標と模式線を表示する。背景タイル・実道路形状は未接続であり、AC-017等の業務的達成とは扱わない。

## [要編集] 準備

- Python 3.12以上、PHP 8.2以上（intl/mbstring/curl等CI4必要拡張）、Composer。
- `python -m venv .venv` → 仮想環境を有効化 → `python -m pip install -r python/requirements.txt`。
- `cd php` → `composer install --no-dev`。
- `php/writable/cache, logs, session, debugbar` がWebサーバーから書込可能であること。SQL Serverは不要。
- Flask/Apache双方に同じ`ROUTE_INTERNAL_TOKEN`を32文字以上のランダム値で設定。Gitに含めない。
- Flask接続先はPHPの`ROUTE_INTERNAL_URL=http://127.0.0.1:5055`。リダイレクト禁止・ループバックIPのみ。
- Pythonは`python python/run.py`。単一プロセス、自動リロード無効。通常は各条件10秒の探索。
- PHPに`ROUTE_MOCK_UI_ENABLED=1`を設定。HTTP接続元が127.0.0.1/::1の場合のみ画面・操作を許可。
- XAMPP/ApacheのDocumentRootを`php/public`へ設定し、mod_rewriteを有効化。プロジェクト全体を公開しない。
- CI4の`app.baseURL`（例 `http://127.0.0.1:8080/`）と`app.indexPage=''`を実際のApache URLに設定。
  Apacheが環境変数を受け継ぐよう設定するか、Git管理外の`php/.env`を使う。
- 実環境ではCI_ENVIRONMENT=productionを使用する。モック画面も本番公開しない。

## [要編集] 手動確認（全て人間判定は未実施）

1. `/`を開く。架空出荷4件である旨と永続保存しない旨が表示される。
2. 再編成型・最大2台・60分・作業5分・08:00で計算。4条件の進捗後、案タブ・車両別の明細・帰着が表示される。
3. お届け先住所未登録、コース未設定の警告と、方式別の対象件数差を確認。
4. 車両セレクトと一覧の「この車両を地図に表示」で模式図の対象が切り替わり、番号クリックで到着・作業終了が表示される。
5. 既存コース型・時間上限1分で再計算。初期選択の実行可能案なし、参考案タブを選ぶと超過時間を表示。折りたたみを開いて確認。
6. 最大10台で開始しキャンセル。停止中は新規開始不可、停止後の結果表示なし。
7. 再計算時には旧結果を破棄。新しいブラウザセッションから他のジョブ操作は403。
8. 画面を閉じる・再読み込み後は自動結果復元しない。再度計算する。

実測結果・判定・確認者・日付：人間が記入する。

## [要編集] 自動テスト

```sh
PYTHONPATH=python python -m unittest discover -s python/tests -v
php php/tests/test_delivery.php
php php/tests/test_assembler.php
php php/tests/test_conditions.php
```

PHPがPATHにない場合は`PHP_BINARY`を実行可能ファイルの絶対パスに設定。未提供ならPHP→Flask結合テストはSKIPになる。

ブラウザテストはNode.jsも必要：

```sh
npm ci
npx playwright install chromium
PYTHONPATH=python python tests/browser_harness.py
```

ハーネスは`work/`を証跡用に使用する。クラウド検証に限り、CI4をPHP組込サーバーで起動する（XAMPPの代替採用ではない）。
テスト用探索時間は0.1秒。Flask、PHP、ブラウザの実通信はループバックのみ。実DB/外部API通信は行わない。
WindowsではPYTHONPATHなど環境変数の設定をPowerShellの`$env:PYTHONPATH='python'`等に読み替える。

## [削除] 内部APIの今回の技術契約

`docs/api.md`のローカル試作契約に対応。BearerトークンはPHPとFlaskの間だけで使用する。

## [削除] 残るゲート

実DBのSELECT権限/一意性/スキーマ・索引、実ログインまたは信頼済み企業部署スコープ、外部サービスの利用条件・精度・呼出制限・住所送信許可、実道路地図、XAMPP結合、人間の業務受け入れ。
公開Nominatim/OSRMを既定で呼ばず、30配送先規模の外部通信や料金発生を承認済みと扱わない。
