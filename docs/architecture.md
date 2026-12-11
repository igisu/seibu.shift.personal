# システム構成 技術予備設計
状態: Q回答反映済み、詳細技術未検証。既存CI4構成を維持する。
## ARC-001 構成と責務
| 入口/機能 | 現行コード候補 | 改修 |
|---|---|---|
| スタッフ一覧 | app/Controllers/Staff.php, app/Entities/Screen/StaffListCondition.php, app/Models/StaffListModel.php, app/Views/staff/index.php | 保存済み条件なしの場合のみ初期ON。全パターンの取得・件数にm_staff.disabled_flg=0必須。明示OFF、GET指定・ページング・ソート・条件保持を検証。 |
| 月別勤務時間 | app/Controllers/WorkTime.php, app/Views/worktime/index.php, public/assets/scss/pages/worktime/_monthly.scss | theadは2段・rowspanあり。stickyのスクロール親、top、背景、z-index、列幅、コンパイル済CSSを確認。計算は変更しない。 |
| FIXIE公開 | app/Controllers/Shift.php::doOpen, app/Models/ShiftDetailModel.php::openShift, app/Models/Data/TShiftModel.php | 公開処理の既存トランザクションに通知登録を統合する。既存履歴・権限を維持。 |
| パーソナルHOME | app/Controllers/Home.php::index, app/Models/HomeModel.php, app/Views/home/index.php, app/Config/Routes.php | 本人未確認一覧、非同期確認POST（ページ全体再読込なし）、DB成功応答後の上方フェードアウト、既存ログイン境界。 |
## ARC-002 処理フロー
公開要求→既存認証・公開対象検証→同一トランザクションで公開対象を排他・変更前状態を確認→対象3キーのt_shift_staffとm_staffをstaff_noでINNER JOINしdisabled_flg=0のDISTINCT staff_no抽出→公開フラグ更新＋通知登録（初回・再公開共通の指定文言、登録・編集監査項目を設定）→コミット→既存結果表示。失敗時公開・通知全件rollback、既存エラー表示・ログ。パーソナルHOMEの通常表示→本人未読取得→確認ボタン押下時のみ非同期確認POST→本人条件でread_at・last_modify・last_modify_user更新（登録情報は維持）→成功応答後のみ上方フェードアウト・残りを詰める・0件なら欄非表示。失敗時は表示維持。通知を読み込むだけで更新しない。FIXIE公開・通知INSERT・HOME取得の新規非同期化は行わない。
## ARC-003 責務分離
Controllerは認証・入力・レスポンス。モデル/ユースケースは抽出・公開/確認の順序・エラー。データアクセスは既存Dataモデル方式を参照。同一DB契約を共有し、他のシステム境界やPythonは変更しない。テストではDBと時刻を隔離。
## ARC-004 例外・セキュリティ
未認証・他人ID・CSRF・不正値・DB障害・同時公開/確認を扱う。パーソナルの staff_no はログイン情報から取得し、クライアント指定のstaff_noを信用しない。確認更新はnotification_id・本人staff_no・未確認条件で限定する。通知のHTMLエスケープ。IDハッシュ化なし（Q-008確定）；BIGINTはクライアントで十進文字列。既存api/*はCSRF除外のため新規確認経路ではCSRFを必ず適用。実DB情報や秘密をGitに記録しない。
## ARC-005 依存・展開
FEAT-001/002独立。FEAT-003→004/005→006→両アプリ結合。DB変更は先行適用、人間の許可を要す。PR相互参照と別Codexレビュー、CI、最終人間受入れ。Q-001〜010回答済み。実DB、既存UI規約と実行環境を照合して詳細設計。
