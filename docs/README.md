# FIXIE改修 ドキュメント案内
案件: 2026-12-11の3件改修。両リポジトリの共通契約はFIXIE側を正本とし、パーソナルにも同版を配置する。Q-001〜010回答済み、追加指定・補足反映済み、共通DB契約v0.6。2026-12-11 REQ/AC承認・実装移行指示済み、実装未開始。このrepoの担当はFEAT-005〜006。FEAT-001〜004は参照のみ（FEAT-003の共通DB契約に依存）。共通仕様はFIXIE正本、実装進捗・作業ログ・起動環境はrepo別管理。
## 最初に読む順番
1. ルート AGENTS.md
2. requirements.md / acceptance-criteria.md / requirement-review.md
3. database.md / architecture.md / api.md
4. development-standards.md / testing.md / autonomous-codex.md
5. test-cases.md / feature-progress.md / autonomous-progress.md / runbook.md
## 工程
| 工程 | 更新文書 | ゲート |
|---|---|---|
| 要件 | requirements, acceptance-criteria, requirement-review | 人間の要件・AC承認 |
| 設計 | database, architecture, api | 設計・DB契約確認 |
| テスト | test-cases, feature-progress | 期待値確定 |
| 自律実装 | コード・テスト・autonomous-progress | 依存順に実装、自己レビュー |
| PR・CI | feature-progress, change-log | 別Codexレビュー、CI |
| 最終検証 | 受け入れ台帳、PR | 人間の実機確認・最終承認・マージ |
共通標準・再利用ガイド・templatesは構造を再利用。旧配送案件の要件・承認・テスト結果は除去済み。
