# DB予備設計（共通契約 v0.1・未承認）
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
| id | BIGINT | お知らせID（PK、自動採番案） |
| staff_id | INT | 対象スタッフID（staff_noとの対応はQ-002） |
| notification_type | INT | お知らせ種別（公開=1案、要確認） |
| reference_id | BIGINT | 関連データID。複合キーとの対応未決定。 |
| message | VARCHAR(500) | 表示メッセージ |
| read_at | DATETIME NULL | 確認日時。初期NULL |
| created_date | DATETIME | お知らせ登録日時 |
| updated_at | DATETIME | 更新日時 |
## 3. 設計上の保留
既存のt_shiftに単一キーを推測で追加しない。reference_idの候補は、公開イベントID（別テーブルが必要）、NULL許容＋明示的な複合キー列、既存に単一IDがあればそのID。任意の数値連結は衝突・上限・再公開に注意し採用しない。最終DDL・一意制約はQ-002/003承認後。staff_id, read_at, created_dateの索引候補、発行単位＋staff_id＋種別の重複防止制約を検討。
## 4. 読み書きの範囲
FIXIEのみDDLの管理元（提案）。公開処理でINSERT。パーソナルはSELECT（本人かつread_at IS NULL）とUPDATE（id、ログイン本人のstaff_id、read_at IS NULLを条件）だけ。read_atとupdated_atを同一時刻で更新。既読再操作は日時を上書きしない案。HTMLに表示する値はエスケープ。
## 5. トランザクション・移行
共通DBかつトランザクション対応なら公開変更・対象抽出・INSERTを同一接続・トランザクションに含める。公開対象の競合を直列化して重複を防ぐ。別DBなら原子性を保証できないため別設計の承認が必要。DDLは一度だけ実行し両アプリより先に適用。隔離DBのみ実行可。本番スキーマ変更は別途人間承認。rollbackで通知履歴を無断削除しない。
## 6. トレーサビリティ
REQ/AC-003,004,005,006。Q-001,002,003,005,007未決定。実DBスキーマと型・制約・文字コード・タイムゾーンの照合後承認。
