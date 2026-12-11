# 新規案件 初期設定テンプレート


- プロジェクト名:
- 目的:
- 対象利用者:
- 技術スタック: [未決定]
- 実行環境: [要確認]
- 外部サービス・既存DB: [要確認]
- セキュリティ/個人情報:
- 開発承認者:
- 承認方式: Markdownを人間が編集・プッシュ（例外は明示記録）
- 機能受け入れ方式: 長時間自律実装：最終に人間がまとめて確認し承認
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

## 承認ゲート
要件/AC承認 → 設計確認 → 依存順の自律実装・AIテスト → 自己レビュー・PR → 別Codexレビュー・CI → 利用者最終受け入れ・マージ。
