# AGENTS.md — FIXIE 3件改修
## 1. 目的と適用
このリポジトリの既存CI4アプリに限定した改修。担当はFEAT-005〜006（Personal）。FEAT-001〜004はFIXIE担当であり参照のみ。共通DBのDDL管理元はFIXIE repoのみ。隔離テスト用にFIXIE側の承認済みDDLを利用してよいが、独自の本番マイグレーションを作成・実行しない。関連repo: igisu/seibu-fixie-php と igisu/seibu.shift.personal。
## 2. 読む順番
docs/README.md、requirements.md、acceptance-criteria.md、requirement-review.md、database.md、architecture.md、api.md、development-standards.md、testing.md、test-cases.md、feature-progress.md、autonomous-codex.md、autonomous-progress.md、runbook.md（すべてdocs配下）。
## 3. 承認ゲート
2026-12-11のユーザー発言によりREQ/AC-001〜006の受け入れ要件を承認、Codex自律実装への移行を指示済み。承認対象版はdocs/requirements.md §7参照。個別の未承認設計・本番DDL・最終受入れは別ゲート。Q未決定に依存するFEATは停止。過去の承認を転記しない。自律モードを開始指示で明示した場合、技術検証後に次のFEATへ進む。人間の最終承認・マージは省略しない。
## 4. 実装標準
既存コードを調査して最小差分。責務分離、入力検証、認可、CSRF、HTMLエスケープ、DBトランザクション、重複・同時実行を検証。既存機能・外部API・Pythonを無関係に変更しない。
## 5. DBと安全
DB変更前にdocs/database.md再読。承認済みDDLのみ隔離DBで実行。本番・既存DBの書込/DDL、機密データ送信、破壊操作、権限変更は禁止（別承認）。接続秘密をGitに記録しない。
## 6. テストと記録
実装前にTEST-IDと期待値を確認。既存テスト、単体、結合、ブラウザ、両repo E2Eを実行可能な範囲で実施。実測・コマンド・環境・SHAを記録。NOT_RUNをPASSにしない。失敗を隠すためのテスト削除は禁止。チェックポイントで再開可能にする。feature-progress.mdは自repo担当の状態だけを更新し、他repoの状態はPR証跡への参照とする。autonomous-progress.mdと実装変更履歴はrepo固有。共通仕様を無断で変更・他repoの進捗で上書きしない。
## 7. PRとレビュー
独立した変更単位、自己レビュー、PR、別Codexレビュー、CI、最終人間確認・マージ。両repoの依存PRと共通DB契約を相互参照。人間に代わり承認・マージしない。自動マージしない。
## 8. 停止条件
未承認の仕様・権限、矛盾、実DB未確認で安全な実装不可、環境制約で必須検証不能等。可能な独立作業は進め、未解決・未検証を明示。
