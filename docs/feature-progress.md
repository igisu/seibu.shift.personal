# 機能実装・テスト・利用者受け入れ台帳
両repo共通ID。このrepoではFEAT-005〜006のみ状態・実装証跡を更新する。FEAT-001〜004は参照専用で、相手repoのPRを参照する。人間の最終受け入れはAIが記録しない。
| FEAT-ID | 機能 | 担当 | REQ/AC | TEST | 依存 | 状態 |
|---|---|---|---|---|---|---|
| FEAT-001 | 初期チェック | FIXIE | 001 | 001〜004 | なし | 他repo担当・参照のみ |
| FEAT-002 | 2段ヘッダ | FIXIE | 002 | 005〜006 | なし | 他repo担当・参照のみ |
| FEAT-003 | DB契約v0.6/DDL | FIXIE主、Personal参照 | 003 | 007 | 実DB照合・DDL確認 | 他repo担当・参照のみ |
| FEAT-004 | 公開通知生成 | FIXIE | 004 | 008〜010,016,018,021 | 003 | 他repo担当・参照のみ |
| FEAT-005 | HOME未読表示 | Personal | 005 | 011〜012,016,021 | 003 | 利用者確認待ち |
| FEAT-006 | 確認 | Personal | 006 | 013〜017,019〜022 | 005 | 利用者確認待ち |
## 実施記録
担当FEATごとに変更ファイル・コミット・PR・自動テスト結果・CI・独立レビュー・人間確認日/者・受け入れ・残課題を追記。自律実装中に人間の逐次受入れは待たない。仕様承認・権限・最終受入れは必須。

| FEAT | 実装・検証証跡 | PR・レビュー |
|---|---|---|
| FEAT-005 | HOME取得と通知表示。TEST-011、012、021のPersonal範囲 PASS。TEST-016 NOT_RUN | [Personal PR #3](https://github.com/igisu/seibu.shift.personal/pull/3)。自己レビュー済み。CI・独立レビューは同PRの最新headの記録を参照 |
| FEAT-006 | 非同期確認、本人認可、監査項目更新と上方フェード。TEST-013〜015、017、019〜022のPersonal範囲 PASS。TEST-016 NOT_RUN | [Personal PR #3](https://github.com/igisu/seibu.shift.personal/pull/3)。独立レビューのPHPセッション失効時の復旧導線を反映。CI・再レビューは同PRの最新headの記録を参照 |
