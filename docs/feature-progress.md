# 機能単位の実装・テスト・利用者受け入れ台帳

> **[新案件]** 旧FEAT・コミット・PR・受け入れ結果を引き継がず、新案件のFEATを未着手・未受け入れから登録する。

このファイルは**プロジェクト固有の運用記録**。別案件では空のテンプレートから開始する。

| FEAT-ID | [削除] 機能 | 対応要件 | 状態 | AIテスト | 利用者確認 | 実装参照 |
|---|---|---|---|---|---|---|
| FEAT-001 | [削除] 計算条件の入力検証・生成・配送案整理 | REQ-020〜024/029/044/058 | **受け入れ済み** | テストコードあり、AI側実行未確認 | 利用者が成功を報告し明示承認 | `python/route_optimizer/planning.py` |

| FEAT-002 | [削除] 配送明細の得意先単位集約（DB非接続） | REQ-011/012/013/058 | **受け入れ済み** | 簡易環境で7件PASS、利用者がテスト確認 | 2026-11-13 明示承認 | `python/route_optimizer/shipments.py` |
| FEAT-003 | [削除] 得意先・部署マスタの件数と営業所住所検証（DB非接続） | REQ-001/010/011 | **受け入れ済み** | 独立7件PASS、利用者の全19件OK報告 | 2026-11-13 明示承認 | `python/route_optimizer/master_validation.py` |
| FEAT-004 | [削除] SQL Server読取専用アダプター | REQ-001/010/011 | **受け入れ済み** | 独立7件PASS、利用者が全26件OKを報告、実DB未検証 | 2026-11-13 明示承認 | `python/route_optimizer/sqlserver_repository.py` |
| FEAT-005 | [削除] 配送データ準備処理の結合 | REQ-001/010〜013/058 | **受け入れ済み** | テストコード8件追加、AI実行未確認、利用者が全34件OKを報告 | 2026-11-13 明示承認 | `python/route_optimizer/prepare_delivery.py` |
| FEAT-006 | [削除] 住所座標変換の判定と配送先除外（プロバイダー注入） | REQ-010/013/033/035/036/056/057 | **受け入れ済み** | テスト9件追加・AI実行未確認、利用者がテスト完了を報告 | 2026-11-13 明示承認 | `python/route_optimizer/geocoding.py` |
| FEAT-007 | [削除] Nominatim互換HTTPアダプター | REQ-033/035/036 | **受け入れ済み** | テスト9件追加、AI実行未確認、利用者がテストOKを報告 | 2026-11-13 明示承認 | `python/route_optimizer/nominatim_provider.py` |
| FEAT-008 | [削除] OSRM互換の道路移動時間行列取得 | REQ-009/028/034 | **受け入れ済み** | テスト10件追加、AI実行未確認、利用者がテストOKを報告 | 2026-11-13 明示承認 | `python/route_optimizer/osrm_matrix.py` |
| FEAT-009 | [削除] 最適化入力データの構築・検証 | REQ-003/004/007/008/009/034 | **受け入れ済み** | テスト8件追加、AI実行未確認、利用者がテストOKを報告 | 2026-11-13 明示承認 | `python/route_optimizer/optimizer_input.py` |
| FEAT-010 | [削除] OR-Tools再編成型の基本ルート探索 | REQ-002/004/006/007/008/029 | **受け入れ済み** | テスト6件追加、AI実行未確認、利用者がテストOKを報告 | 2026-11-13 明示承認 | `python/route_optimizer/routing_solver.py` |
| FEAT-011 | [削除] 既存コース内の訪問順最適化 | REQ-002/005/007/008 | **受け入れ済み** | テスト6件追加、AI実行未確認、利用者がテストOKを報告 | 2026-11-13 明示承認 | `python/route_optimizer/existing_course_solver.py` |
| FEAT-012 | [削除] 再編成型2N条件の一括実行・結果整理 | REQ-020〜024/029/044 | **受け入れ済み** | テスト7件追加、AI実行未確認、利用者がテストOKを報告 | 2026-11-13 明示承認 | `python/route_optimizer/batch_solver.py` |
| FEAT-013 | [削除] 単一ジョブの進捗・キャンセル・結果公開制御 | REQ-030/031/053 | **受け入れ済み** | テスト8件追加、AI実行未確認、利用者がテストOKを報告 | 2026-11-13 明示承認 | `python/route_optimizer/job_manager.py` |
| FEAT-014 | [削除] Flask内部API（開始・進捗・取消・結果取得） | REQ-030/031/053 | **受け入れ済み** | テスト8件追加、AI実行未確認、利用者がテストOKを報告 | 2026-11-13 明示承認 | `python/route_optimizer/flask_api.py` |
| FEAT-015 | [削除] 再編成型JSON入力の検証・Flask接続 | REQ-004/006/008/020/030/058 | **受け入れ済み** | テスト8件追加、AI実行未確認、利用者がテストOKを報告 | 2026-11-13 明示承認 | `python/route_optimizer/request_input.py` |
| FEAT-016 | [削除] 既存コース型JSON入力の検証 | REQ-003/012/058 | **テスト成功報告あり** | テスト8件追加、AI実行未確認、利用者がテストOKを報告 | 個別承認は未確認 | `python/route_optimizer/existing_course_input.py` |
| FEAT-017 | [削除] 既存コース型のFlask計算API | REQ-003/005/030 | **実装済み・検証待ち** | 新規5件、AI実行未確認 | 試作のため個別受け入れ未実施 | `python/route_optimizer/existing_course_api.py` |

| FEAT-018 | [削除] PHP→Flask内部HTTPクライアント | REQ-030/053 | **実装済み・検証待ち** | 未実行 | 試作のため個別受け入れ省略 | `php/app/Libraries/RouteOptimizerClient.php` |
| FEAT-019 | [削除] PHP最適化入力検証 | REQ-004/005/058 | **実装済み・検証待ち** | 未実行 | 同上 | `php/app/Libraries/RouteRequestValidator.php` |
| FEAT-020 | [削除] PHP SQL Server配送データ参照 | REQ-001/010/011 | **実装済み・実DB未検証** | 未実行 | 同上 | `php/app/Libraries/ShipmentReadRepository.php` |
| FEAT-021 | [削除] PHPジョブ操作Controller | REQ-030/031/053 | **一部実装・開始停止中** | 未実行 | 同上 | `php/app/Controllers/RouteJobs.php` |
| FEAT-022 | [削除] PHP配送先集約 | REQ-011/012/058 | **実装済み・検証待ち** | 未実行 | 同上 | `php/app/Libraries/DeliveryStopBuilder.php` |
| FEAT-023 | [削除] PHP最適化入力組立 | REQ-004/005/009 | **実装済み・外部サービス未接続** | 未実行 | 同上 | `php/app/Libraries/RouteInputAssembler.php` |
| FEAT-024 | [削除] PHP配送準備ユースケース | REQ-001/010/030 | **実装済み・Controller未接続** | 未実行 | 同上 | `php/app/Libraries/RoutePreparationService.php` |
| FEAT-025 | [削除] CI4読取専用SQLアダプター | REQ-001 | **実装済み・実DB未検証** | 未実行 | 同上 | `php/app/Libraries/Ci4ShipmentQuery.php` |
| FEAT-026 | [削除] 企業・部署・利用者スコープ | REQ-001/053 | **実装済み・実認証未接続** | 未実行 | 同上 | `php/app/Libraries/RouteAuthorizationScope.php` |
| FEAT-028 | [削除] CI4開始Controllerと配送準備の接続 | REQ-001/030/053 | **接続実装済み・実サービス未設定で503停止** | 未実行 | 試作のため個別受け入れ省略 | `php/app/Controllers/RouteJobs.php`、`php/app/Config/Services.php` |
| FEAT-027 | [削除] ブラウザ条件→配送準備→Flask方式別起動の調停 | REQ-001/003/030/053 | **実装済み・Controller未接続** | 未実行 | 同上 | `php/app/Libraries/RouteStartCoordinator.php` |

| FEAT-028 | [削除] PHP Controllerから配送準備サービス呼出 | REQ-001/030/053 | **配線済み・実プロバイダー未設定** | 未実行 | 試作のため個別受け入れ省略 | `php/app/Controllers/RouteJobs.php`、`php/app/Config/Services.php` |
| FEAT-029 | [削除] 非同期結果への配送先除外警告引継ぎ | REQ-013/030/053/058 | **実装済み・検証待ち** | 未実行 | 同上 | `php/app/Libraries/RouteJobMetadata.php` |

| FEAT-030 | [削除] PHP OSRM互換道路時間行列アダプター | REQ-014/015/030 | **実装済み・実HTTP未接続** | 7件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Libraries/OsrmMatrixAdapter.php` |

| FEAT-031 | [削除] PHP Nominatim互換住所座標変換アダプター | REQ-013/014/058 | **実装済み・実HTTP未接続** | 8件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Libraries/NominatimGeocodeAdapter.php` |

| FEAT-032 | [削除] PHP地図サービスHTTPS通信・JSON解析・最低間隔制御 | REQ-013/014/030 | **実装済み・実接続未検証** | 7件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Libraries/MapHttpTransport.php` |

| FEAT-033 | [削除] 地図サービスアダプターとHTTP通信の明示的な組立 | REQ-013/014/030 | **実装済み・Services未接続** | 4件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Libraries/MapProviderFactory.php` |

| FEAT-034 | [削除] SQL Server読取・住所変換・道路時間行列の配送準備サービス組立 | REQ-001/010〜014/030/053 | **実装済み・実DB/外部API未接続** | 2件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Libraries/RoutePreparationFactory.php` |

| FEAT-035 | [削除] CI4地図・DB・認可連携の環境設定と準備条件検査 | REQ-001/009/010/030/053 | **設定・検査実装済み、実サービス未接続** | 8件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Config/RouteOptimizerIntegration.php`、`php/app/Libraries/RouteIntegrationConfig.php` |

| FEAT-036 | [削除] 地図HTTP通信の接続先ホスト許可リスト | REQ-009/010/053 | **実装済み・実接続未許可** | 2件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Libraries/MapHttpTransport.php` |

| FEAT-037 | [削除] 地図API DNS解決IP検証とcURL接続先固定 | REQ-009/010/053 | **実装済み・実接続未検証** | 7件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Libraries/PublicMapDnsResolver.php`、`MapHttpTransport.php` |

| FEAT-038 | [削除] CI4 Services配送準備サービスの設定条件付き組立 | REQ-001/009/010/053 | **実装済み・実接続未検証** | 2件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Config/Services.php` |

| FEAT-039 | [削除] 地図APIのPHPプロセス間共有レート制限 | REQ-009/010/053 | **実装済み・実負荷未検証** | 4件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Libraries/SharedMapRateLimiter.php` |

| FEAT-040 | [削除] SQL Server接続設定の事前検証 | REQ-001/010/053 | **実装済み・実DB未検証** | 5件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Libraries/RouteSqlServerConfigCheck.php` |

| FEAT-041 | [削除] SQL Server接続と必須テーブル・カラムのCLI診断 | REQ-001/010/053 | **実装済み・実DB未検証** | 3件追加・未実行 | 試作のため個別受け入れ省略 | `php/app/Commands/CheckRouteDatabase.php`、`php/app/Libraries/RouteSqlServerDiagnostics.php` |

| FEAT-042 | [削除] 実DB配送明細・得意先・営業所の読取専用CLIスモークテスト | REQ-001/010/011 | **実DBスモークテスト成功（2026-11-16）** | 利用者実行：DATA_OK（出荷7件・得意先3件・営業所1件） | 試作のため個別受け入れ省略 | `php/app/Commands/CheckRouteData.php` |

| FEAT-043 | [削除] 実DB配送先集約・方式別除外判定のCLI診断 | REQ-011/012/013/058 | **実装済み・実DB検証待ち** | 未実行 | 試作のため個別受け入れ省略 | `php/app/Commands/CheckRouteStops.php` |

## [削除] FEAT-001 利用者確認シート

- 対応: AC-020〜024、AC-029、AC-044、AC-058（TEST-001〜008は `docs/test-cases.md` に記載）
- 実装コミット: `98a564315dcfd0d427d9e0d1a3c079acdce551b9`、テストコミット: `9458094909df711caed6b299167b964bca0521ad`
- 責任分離: 外部依存を呼ばないドメイン関数。DB、HTTP、地図、ソルバーは未実装。
- AI自動テスト: **AI側での実行は未確認**。利用者はローカルテストが成功した旨を報告（ログ・実行環境の詳細は未取得）。
- 利用者手順（Python 3.10以上）: リポジトリを取得し、`cd python` → `python -m unittest discover -s tests -v`。
- 期待結果: テストがすべて `OK` で終了する。上限30件受理/31件拒否、最大1台で2条件/10台で20条件、同一案統合・同点別案保持・表示順序を確認する。
- 実測・確認者・日付: 利用者より「テストはうまくいっているようでした」と報告。2026-11-13、プロジェクト責任者がチャットで正式受け入れを明示。実測ログ・詳細は未提出。
- 受け入れ: **承認済み（2026-11-13、チャットで人間が明示承認、AIが代理記録）**。FEAT-002以降への着手可。


## [削除] FEAT-002 利用者確認シート

- 範囲: 取得済みの配送明細行を得意先単位に集約し、住所不備・コース未設定/混在を判定する純粋ロジック。
- 範囲外: SQL Serverの実SELECT、得意先マスタの件数照合、部署マスタ取得、企業認可、ジオコーディング、OR-Tools。これらが完了したという意味ではない。
- 対応: REQ-011/012/013/058、TEST-009〜015。
- 実装: `python/route_optimizer/shipments.py`、テスト: `python/tests/test_shipments.py`。
- AI実施: 2026-11-13 Python 3.13でTEST-009〜015の7件PASS。ただし `planning.py` は上限検証部分の簡易再現版。GitHubの全ファイルを揃えた完全実行は未実施。
- 利用者手順: `git pull origin main`、リポジトリ内 `cd python`、`python -m unittest discover -s tests -v`。
- 期待結果: FEAT-001の5件とFEAT-002の7件、計12件が `OK`。失敗した場合は結果を共有する。
- 利用者受け入れ: **承認済み（2026-11-13、チャットでテスト結果確認と承認を明示。AI代理記録）**。利用者の実行ログ詳細は未取得。次FEAT着手可。


## [削除] FEAT-003 利用者確認シート

- 範囲: 取得済みデータに対し、対象得意先のマスタが企業CD＋得意先CDで必ず1件、対象部署マスタが企業CD＋部署CDで必ず1件、営業所住所が設定済みであることを検証。
- 範囲外: SQL ServerへのSELECT実行、権限認可、実際のマスタデータ取得、住所の座標変換。実DBの0件/重複発生有無は未検証。
- 対応: REQ-001/010/011、TEST-016〜022。
- 実装: `python/route_optimizer/master_validation.py`、テスト: `python/tests/test_master_validation.py`。
- AI実施: 2026-11-13、独立したPython標準ライブラリ環境で7件PASS。既存FEAT-001/002と合わせた全テストは未実行。
- 利用者手順: `git pull origin main`、リポジトリルートから `cd python`、`python -m unittest discover -s tests -v`。
- 期待結果: 既存12件＋今回7件の合計19件が `OK`。失敗した場合は出力を共有。
- 利用者受け入れ: **承認済み（2026-11-13、全19件のテストが `OK` と表示された旨を利用者が報告し、チャットで明示承認。AI代理記録）**。テスト生ログは未提出。次FEATへの着手可。

## [削除] FEAT-004 SQL Server読取専用アダプター — 利用者確認待ち

- 対応: REQ-001/010/011、TEST-023〜029。DBアクセスは `python/route_optimizer/sqlserver_repository.py` に分離。
- 出荷明細は企業CD・部署CD・配送日の3条件でパラメータ化SELECT。得意先マスタは企業CD＋得意先CD、部署マスタは企業CD＋部署CDで別々に取得。JOINで重複件数が膨らむことを回避し、マスタ0件/2件はFEAT-003で判定するためそのまま保持する。
- SQL Server実接続・スキーマ照合・DB権限・性能は未検証。テーブル名/列名は `docs/database.md` に基づく暫定値。接続文字列や認証情報はGitHubに保存しない。
- PythonのDB-API接続ファクトリを注入する。DBドライバーの導入と実DB接続は後続の環境確認が必要。企業/部署の認可は呼び出し元の責務。
- AIテスト: 2026-11-13、同等内容の独立テスト7件がPython環境でPASS。GitHub全ファイルを取得した一括実行ではない。実DB結合テストはNOT_RUN。
- 利用者確認: `git pull origin main` → `cd python` → `python -m unittest discover -s tests -v`。期待結果は既存19件＋今回7件＝**26件、OK**。
- 利用者受け入れ: **承認済み（2026-11-13、利用者が全26件のテスト結果を `OK` と報告し、チャットで明示承認。AI代理記録）**。実DB接続テストは未実施。次FEAT着手可。


## [削除] FEAT-005 利用者確認シート

- 範囲: 注入されたリポジトリから配送明細・得意先・部署データを取得し、マスタ件数と営業所住所を検証した後、配送先を集約して既存コース型/再編成型の対象一覧と警告を返す。
- 対応: REQ-001/010〜013/058、TEST-030〜037。
- 実装: `python/route_optimizer/prepare_delivery.py`、テスト: `python/tests/test_prepare_delivery.py`。
- AIテスト: **未実行**（コードとテストをGitHubへ登録。実行結果を確認していないためPASSとは記録しない）。
- 利用者手順: `git pull origin main` → `cd python` → `python -m unittest discover -s tests -v`。
- 期待結果: 既存26件＋新規8件＝**34件、OK**。
- 範囲外: 実SQL Server接続、認可、地図API、最適化ソルバー、画面。DBスキーマは暫定。住所不備で配送先が0件になった場合は空一覧と警告を返す。最適化を実行しない判定は後続機能の責務。
- 利用者受け入れ: **承認済み（2026-11-13、利用者がテスト `OK` と報告しチャットで明示承認。AI代理記録）**。期待テスト件数は34件だが実行ログ・件数の原本は未取得。次FEAT着手可。


## [削除] FEAT-006 利用者確認シート

- 範囲: 外部プロバイダーを注入し、住所候補1件かつ明示的な番地/建物情報がある場合のみ座標採用。候補なし・曖昧・粗い候補は配送先を除外し警告。営業所不明・全配送先除外・サービス異常は全体停止。同一実行内の同一住所照会は1回、永続キャッシュなし。
- 対応: REQ-010/013/033/035/036/056/057、TEST-038〜046。
- 実装: `python/route_optimizer/geocoding.py`、テスト: `python/tests/test_geocoding.py`。
- AIテスト: **未実行**。GitHubにテスト9件を追加したがPASSは未確認。
- 利用者確認: `git pull origin main` → `cd python` → `python -m unittest discover -s tests -v`。期待結果は既存34件＋9件＝**43件、OK**。
- 制約: **NominatimのHTTP接続アダプター・実API応答の日本語住所検証・利用規約/頻度制限・再試行は未実装**。今回の候補採用判定は安全側の暫定ルールで、実サービスの精度保証ではない。実SQL Server接続も未検証。外部APIへ実住所は送信していない。
- 受け入れ: **承認済み（2026-11-13、利用者が「テスト完了　承認します」とチャットで明示承認。AI代理記録）**。テストログ・実測件数は未提出。次FEAT着手可。


## [削除] FEAT-007 利用者確認シート

- 範囲: Nominatim互換search APIへのHTTPSリクエスト、JSON配列取得、通信間隔制御（初期値1.1秒）、タイムアウト、通信/5xx一時障害の最大2回再試行、429即時停止、JSON形式・サイズ検証。依存はPython標準ライブラリのみ。
- 対応: REQ-033/035/036、TEST-047〜055。
- 実装: `python/route_optimizer/nominatim_provider.py`、テスト: `python/tests/test_nominatim_provider.py`。
- AIテスト: **未実行**。模擬HTTP応答によるテスト9件を追加。
- 利用者手順: `git pull origin main` → `cd python` → `python -m unittest discover -s tests -v`。期待結果は既存43件＋9件＝**52件、OK**。
- 未検証: 公開Nominatimの利用条件・運用許可、実通信、実住所での候補精度、User-Agent実値、サーバー側の制限、再試行と利用規約の整合性。公開サービスへのアクセスは利用条件を確認するまで行わない。
- 注意: `resolve_address`（FEAT-006）の安全側の暫定採用ルールは変更していない。HTTPアダプターは生成して注入できるが、Flaskの実ジョブや画面への配線は未実装。実DB接続も未検証。
- 利用者受け入れ: **承認済み（2026-11-13、利用者がテストOKと明示承認。AI代理記録）**。実行ログ・件数の原本は未提出。次FEAT着手可。


## [削除] FEAT-008 利用者確認シート

- 範囲: OSRM互換Table APIのHTTPS通信、方向別の所要秒数行列と任意の距離行列の取得、地点数2〜31件の検証、移動不能区間の全体エラー、HTTP 5xxの限定再試行、429即時停止。
- 対応: REQ-009/028/034、TEST-056〜065。
- 実装: `python/route_optimizer/osrm_matrix.py`、テスト: `python/tests/test_osrm_matrix.py`。
- AIテスト: **未実行**。模擬HTTP応答テスト10件を追加。
- 利用者確認: `git pull origin main` → `cd python` → `python -m unittest discover -s tests -v`。期待結果は既存52件＋10件＝**62件、OK**。
- 未検証: 公開OSRMの利用条件・最大31地点の可否・性能、実道路行列取得、外部APIへの認証/運用構成、実SQL Server接続。公開サービスの実呼出しは利用条件を確認するまで実施しない。
- 制約: 取得単位は秒・メートル。HTTP接続先は設定値で注入。Flaskジョブへの接続やOR-Toolsは後続。無到達区間が1件でもあれば全体エラーとする暫定仕様。
- 受け入れ: **承認済み（2026-11-13、利用者がテストOKと明示承認。AI代理記録）**。実行ログ・実測件数の原本は未提出。次FEAT着手可。


## [削除] FEAT-009 利用者確認シート

- 範囲: FEAT-006の座標付き配送先とFEAT-008の方向別行列から、営業所ノード0・配送先ノード1以降、整数秒の移動時間行列、共通作業秒数、既存コース別ノード集合を構築。移動時間は秒単位で切り上げ、過小評価を避ける。
- 対応: REQ-003/004/007/008/009/034、TEST-066〜073。
- 実装: `python/route_optimizer/optimizer_input.py`、テスト: `python/tests/test_optimizer_input.py`。
- AIテスト: **未実行**。新規8件を追加。
- 利用者手順: `git pull origin main` → `cd python` → `python -m unittest discover -s tests -v`。期待結果は既存62件＋8件＝**70件、OK**。
- 未実装: OR-Toolsによるルート探索、最適化の目的関数・時間制約、Flaskジョブへの接続。実SQL Server・OSRM・Nominatim通信も未検証。
- 利用者受け入れ: **承認済み（2026-11-13、利用者がテストOKと明示承認。AI代理記録）**。テストログ原本は未提出。次FEAT着手可。


## [削除] FEAT-010 利用者確認シート

- 範囲: OR-Tools RoutingModelで再編成型の車両割当・訪問順序を計算。営業所ノード0から出発・帰着、方向別移動時間＋訪問先作業時間、車両ごとの配送時間上限を厳格に適用。最大車両数は上限で、未使用車両を許容。総時間優先と最長車両時間優先を切替可能。
- 対応: REQ-002/004/006/007/008/029、TEST-074〜079。
- 実装: `python/route_optimizer/routing_solver.py`、テスト: `python/tests/test_routing_solver.py`。
- 新規依存: `ortools`。利用者はテスト前に `python -m pip install ortools` が必要。仮想環境での導入を推奨。
- AIテスト: **未実行**（AI実行環境にOR-Toolsが未導入）。新規6件。
- 利用者確認: `git pull origin main` → `cd python` → `python -m pip install ortools` → `python -m unittest discover -s tests -v`。期待結果は既存70件＋6件＝**76件、OK**。
- 注意: ソルバーが解を返しても最適性証明はしないためFEASIBLEと記録。解なしは現段階ではTIME_LIMIT_NO_SOLUTION（厳密なINFEASIBLE判定は後続）。既存コース型、N条件一括実行、進捗・取消・Flask API、実DB/外部API結合は対象外。
- 利用者受け入れ: **承認済み（2026-11-13、利用者がテストOKと明示承認。AI代理記録）**。実行ログ原本は未提出。次FEAT着手可。


## [削除] FEAT-011 利用者確認シート

- 範囲: 既存コースの得意先割当を維持し、コースごとにOR-Toolsで訪問順を最適化。各車両は営業所出発・帰着。共通作業時間を含める。既存コースでは指定配送時間上限をハード制約にせず、超過警告として返す。
- 対応: REQ-002/005/007/008、TEST-080〜085。
- 実装: `python/route_optimizer/existing_course_solver.py`、テスト: `python/tests/test_existing_course_solver.py`。
- AIテスト: **未実行**。新規6件を追加。利用者の.venvにOR-Tools導入済みの前提。
- 利用者確認: `git pull origin main` → `cd python` → 仮想環境を有効化 → `python -m unittest discover -s tests -v`。期待結果は既存76件＋6件＝**82件、OK**。
- 制限: 各コースを独立に解くため全体の厳密な最適性は証明しない。時間切れで解なしの場合はTIME_LIMIT_NO_SOLUTION。再編成型のN条件一括実行、ジョブ制御、Flask連携、実DB/外部APIは後続。
- 受け入れ: **承認済み（2026-11-13、利用者がテストOKと明示承認。AI代理記録）**。テストログ原本は未提出。次FEAT着手可。


## [削除] FEAT-012 利用者確認シート

- 範囲: FEAT-001で生成した1〜N台上限×2目的の2N条件をFEAT-010のソルバーへ順次渡し、条件ごとの状態を保持。実行可能解を車両番号の付け替えを無視して重複排除し、生成元条件を保存。成功案が一部だけならPARTIAL_SUCCESS、全失敗ならNO_SOLUTION。ソルバーの不正な割当・時間値はエラーとする。
- 対応: REQ-020〜024/029/044、TEST-086〜092。
- 実装: `python/route_optimizer/batch_solver.py`、テスト: `python/tests/test_batch_solver.py`。
- AIテスト: **未実行**。モックソルバーのテスト7件を追加。
- 利用者確認: `git pull origin main` → `cd python` → 仮想環境有効化 → `python -m unittest discover -s tests -v`。期待結果は既存82件＋7件＝**89件、OK**。
- 制限: 進捗・キャンセル・非同期ジョブ、Flask APIは後続。実ソルバー全条件の性能・解品質は未検証。現時点では実行可能解の状態をFEASIBLEとし最適性は証明しない。
- 受け入れ: **承認済み（2026-11-13、利用者がテストOKと明示承認。AI代理記録）**。テストログ原本は未提出。次FEAT着手可。


## [削除] FEAT-013 利用者確認シート

- 範囲: プロセス内単一ジョブの受付、PENDING/RUNNING/CANCELLING/CANCELLED/COMPLETED/FAILEDの状態、処理済条件数・全条件数・実行中条件のスナップショット、同時実行拒否、キャンセル後の残条件スキップ、結果一括公開、新規受付時の旧結果破棄。
- 対応: REQ-030/031/053、AC-030/031/053、TEST-093〜100。
- 実装: `python/route_optimizer/job_manager.py`、テスト: `python/tests/test_job_manager.py`。
- AIテスト: **未実行**。模擬ソルバーのテスト8件追加。
- 利用者確認: `git pull origin main` → `cd python` → 仮想環境有効化 → `python -m unittest discover -s tests -v`。期待結果は既存89件＋8件＝**97件、OK**。
- 注意: 同期runを呼出側がワーカースレッドで実行する想定。キャンセルは条件間で協調的に確認し、OR-Tools実行中の条件を即時中断しない（最大10秒設定）。進捗・キャンセルHTTP API、Flaskワーカースレッド、プロセス再起動後の保持、複数ワーカープロセスでの排他は未実装。結果の永続保存なし。
- 受け入れ: **承認済み（2026-11-13、利用者がテストOKと明示承認。AI代理記録）**。テストログ原本は未提出。次FEAT着手可。


## [削除] FEAT-014 利用者確認シート

- 範囲: Flask内部APIのジョブ開始、進捗、取消、結果取得。認証トークン必須、HTTP 409で同時開始拒否、開始受付時のみ旧結果破棄。テスト用入力ファクトリとワーカー起動関数を注入。開始時にバックグラウンドワーカーを起動する構造。
- 対応: REQ-030/031/053、AC-030/031/053、TEST-101〜108。
- 実装: `python/route_optimizer/flask_api.py`、テスト: `python/tests/test_flask_api.py`、依存定義: `python/requirements.txt`。
- AIテスト: **未実行**。Flask test_clientのテスト8件を追加。
- 利用者確認: `git pull origin main` → `cd python` → 仮想環境有効化 → `python -m pip install -r requirements.txt` → `python -m unittest discover -s tests -v`。期待結果は既存97件＋8件＝**105件、OK**。
- 制限: 入力ファクトリはPHPで認可済みの配送データを受け取る前提の注入点であり、実際のPHP/SQL Server/住所変換/OSRMの結合は未実装。Flaskの公開起動設定・トークン環境変数の配線は後続。単一プロセス・リローダー無効が必要。HTTPの所有者/企業/部署の認可はまだ実装していないため、ローカル閉域でのテスト用途のみ。取消は条件間の協調停止で即時中断を保証しない。
- 受け入れ: **承認済み（2026-11-13、利用者がテストOKと明示承認。AI代理記録）**。テストログ原本は未提出。次FEAT着手可。


## [削除] FEAT-015 利用者確認シート

- 範囲: 再編成型の計算入力（得意先CD、営業所を含む座標、整数秒の方向別移動時間行列、共通作業分、台数・時間上限）のJSON形式検証と`OptimizerInput`生成。Flaskの`input_factory=parse_optimizer_request`として利用可能。距離行列は任意。余分な項目・不正値・重複・31件以上を拒否し、ジョブ開始前に検証。
- 対応: REQ-004/006/008/020/030/058、AC-004/006/008/020/030/058、TEST-109〜116。
- 実装: `python/route_optimizer/request_input.py`、テスト: `python/tests/test_request_input.py`。
- AIテスト: **未実行**。新規8件追加。
- 利用者確認: `git pull origin main` → `cd python` → 仮想環境有効化 → `python -m unittest discover -s tests -v`。期待結果は既存105件＋8件＝**113件、OK**。
- 制限: 再編成型のみ。PHP側で企業/部署/利用者を認可した後に生成するJSONの形式を検証するもので、JSON内の得意先CDが実際に対象企業・部署の出荷データと一致するかは検証しない。実DB・地図API・PHP認可の結合は未実装。Flaskアプリ起動の環境変数設定も後続。
- 受け入れ: **承認済み（2026-11-13、利用者がテストOKと明示承認。AI代理記録）**。テストログ原本は未提出。次FEAT着手可。


## [削除] FEAT-016 利用者確認シート

- 範囲: 既存コース型JSONをFEAT-009の`OptimizerInput`へ変換。コースCD（0は無効）と配送先CDの所属を検証し、コース間重複・未登録得意先・空コース・10コース超を拒否。コース未所属の得意先は既存コース型に割り当てず、元の共通入力に残す。行列・座標・作業時間の検証はFEAT-015を再利用。
- 対応: REQ-003/012/058、TEST-117〜124。
- 実装: `python/route_optimizer/existing_course_input.py`、テスト: `python/tests/test_existing_course_input.py`。
- AIテスト: **未実行**。新規8件追加。
- 利用者確認: `git pull origin main` → `cd python` → 仮想環境有効化 → `python -m unittest discover -s tests -v`。期待結果は既存113件＋8件＝**121件、OK**。
- 制限: JSON入力の検証のみ。FEAT-014のFlask開始APIは現時点で再編成型ジョブ専用のため、既存コース型ジョブのHTTP実行は後続。企業/部署認可、SQL Server・地図APIの実結合も未実装。
- 受け入れ: **未承認**。次FEAT着手は明示承認後。


## [削除] FEAT-017 検証記録

- `POST /internal/existing-courses/solve`を既存Flaskアプリに登録。FEAT-016のJSON検証とFEAT-011の既存コース最適化を結合。
- 対応: REQ-003/005/030、TEST-125〜129。新規テスト5件。AI実行未確認。
- 既存コース型は同期HTTP実行（最大10コース×10秒）。再編成型ジョブの進捗・取消・排他管理とは独立。実運用前に非同期化が必要。
- 人間の個別テスト・承認は今回の試作に限り省略（利用者指示）。標準開発フローのMarkdownは変更しない。受け入れ済みとは記録しない。

## [削除] 2026-11-16 配送先住所仕様変更
- 利用者判断：お届け先住所1・2を優先。両方未設定なら通常住所1・2へフォールバックし `NORMAL_ADDRESS_FALLBACK` 警告。両方とも住所なしなら従来どおり除外。
- 変更箇所：`ShipmentReadRepository.php`、`DeliveryStopBuilder.php`、`DeliveryStopBuilderTest.php`、`docs/database.md`。
- 状態：実装・回帰テスト追加済み。テスト実行および実DB再検証は未実施。

- 2026-11-16 実DB再検証成功：`route:check-stops` が `STOPS_OK`、出荷7件、得意先3件、再編成3件、既存コース3件、`NORMAL_ADDRESS_FALLBACK` 3件を返した（利用者報告）。住所の実配送先一致は未確認。

## [削除] FEAT-044 架空住所によるオフライン結合検証（2026-11-16）
- 利用者実行結果：`MOCK_MAP_OK`。架空配送先3件、4×4模擬行列、既存コース2件、通常住所フォールバック警告1件、ネットワーク・DBアクセス0件。
- 次段階：公開Nominatimはキャッシュ要件等と現行の永続保存禁止方針の整合が必要。実住所の送信は禁止したまま、固定テスト座標によるOSRM道路時間行列を別途検証する。

## [削除] FEAT-045 固定テスト座標によるOSRM実通信検証
- 実装：`php/app/Libraries/OsrmTrialMatrix.php`、`php/app/Commands/CheckRouteOsrm.php`。
- CLI：`php spark route:check-osrm --allow-network`。固定4地点のみ、公開OSRMへHTTPSで1回問い合わせ。SQL Serverアクセス・得意先住所の送信なし。
- 応答：4×4方向別所要時間（秒）・距離（m）。到達不能セル、通信・TLSエラーは失敗扱い。
- 状態：コード実装済み、実通信テスト未実施。公開デモサーバーの本番利用は対象外。

### [削除] FEAT-045 実通信検証結果（2026-11-16）
- 利用者CLI実行：`OSRM_MATRIX_OK`、ネットワーク1回、DBアクセス0回、固定4地点、4×4行列、秒・m単位。
- 営業所→配送先：314/369/535秒、配送先→営業所：214/441/520秒。方向差を確認。
- TLSエラー77はCLI `php.ini` の重複設定が原因で利用者が修正済み。
- 次段階：取得行列をPython最適化APIへ接続する結合検証。公開OSRMデモの本番採用は未承認。

## [削除] FEAT-046 PHP→Python道路時間行列結合（2026-11-16）
- 実装：`php/app/Commands/ExportOsrmTrial.php`、`python/trial_integration.py`。
- 実行：`cd php` から `php spark route:export-osrm-trial allow-network | python ..\\python\\trial_integration.py`。
- 固定座標4地点のみをOSRM公開デモへ送信し、PHP検証済みの両方式入力を標準入出力でPython OR-Toolsに渡す。DBアクセス・結果ファイル保存なし。
- 状態：実装済み、利用者環境での結合実行待ち。OSRM公開デモは本番用途不可。

### [削除] FEAT-046 結合テスト成功（利用者報告・2026-11-16）
- `PYTHON_OSRM_INTEGRATION_OK`、DBアクセス0、配送先3件、4×4行列。
- 再編成型 `SUCCESS`、候補2件。1台 C→B→A: 3397秒。2台 B→A/C: 合計3841秒、最長2186秒。
- 既存コース型 `FEASIBLE`、コース1 B→A 2186秒、コース2 C 1655秒、合計3841秒、警告なし。
- 試験限定の探索時間1秒への短縮後、利用者からファン回転改善の報告あり。いずれも実行可能解で最適性保証なし。
- 次：Flask内部HTTP APIを経由する結合試験（認証、入力検証、ジョブ進捗、結果）。

## [削除] FEAT-047 ローカルFlask HTTP結合（2026-11-16）
- 実装：`python/trial_server.py`、`php/app/Commands/CheckFlaskTrial.php`。既存PHP HTTPクライアントのジョブID形式をPythonの32桁hex出力と整合。
- Flaskは127.0.0.1:5055に限定、共有環境変数`ROUTE_TRIAL_TOKEN`で認証、OR-Tools探索1条件最大1秒。
- PHPは固定架空座標4点をOSRM公開デモへ送信し、Flaskへ再編成型入力をPOST、進捗ポーリング、結果取得を実行。DBアクセスなし。
- 状態：実装済み・利用者ローカル実行待ち。認証拒否・キャンセルのHTTP結合確認は後続。

### [削除] FEAT-047 利用者ローカル実行成功（2026-11-16）
- `FLASK_HTTP_INTEGRATION_OK`、ジョブ `COMPLETED`、4/4条件処理、候補2案、DBアクセス0。
- 1台案: C→B→A、3397秒。2台案: B→A/C、総3841秒、最長2186秒。
- 正常系のPHP→Flask→OR-Tools→PHP HTTP連携を確認。認証エラー、同時実行拒否、キャンセル、失敗時の復旧は未検証。

## [削除] FEAT-048 ジョブ管理の異常系テスト（2026-11-16）
- `python/trial_job_safety.py` を追加。Flask test_clientと待機ワーカー、固定架空入力を用い、認証拒否、不正入力、同時実行拒否、結果取得前拒否、キャンセル、キャンセル後再実行、失敗時の詳細秘匿、失敗後再実行を検証。
- 外部ネットワーク通信・DBアクセス・サーバー起動なし。既存のローカル試験用Flaskサーバーの仕様は維持。
- 状態：実装済み、利用者環境でのテスト結果待ち。実際に計算中のキャンセルのタイミング競合は追加検証対象。

### [削除] FEAT-048 利用者実行結果（2026-11-16）
- `FLASK_JOB_SAFETY_OK`、20/20項目成功、外部通信・DBアクセス0（利用者報告）。

## [削除] FEAT-049 実HTTPジョブ制御検証（2026-11-16）
- `python/trial_http_lifecycle.py` を追加。localhostの実HTTP通信で認証、不正入力、同時実行拒否、キャンセル、結果非公開、再実行を確認する。
- `ROUTE_TRIAL_SLOW_TEST=1` のときだけ試験サーバーに1条件あたり0.7秒の遅延を入れ、競合を再現しやすくする。通常設定では遅延なし。
- OSRM・DB通信なし、固定架空入力のみ。状態：実装済み、利用者実行待ち。実行時は既存Flaskサーバー停止後、試験用環境変数を設定して再起動。

### [削除] FEAT-049 利用者実行成功（2026-11-16）
- `FLASK_HTTP_LIFECYCLE_OK`、13/13検証成功、外部通信・DBアクセス0（利用者報告）。

## [削除] FEAT-050 ローカル試験用ブラウザ画面（2026-11-16）
- `php/app/Controllers/RouteTrial.php`、`php/app/Views/route_trial.php`、`php/app/Config/Routes.php` を実装。
- `ROUTE_TRIAL_UI_ENABLED=1` とHTTP接続元127.0.0.1/::1の両方を要求。固定架空座標3件のみ、PHPでOSRM行列取得、Flaskジョブ開始・進捗・キャンセル・結果比較。DB読み書きなし。
- CSRFトークンをリクエストヘッダーで送信しレスポンスで更新、セッションに保存したジョブID以外は拒否。実顧客データや本番認可フローには接続しない。
- 状態：実装済み、利用者ローカルブラウザでの確認待ち。画面は簡易試験UIであり実運用不可。

## [削除] FEAT-051 配送日別DB連携画面（2026-11-16）
- 利用者要望：固定テスト地点を廃止し、指定配送日の出荷明細・得意先マスタ住所・部署マスタ営業所住所を使った最適化へ移行。
- 実装：`RoutePlanning.php`、`route_planning.php`、`Routes.php` に認証必須の `/route-planning` を追加。配送日・モード・台数・時間・作業分を受け付け、既存 `/route-jobs` と接続。既存コース同期応答も表示。
- `RouteStartCoordinator.php` のジョブID判定をFlask実際の32桁hexに対応。
- 既存 `ShipmentReadRepository` は企業・部署・配送日でSELECTし、配送先・営業所を取得。DB書込なし。
- **未完了ゲート**：本番ログインセッションへの権限連携、承認済みジオコーディング/行列API設定、実住所の外部送信可否確認、ローカルブラウザ結合テスト。ゲート未設定なら403/503で拒否する。固定地点の `/route-trial` は別画面として維持。

## [削除] FEAT-052 ローカル試作ログイン不要モード（2026-11-16）
- 利用者指示：ログインなし。`ROUTE_LOCAL_NO_LOGIN=1` かつループバックアクセス時のみ、PHPサーバー環境変数の `ROUTE_LOCAL_COMPANY_CODE` と `ROUTE_LOCAL_DEPARTMENT_CODE` を信頼済みスコープとして使用。ブラウザから企業・部署を指定不可。
- `RouteLocalScope.php` 新規、`RoutePlanning.php` と `RouteJobs.php` にスコープ切替。既存のジョブ所有者照合は維持。
- 実DBと地図プロバイダーの接続は別の設定・承認ゲートがあり、ログイン不要化のみでは実住所の外部送信を許可しない。利用者ローカルテスト未実施。

## [削除] 2026-11-26 最新mainからの再実装
| FEAT | 状態 | 自動テスト | 利用者確認 |
|---|---|---|---|
| FEAT-001 | [削除] 利用者確認待ち | TEST-R201〜205: Python 7件PASS。TEST-R206: ローカルNOT_RUN（PHP未導入）。 | 未確認 |
| FEAT-010/011/012 | [削除] 利用者確認待ち | TEST-R211〜214: Pythonソルバー10件PASS。 | 未確認 |
| FEAT-013/014 | [削除] 利用者確認待ち | TEST-R221〜224: ジョブとAPI 7件PASS。 | 未確認 |
| FEAT-020/022/023 | [削除] 利用者確認待ち | TEST-R231〜233: PHP CIで検証。実DB・外部地図は未検証。 | 未確認 |
| FEAT-018/021/028/029 | [削除] 利用者確認待ち | TEST-R241/242。ローカルPython 27件PASS、実PHP・ブラウザはCI。 | 未確認 |
| FEAT-008 | [削除] 利用者確認待ち | TEST-R251/252: Python 3件PASS。外部HTTP未検証。 | 未確認 |
| FEAT-006 | [削除] 利用者確認待ち | TEST-R261/262: Python 4件PASS。実サービス未検証。 | 未確認 |
