# Codex自律実装チェックポイント

> **[新案件]** 旧タスク・ブランチ・作業ログを初期化し、新案件の再開用記録を開始する。

> このファイルは長時間タスクの再開用作業メモです。承認済み仕様やテスト結果の正本を置き換えません。
> 初期状態：未着手。過去のテスト結果を現在の実行結果として扱わないこと。

## タスク
- [要編集] 依頼内容：未設定
- [要編集] 開始ブランチ／コミット：未確認
- [要編集] 対象REQ・AC・FEAT：未設定
- [要編集] 実行環境・制約：未確認

## 作業ログ
| 時点 | 対象FEAT | 変更ファイル | テストコマンドと実結果 | 残課題・次の一手 |
|---|---|---|---|---|
| 初期 | 未着手 | なし | NOT_RUN | タスク開始時に資料と実装を照合 |

## 再開時チェック
- [ ] AGENTS.md と docs/autonomous-codex.md を再読
- [ ] git status と差分を確認
- [ ] 関連する requirements / acceptance-criteria / database / api を再読
- [ ] 既存のテスト結果を実行ログと照合
- [ ] 未完了タスクから再開

## 人間確認待ち
- なし（タスク開始前）

## [削除] 2026-11-26 再実装
- 基点 main: `1bfbd33a96acdc6529f3189b95aa22164aa973cf`。試作承認代理記録を含む仕様スナップショット: `e02c97f1defc7cab1f919e7ae0da2d9de5961597`。対象文書は基点まで差分なし。別個の承認コミットは取得できず、試作のチャット例外記録を使用。
- `codex/rebuild-planning` / FEAT-001。Python計算ドメイン、PHP条件検証、CI、TEST-R201〜206。Python 7件PASS、PHPローカルNOT_RUN（未導入）。
- 後続: ソルバーと条件別結果、非同期API、配送データ準備と画面。REQ/AC-026とDB予備設計の住所フォールバック方針に矛盾があるため要確認。実DB、実認証、実地図、XAMPPは未検証。
- `codex/rebuild-solver` / FEAT-010/011/012。OR-Tools両方式・比較と取消。TEST-R211〜214を含むPython 17件PASS。次は非同期ジョブと内部API。
- `codex/rebuild-job-api` / FEAT-013/014。単一ジョブ・進捗・取消・メモリ内結果とFlask API。TEST-R221〜224、Python 25件PASS。後続はPHP連携と画面。
- `codex/rebuild-delivery` / FEAT-020/022/023。読取境界、集約、架空行列で最適化入力を組み立てる。TEST-R231〜233。ローカルPython回帰7件PASS、PHPはCI。通常住所フォールバックの仕様差は要確認（実装はmainのREQ/AC-026に従う）。次は画面との結合。
- `codex/rebuild-mock-ui` / FEAT-018/021/028/029。架空データで条件入力、進捗と取消、結果比較、模式図を表示。TEST-R241/242。実SQL Server、実認証、実地図、XAMPP、OPEN-006の入力範囲確定は未検証。
- `codex/rebuild-road-matrix` / FEAT-008。OSRM互換行列の注入契約と検証。TEST-R251/252を含むPython 10件PASS。提供元・距離可用性・最大規模・分割・実通信・端数変換は未確定／未検証。試作画面へは実接続なし。
- `codex/rebuild-geocode` / FEAT-006。住所候補の粒度判定・一時障害のみ再試行。TEST-R261/262を含むPython 11件PASS。実接続、Nominatimのレスポンスからの粒度分類、再試行間隔・回数設定は未確定／未検証。
