# 変更履歴

> **[新案件]** 旧案件の変更記録を元案件に保管し、新案件の変更が発生したときに記入する。

| 変更ID | 日付 | 変更対象・理由 | 対応 | 変更と検証 | 承認 | 差分 |
|---|---|---|---|---|---|---|
| CHG-R201 | [削除] 2026-11-26 | 計算条件のPythonドメインとPHP入力境界、両言語CI、検証台帳を再構築 | FEAT-001 / REQ・AC-007/008/015/020〜022/024/029/044/058 | 文書のみのmainに実装とテストを追加。Python 7件PASS、PHPはCIで確認 | 試作の承認範囲。利用者確認待ち | [差分](https://github.com/igisu/delivery-route-optimizer2/compare/main...codex/rebuild-planning) |
| CHG-R211 | [削除] 2026-11-26 | OR-Tools両方式、比較、キャンセル | FEAT-010/011/012 | ソルバーを追加し全列挙オラクルで比較。Python 17件PASS | 利用者確認待ち | [差分](https://github.com/igisu/delivery-route-optimizer2/compare/codex/rebuild-planning...codex/rebuild-solver) |
| CHG-R221 | [削除] 2026-11-27 | 単一実行枠とFlask内部API | FEAT-013/014、AC-030/031/053 | 進捗、取消、結果の破棄をテスト。Python 25件PASS | 利用者確認待ち | [差分](https://github.com/igisu/delivery-route-optimizer2/compare/codex/rebuild-solver...codex/rebuild-job-api) |
| CHG-R231 | [削除] 2026-11-26 | SQL SELECT境界、集約、経路入力 | FEAT-020/022/023、REQ・AC-001/009〜013/026〜028/034/058/060 | PHPスタブ検証をCIに追加 | 利用者確認待ち | [差分](https://github.com/igisu/delivery-route-optimizer2/compare/codex/rebuild-planning...codex/rebuild-delivery) |
| CHG-R241 | [削除] 2026-11-26 | CI4架空データ画面、内部クライアント、ブラウザCI、利用者手順 | FEAT-018/021/028/029、TEST-R241/242 | 両計算方式を画面から確認できる入口を追加 | 利用者確認待ち | [差分](https://github.com/igisu/delivery-route-optimizer2/compare/codex/rebuild-job-api...codex/rebuild-mock-ui) |
| CHG-R251 | [削除] 2026-11-26 | OSRM Table互換境界とスタブ | FEAT-008 / REQ・AC-009/028/034 | 方向別行列の取得契約。Python 10件PASS | 利用者確認待ち | [差分](https://github.com/igisu/delivery-route-optimizer2/compare/codex/rebuild-planning...codex/rebuild-road-matrix) |
| CHG-R261 | [削除] 2026-11-26 | 住所候補の粒度判定・一時障害再試行 | FEAT-006 / REQ・AC-013/028/033/035/036/060 | スタブ入力に対する採用・除外判定。Python 11件PASS | 利用者確認待ち | [差分](https://github.com/igisu/delivery-route-optimizer2/compare/codex/rebuild-planning...codex/rebuild-geocode) |
