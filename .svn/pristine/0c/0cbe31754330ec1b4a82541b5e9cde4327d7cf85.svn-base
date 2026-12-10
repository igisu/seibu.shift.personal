<?php

namespace App\Entities;

use DateTime;

class MonthLinks extends BaseEntity
{

	protected DateTime $from;
	protected DateTime $to;

	public function __construct($year = null, $month = null)
	{

		//対象範囲を決める
		$from = new DateTime('first day of this month');
		$to = new DateTime('last day of this month');

		if (is_numeric($year) && is_numeric($month) && uCheckDate($year . "-" . $month . "-1")) {
			$from = new DateTime('first day of ' . $year . "-" . $month);
			$to = new DateTime('last day of ' . $year . "-" . $month);
		}

		$this->from = $from;
		$this->to = $to;
	}

	/**
	 * 対象年月の名前を取得する
	 *
	 * @return string 対象年月の名前
	 */
	public function getCurrentName(): string
	{
		return $this->from->format('Y年m月');
	}

	/**
	 * 対象年月のリンクを取得する
	 *
	 * @return string 対象年月のリンク
	 */
	public function getCurrentLink($format = 'Y/m'): string
	{
		return $this->from->format($format);
	}

	/**
	 * 前月の名前を取得する
	 *
	 * @return string
	 */
	public function getPrevName(): string
	{
		$prev = clone $this->from;
		$prev->modify('-1 days');
		return $prev->format('Y年m月');
	}

	/**
	 * 前月のリンクを取得する
	 *
	 * @return string
	 */
	public function getPrevLink($format = 'Y/m'): string
	{
		$prev = clone $this->from;
		$prev->modify('-1 days');
		return $prev->format($format);
	}

	/**
	 * 翌月の名前を取得する
	 *
	 * @return string
	 */
	public function getNextName(): string
	{
		$next = clone $this->to;
		$next->modify('+1 days');
		return $next->format('Y年m月');
	}

	/**
	 * 翌月のリンクを取得する
	 *
	 * @return string
	 */
	public function getNextLink($format = 'Y/m'): string
	{
		$next = clone $this->to;
		$next->modify('+1 days');
		return $next->format($format);
	}

	/**
	 * カレンダーの開始日時を取得する
	 *
	 * @return DateTime カレンダーの開始日時
	 */
	public function getCalendarFrom(): DateTime
	{
		$w = $this->from->format('w');
		$from = clone $this->from;
		return $from->modify('-' . $w . ' days');
	}

	/**
	 * カレンダーの終了日時を取得する
	 *
	 * @return DateTime カレンダーの終了日時
	 */
	public function getCalendarTo(): DateTime
	{
		$w = $this->to->format('w');
		$to = clone $this->to;
		return $to->modify('+' . (6 - $w) . ' days');
	}

	/**
	 * 曜日配列を取得する
	 *
	 * @return array
	 */
	public function getWeekList(): array
	{
		return eWeek();
	}
}
