# DB予備設計（共通契約 v0.3・未承認）
## 1. 既存参照
コード上で確認したもの。DDL・型・制約・実接続は未確認。
| テーブル | キー候補・項目 | 用途 |
|---|---|---|
| t_shift | shift_ym, shift_type_cd, rev, open_flg, disabled_flg, last_modify | 公開対象。TShiftModel::editは3項目で更新。単一idはコードで確認できない。 |
| t_shift_staff | shift_ym, shift_type_cd, rev, staff_no, ability_cd | その時点の対応スタッフ・能力の保存。対象候補（Q-001）。 |
| m_staff | staff_no, disabled_flg | スタッフ識別・有効判定候補。両アプリでstaff_noを使用。 |
| m_staff_ability / m_staff_shift | staff_no, shift_type_cd | 現行スタッフ一覧の絞り込み。通知対象への採用は別判断。 |
## 2. 追加テーブル
t_staff_notifications（ユーザー提示の仮型を保持）
| カラム | 型（仮） | 内容 |
|---|---|---|
| notification_id | BIGINT | お知らせID（PK、自動採番案） |
| staff_no | INT | 対象スタッフID（既存m_staff.staff_noと対応） |
| notification_type | INT | お知らせ種別（公開=1案、要確認） |
| message | VARCHAR(200) | 表示メッセージ |
| read_at | DATETIME NULL | 確認日時。初期NULL |
| create_date | DATETIME | 登録日時 |
| create_user | VARCHAR(50) | 登録者 |
| last_modify | DATETIME | 編集日時 |
| last_modify_user | VARCHAR(50) | 編集者 |
## 3. 設計上の保留
新定義は関連データIDを持たない。t_shiftへの単一キー追加や通知テーブルへの関連キー追加は行わない。通知1件はnotification_idで識別する。staff_no, read_at, create_dateの索引を候補とする。通知行だけから公開リビジョンを確実に識別・重複判定することはできない。公開対象の状態判定と同一トランザクション内の排他で重複を防ぐ案をQ-003で確認する。messageを一意キーとして扱わない。最終DDL・型・NULL・索引は実DB確認後に承認する。
## 4. 読み書きの範囲
FIXIEのみDDLの管理元（提案）。公開処理でINSERT。パーソナルはSELECT（ログイン本人のstaff_no、read_at IS NULLを条件）とUPDATE（notification_id、ログイン本人のstaff_no、read_at IS NULLを条件）だけ。公開時はmessageを200文字以内とし、read_at=NULL、create_date/create_userを登録時刻・公開操作者に設定。last_modify/last_modify_userの初期値は登録時と同じとする案（既存監査規約を確認）。確認時はread_atとlast_modifyを同一時刻、last_modify_userを本人のログイン情報から設定する案。create_date/create_userは変更しない。操作者名の50文字制限も確認する。既読再操作は日時を上書きしない案。HTMLに表示する値はエスケープ。
## 5. トランザクション・移行
共通DBかつトランザクション対応なら公開変更・対象抽出・INSERTを同一接続・トランザクションに含める。公開対象の競合を直列化し、状態判定で重複を防ぐ案。明示的な再公開と二重送信の区別はQ-003で確定する。別DBなら原子性を保証できないため別設計の承認が必要。DDLは一度だけ実行し両アプリより先に適用。隔離DBのみ実行可。本番スキーマ変更は別途人間承認。rollbackで通知履歴を無断削除しない。
## 6. トレーサビリティ
REQ/AC-003,004,005,006。Q-001,002,003,005,007未決定。実DBスキーマと型・制約・文字コード・タイムゾーンの照合後承認。
