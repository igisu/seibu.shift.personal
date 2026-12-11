# Codex自律実装チェックポイント
- 依頼: FIXIE 3件改修
- リポジトリ: igisu/seibu.shift.personal
- 調査基点: main / 72cb13d0cae9673a374596e97b3d648fc29c852c
- 対象: FEAT-005〜006（FEAT-003共通DB契約参照）
- 状態: FEAT-005・006のPersonal単独検証完了。正式DDL・両repo結合および人間の最終受け入れは未実施。
## 作業ログ
2026-12-11: 主要ソースと既存文書の静的調査、要件案作成。コード・DDL・テスト実行なし。
2026-12-11: ユーザー提示の通知テーブル9カラム定義に更新（共通契約v0.2）。関連IDの論点を解消。監査項目・再公開の制御方法は確認待ち。
## 再開時チェック
承認済みREQ/AC、Q回答、両repo契約、Git差分、依存PR、実行環境確認。
## 人間確認待ち
本番DDL・最終受入れは未承認。残技術確認はrequirements.md §6。

2026-12-11: 共通契約v0.3へ更新。notification_id、staff_noへの名称変更を反映。ID対応の論点解消。監査規約・再公開等の確認は継続。

2026-12-11: Q-001〜007全A、Q-004上方フェードの補足を反映。共通契約v0.4。ユーザー回答完了、実装・DDL・テスト未実施。

2026-12-11: 追加指定4点反映（v0.5）。一覧disabled_flg=0、指定文言、message VARCHAR(500)、確認非同期POST必須。IDハッシュ化なし推奨、Q-008〜010確認待ち。ソース・DDL・テスト未実施。

2026-12-11: Q-008〜010全A・文言の括弧追加・確認ボタンのみ非同期を反映（v0.6）。Q回答完了、ソース・DDL・テスト未実施。

2026-12-11: ユーザーが受け入れ要件承認・Codex実装移行を明示。承認仕様基点 fafa81189e379357a14bf9cfc030edd834073076。担当FEAT-005〜006、FEAT-003契約参照、他repo状態を上書きしない。コード・DDL・テスト未実施。

## FEAT-005・006 実装チェックポイント

- 版照合。承認対象の本文は Personal `fafa81189e379357a14bf9cfc030edd834073076`。最新main `0f998ef354e4230c047b64ab8d120bd2b75a405b` を実装基点とした。[Personal PR #2](https://github.com/igisu/seibu.shift.personal/pull/2) のheadは `79048a6e65d41375dd0b0a7d140df21dc09ed1a8` で、mainとツリー一致。承認基点からの差分は承認状態・担当・記録運用の追記。REQ/ACの条件、Q回答、DB/API/アーキテクチャ・テスト期待値への影響なし。
- FIXIEの承認基点は `4443b0dd18af24f0b3a7ec202903b867da15a6d6`。参照したmainは `1f7a7d586efcb9eda9dc8a195dffaf604c6417af`。[FIXIE PR #3](https://github.com/igisu/seibu-fixie-php/pull/3) は承認記録。確認したブランチ・PRにFEAT-003の正式DDLとFEAT-004はなかった。両承認基点のDB/API/構成/テスト文書は一致。
- 実装順序はFEAT-003の契約 → FEAT-005（REQ/AC-005、TEST-011、012、016、021）→ FEAT-006（REQ/AC-006、TEST-013〜017、019〜022）。表示だけを先行公開すると確認操作が使えないため同一PR。TEST-022を、失われた成功応答と二重押下の証跡として実装前に追加。
- HOMEの既存シフト取得、ログインセッションと `LoginModel`、希望休のAxios/JSON通信、グローバルCSRFと `api/*` 除外、SCSSと生成CSS、PHPUnit SQLite設定を確認。確認経路は `/notifications/{id}/read` でグローバルCSRF対象。座標・透過率・高さはWeb Animations APIで変化させ、画面の既存Bootstrapスタイルを使用。
- 変更ファイル。Routes、Home/Notifications controller、StaffNotificationModel、HOMEビュー・通知部分ビュー・共通ログイン済みレイアウト、staff-notifications.js、PHP CI、SQLiteテスト、MariaDB/Chromiumフィクスチャとスクリプト、テスト台帳・進捗・手順・変更履歴。
- 2026-12-11、PHP 8.4.27 / CI4 4.6.0 / PHPUnit 10.5.44。 `php vendor/bin/phpunit --no-coverage` は9件32アサーションPASS。初回はテストの継承プロパティ衝突とヘルパー未読込を修正。 `find app tests -name '*.php' -print0 | xargs -0 -n1 php -l`、`node --check`（両JS）、`git diff --check` はPASS。
- 2026-12-11、MariaDB 11.8.9・Chromium 156。 `node tests/browser/staff-notifications.cjs` はTEST-011〜015、017、019〜022のPersonal範囲PASS。既存ログイン・ログアウト、カレンダー・シフト詳細、設定、希望休申請と取下げもPASS。TEST-014の未認証は認証行削除後の正当なCSRFトークンによる実リクエストでログイン誘導を確認。TEST-021のFIXIE側とTEST-016はNOT_RUN。
- 環境。Dockerビルドは容量不足で中断し、今回取得した未使用イメージを除去して復旧。PHP/MariaDBを作業ディレクトリに展開して検証。 `spark serve` の子プロセスへPHP拡張と設定が引き継がれるようPHPラッパーと隔離用.envを使用。
- 次工程。FIXIEの正式DDLと公開通知が用意されたら隔離DBでTEST-007およびTEST-016/021の両アプリ範囲を実行。手順はrunbook参照。実運用の共有接続・テナント境界・DB型は正式DDL反映前に人間確認。

- [Personal PR #3](https://github.com/igisu/seibu.shift.personal/pull/3) を作成。初回head `ac92b6f026bc2d7abbab1781f0225889d86232ee` の [PHP CI](https://github.com/igisu/seibu.shift.personal/actions/runs/48707404586) はPHP 8.4.28で9件32アサーションPASS。別Codexが、PHPセッション失効時は認証より先にCSRFが403を返すため、従来の応答判定ではログインへのリンクが出ないことを再現。403を受けた場合のログイン導線を追加し、Cookie削除からの実ブラウザ検証を追加。更新後のCI・再レビューは同PRに記録。

2026-12-11 Personalのお知らせカードのレイアウトをユーザー提示の画像に合わせて更新した。文言・日時の値・確認処理は従来どおり。変更は home/notifications.php と既存の pages/_home.scss。SCSSを一時コンパイルし、隔離MariaDBを使ったChromiumで幅320・360・1024pxの配置、未確認の表示、確認とエラー時の挙動を確認。PHP 8.4.28 の PHPUnit は9テスト・32アサーション成功。配布用CSSは既存のビルド手順で反映する。
