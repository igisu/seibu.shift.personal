# ドキュメント案内（現在のリポジトリ構成）

> **[新案件]** 新案件の案内に差し替え。展開先に合わせて文書パス（このリポジトリは直下、本文例は `docs/` 配下）を修正し、ルートの `AGENTS.md` を用意する。実装モードと承認ゲートは案件で選んだ運用にそろえる。 各文書を `[新案件]` で検索すると、記入・差し替え・初期化の箇所を確認できる。

- `[削除]` は新案件へ展開するときに除く旧案件の項目。見出しに付く場合は、その節の本文と配下を含む。
- `[要編集]` は新案件の値・仕様・運用に合わせる項目。表では、印のある行が対象。

## [要編集] 最初に読む順番

1. `AGENTS.md` — AIの作業ルールと承認ゲート
2. `docs/reuse-guide.md` — 共通標準と案件固有資料の区別、新案件への再利用
3. `docs/development-standards.md` — **機能ごとに実装・テスト・利用者確認・受け入れ**
4. `docs/testing.md` — TEST-ID、責任分離、テスト実施・証跡
5. `docs/feature-progress.md` — この案件のFEAT別進捗・利用者受け入れ台帳

## 工程ごとの文書

| 工程 | 参照 | 更新するファイル | ゲート |
|---|---|---|---|
| 要件 | `requirements.md`、`requirement-review.md` | `requirements.md`、`acceptance-criteria.md` | 人間が要件・ACを承認 |
| 設計 | `requirements.md`、`development-standards.md` | `architecture.md`、`database.md`、`api.md`、必要な画面設計 | 設計確認 |
| テスト設計 | `acceptance-criteria.md`、`testing.md` | `test-cases.md`、`feature-progress.md` | 期待結果の明確化 |
| [要編集] 機能実装 | 承認済み仕様、`development-standards.md`、`testing.md` | コード、テスト、`feature-progress.md` | **AIテスト→人間の動作確認・機能受け入れ** |
| [要編集] 次の機能 | `feature-progress.md` | 次のFEATのコード・テスト | **前FEATの受け入れが必要** |
| 最終検証 | AC・TEST・FEAT台帳 | 受け入れ結果、`change-log.md` | 最終受け入れ |

## 共通標準・テンプレート

- 共通: `development-standards.md`、`testing.md`
- 再利用手引き: `reuse-guide.md`
- ひな形: `templates/project-start.md`、`templates/feature-checklist.md`
- 案件固有: その他の `requirements.md`、`database.md`、`api.md`、`architecture.md`、`feature-progress.md`、`change-log.md` 等

画面がある場合は必要に応じて画面設計とモックアップを追加する。画面を持たないAPI・バッチでは不要。存在しないディレクトリやファイルを既存資料として参照しない。

**最新の進捗は `feature-progress.md` を参照すること。** この案内には個別FEATの状態を固定記載しない。


## [要編集] Codex長時間自律実装モード（明示指定時のみ）

`AGENTS.md` 第13・14節と `docs/autonomous-codex.md` に従う。`docs/autonomous-progress.md` は中断・再開用の作業記録とする。`docs/test-cases.md` はテスト設計時から、`docs/change-log.md` は変更確定時から新たに記入する。初期状態では両ファイルは空であり、旧案件のテスト結果・変更履歴を新規実行結果として転記しない。
