# 新規案件 初期設定テンプレート

> **[新案件]** 各項目を新案件の情報で埋める。実装モード、承認方式、PRの最終取り込み先、参照する設計原本を明記する。要件・ACの承認と実装開始は未承認から始める。

- [要編集] プロジェクト名:
- [要編集] 目的:
- [要編集] 対象利用者:
- [要編集] 技術スタック: [未決定]
- [要編集] 実行環境: [要確認]
- [要編集] 外部サービス・既存DB: [要確認]
- [要編集] セキュリティ/個人情報:
- [要編集] 開発承認者:
- [要編集] 承認方式: Markdownを人間が編集・プッシュ（例外は明示記録）
- [要編集] 機能受け入れ方式: FEATごとに人間が手動確認し承認
- 要件・AC状態: 承認待ち
- 実装開始: 未承認

## 必須ドキュメント
- `AGENTS.md`：AIの基本指示
- `docs/development-standards.md`：実装と機能承認の共通標準
- `docs/testing.md`：テスト共通標準
- `docs/requirements.md`：REQ-ID、未決定事項
- `docs/acceptance-criteria.md`：AC-ID
- `docs/test-cases.md`：TEST-ID、入力、期待値
- `docs/feature-progress.md`：FEAT-ID、受け入れ台帳
- `docs/change-log.md`：変更履歴
- `docs/architecture.md`：責務と外部境界（必要時）
- `docs/api.md`、`docs/database.md`、画面設計：対象システムに必要なもののみ

## [要編集] 承認ゲート
要件/AC承認 → 設計確認 → 機能単位の実装・AIテスト → 利用者手動確認・受け入れ → 次機能 → 最終検証。
