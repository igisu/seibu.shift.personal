# 次のAIドリブン開発での再利用ガイド


## 1. 文書を「共通標準」と「案件固有」に分ける

| 区分 | 再利用するもの | 扱い |
|---|---|---|
| **共通標準** | `AGENTS.md` の汎用ルール、`docs/development-standards.md`、`docs/testing.md` | 新案件へコピーし、組織・言語・承認方式に合わせ最小限調整 |
| **案件別テンプレート** | `docs/templates/` のひな形 | ID・例文を案件用に初期化し、未承認から開始 |
| **案件固有** | `docs/requirements.md`、`docs/acceptance-criteria.md`、`docs/database.md`、`docs/api.md`、`docs/architecture.md`、`docs/requirement-review.md`、`docs/feature-progress.md`、`docs/change-log.md`、実装コード | **別案件へ内容を流用しない**。必要なら構造だけ参照 |

> 既存の `AGENTS.md` には案件固有の前提が含まれる。**そのまま無条件にコピーせず**、共通標準部分だけを抽出すること。

## 2. 新案件の標準手順

1. リポジトリを作り、`AGENTS.md` と共通標準、テンプレートを配置する。
2. 人間が業務要望を提示。AIがREQ-ID、未決定事項、依存、リスクを整理する。
3. AIがAC-IDとTEST-IDを作成。人間が要件・ACを承認する。
4. AIが責任分離・外部境界・API/DB/画面を設計。必要な承認を得る。
5. AIが機能をFEAT-IDに分割し、依存順に実装・自動テスト・手動確認手順を提供する。
6. 自律モードでは技術検証後に次FEATへ進み、人間の受け入れは最終へまとめる。
7. 全機能の完了後、結合・E2E・最終受け入れを行う。未検証事項は明示して残す。

## 3. AIへの開始指示例

```text
AGENTS.md、docs/development-standards.md、docs/testing.md を先に読んでください。
この案件の要望から要件定義・受け入れ条件・テストケースを作成してください。
承認済み要件に対し長時間自律実装モードで、実装・自動テスト・自己レビューを依存順に進め、PRと別レビュー、CI、最終人間承認を行ってください。未実行テストをPASSと記録しないでください。
```
