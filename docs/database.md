# DB設計（共通契約 v0.6・Q回答反映、物理DDL未検証）
## 1. 既存参照
コード上で確認したもの。DDL・型・制約・実接続は未確認。
| テーブル | キー候補・項目 | 用途 |
|---|---|---|
| t_shift | shift_ym, shift_type_cd, rev, open_flg, disabled_flg, last_modify | 公開対象。TShiftModel::editは3項目で更新。単一idはコードで確認できない。 |
| t_shift_staff | shift_ym, shift_type_cd, rev, staff_no, ability_cd | その時点の対応スタッフ・能力の保存。通知対象の確定抽出元（Q-001）。 |
| m_staff | staff_no, disabled_flg | スタッフ識別。スタッフ一覧の全取得・件数および通知対象抽出でdisabled_flg=0必須。両アプリでstaff_noを使用。 |
| m_staff_ability / m_staff_shift | staff_no, shift_type_cd | 現行スタッフ一覧の絞り込み。通知対象の抽出には使用しない。 |
## 2. 追加テーブル
t_staff_notifications（ユーザー提示の仮型を保持）
| カラム | 型（仮） | 内容 |
|---|---|---|
| notification_id | BIGINT | お知らせID（PK、AUTO_INCREMENT、ハッシュ化なし（Q-008確定）） |
| staff_no | INT | 対象スタッフID（既存m_staff.staff_noと対応） |
| notification_type | INT | お知らせ種別（公開=1を実装値とし既存定数との競合確認） |
| message | VARCHAR(500) | 表示メッセージ |
| read_at | DATETIME NULL | 確認日時。初期NULL |
| create_date | DATETIME | 登録日時 |
| create_user | VARCHAR(50) | 登録者 |
| last_modify | DATETIME | 編集日時 |
| last_modify_user | VARCHAR(50) | 編集者 |
## 3. 識別・索引・対象抽出
新定義は関連データIDを持たない。t_shiftへの単一キー追加や通知テーブルへの関連キー追加は行わない。通知1件はnotification_idで識別する。BIGINT AUTO_INCREMENTの連番を維持する（Q-008確定）。ハッシュ化・UUID追加なし。本人staff_noと組み合わせて認可。ブラウザへはIDを十進文字列として渡し精度喪失を防ぐ。staff_no, read_at, create_dateの索引を候補とする。通知行だけから公開リビジョンを確実に識別・重複判定することはできない。公開対象の状態判定と同一トランザクション内の排他で同一操作の重複を防ぐ。別rev公開・実際の再公開は新規INSERT、以前の通知は保持。対象はt_shift_staffの公開年月・タイプ・revに一致し、m_staffをstaff_noでINNER JOINしてm_staff.disabled_flg=0となるDISTINCT staff_no。無効・マスタ不在は除外（Q-009確定）。messageを一意キーとして扱わない。最終DDL・型・NULL・索引は実DBと照合する。
## 4. 読み書きの範囲
FIXIEのみDDLの管理元。公開処理でINSERT。パーソナルはSELECT（ログイン本人のstaff_no、read_at IS NULLを条件）とUPDATE（notification_id、ログイン本人のstaff_no、read_at IS NULLを条件）だけ。公開時はmessageを500文字以内とし、指定文言 `YYYY年MM月 シフトタイプ「○○」のシフトが新規公開されました`（MMは2桁、半角空白、句点なし、タイプ名を「」で囲む）をサーバー側で生成。初回・再公開とも同文言。read_at=NULL、create_date/create_userを同一現在日時・公開者のログインstaff_nameに設定。last_modify/last_modify_userの初期値は登録時と同じ（Q-002確定）。HOMEは通常表示時にSELECT、確認ボタン押下だけ非同期POSTでUPDATE。公開・INSERTは既存処理を維持。確認時はread_atとlast_modifyを同一時刻、last_modify_userを本人のログインstaff_nameに設定する。create_date/create_userは変更しない。操作者名の50文字制限も確認する。既読再操作は日時を上書きしない。HTMLに表示する値はエスケープ。
## 5. トランザクション・移行
共通DB確定。公開変更・対象抽出・INSERTを既存openShiftの同一接続・トランザクションに含め、1件でも失敗すれば全rollback。対象の競合を直列化し、フラグ変更前の公開状態を確認して二重登録防止。実際の再公開は新規登録。実DBのトランザクション対応・ロック・同一接続を検証する。DDLは一度だけ実行し両アプリより先に適用。隔離DBのみ実行可。本番スキーマ変更は別途人間承認。rollbackで通知履歴を無断削除しない。
## 6. トレーサビリティ
REQ/AC-003,004,005,006。Q-001,002,003,005,007回答済み。追加指定反映済み、Q-008/009/010回答済み。実DBスキーマと型・制約・文字コード・タイムゾーンは未検証。
