<?php


if (!function_exists('uCheckDate')) {

	/**
	 * 日付文字列の正当性を判定する
	 *
	 * @param string $date_string
	 * @return boolean
	 */
	function uCheckDate(string $date_string): bool
	{
		if (!$date_string) {
			return false;
		}

		try {
			new DateTime($date_string);
		} catch (Exception $e) {
			return false;
		}

		return true;
	}
}


if (!function_exists('uIsRelease')) {
	/**
	 * リリースモードか開発モードかどうかの判定を行う
	 *
	 * @return boolean
	 */
	function uIsRelease(): bool
	{
		return (ENVIRONMENT != 'development');
	}
}

if (!function_exists('uGetFileTimestamp')) {

	/**
	 * assetsファイル（img,css,jsなど）のタイムスタンプを付与する
	 *
	 * @param string $file_path 対象ファイルの相対パス
	 * @return string タイムスタンプ付きファイルのフルパス
	 */
	function uGetFileTimestamp(string $file_path): string
	{

		$real_path = FCPATH . $file_path;

		//タイムスタンプを付与した文字列を返却
		if (file_exists($real_path) && filemtime($real_path)) {
			$file_path = $file_path . "?ver=" . date('YmdHis', filemtime($real_path));
		}

		return $file_path;
	}
}

if (!function_exists('uCreateAuthKey')) {
	/**
	 * 認証キーを生成する
	 *
	 * @return string
	 */
	function uCreateAuthKey(int $staffNo): string
	{
		$now = new DateTime();

		$pattern = 'xxxx' . $now->format('sdw') . 'xxxx-' . $now->format('Y') . '-yxxx-xxxx-' . $now->format('Hmi') . '-xxxxx-' . $staffNo . 'xxxx';

		$chars = str_split($pattern);

		foreach ($chars as $i => $char) {
			if ($char === 'x') {
				$chars[$i] = dechex(random_int(0, 15));
			} elseif ($char === 'y') {
				$chars[$i] = dechex(random_int(8, 11));
			}
		}

		return implode('', $chars);
	}
}

if (!function_exists('uCreateMonthNextPrev')) {
	/**
	 * 対象月を含む前後の年月を生成する
	 *
	 * @param DateTime $from
	 * @param DateTime $to
	 * @param string $formatLink
	 * @param string $formatName
	 * @return array
	 */
	function uCreateMonthNextPrev(
		DateTime $from,
		DateTime $to
	): array {

		//フォーマット指定
		$monthFormatLink = "Y/m";
		$monthFormatName = "Y年m月";

		//翌月を求める
		$next = clone $to;
		$next->modify('+1 days');

		//前月を求める
		$prev = clone $from;
		$prev->modify('-1 days');

		return [
			'prev' => [
				'link' => $prev->format($monthFormatLink),
				'name' => $prev->format($monthFormatName),
				'o' => $prev
			],
			'this' => [
				'link' => $from->format($monthFormatLink),
				'name' => $from->format($monthFormatName),
				'o' => $from
			],
			'next' => [
				'link' => $next->format($monthFormatLink),
				'name' => $next->format($monthFormatName),
				'o' => $next
			]
		];
	}
}


if (!function_exists('uGetWeekTypeCd')) {

	/**
	 * 曜日CDから、曜日タイプCDを取得する
	 *
	 * @param integer $weekCd
	 * @param boolean $isHoliday
	 * @return integer
	 */
	function uGetWeekTypeCd(int $weekCd, bool $isHoliday): int
	{
		//日祝
		if ($isHoliday || $weekCd == 0) {
			return 3;
		}

		//土
		if ($weekCd == 6) {
			return 2;
		}

		//平日
		return 1;
	}
}

if (!function_exists('uGetWeekCssClass')) {
	/**
	 * 曜日ごとにcssクラス名を取得する
	 * 1 = 平日,
	 * 2 = 土,
	 * 3 = 日祝,
	 * 9 = 特別,
	 *
	 * @param integer $weekCd 曜日CD
	 * @return string
	 */
	function uGetWeekCssClass(int $weekTypeCd): string
	{

		//土
		if ($weekTypeCd == 2) {
			return 'sat';
		}

		//日・祝
		if ($weekTypeCd == 3) {
			return 'sun';
		}

		//特別
		if ($weekTypeCd == 9) {
			return 'sp';
		}

		//平日
		return "";
	}
}

if (!function_exists('uGetDateForYmString')) {
	/**
	 * Ymフォーマットの日付文字列をDateTimeへ変換する
	 *
	 * @param string $ym
	 * @return DateTime
	 */
	function uGetDateForYmString(string $ym): DateTime
	{
		$year = substr($ym, 0, 4);
		$month = substr($ym, 4, 2);
		$date = new DateTime();
		$date->setDate($year, $month, 1);
		return $date;
	}
}


if (!function_exists('uCreateTimeRange')) {

	/**
	 * 開始時間と終了時間から、配列の時間幅を作成する
	 *
	 * @param DateTime $start 開始
	 * @param DateTime $end 終了
	 * @param string $interval 間隔（DateInterval）
	 * @return array
	 */
	function uCreateTimeRange($start, $end, $interval = 'PT30M'): array
	{
		//時間ごとに配列を作成する
		$formatter = function ($datetime) {
			return $datetime;
		};

		$range = array_map($formatter, iterator_to_array(new DatePeriod(
			$start,
			new DateInterval($interval),
			$end
		)));

		return $range;
	}
}
