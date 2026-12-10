<?php

namespace App\Entities\Screen\Holiday;

use App\Entities\BaseEntity;
use DateTime;

class HolidayListRow extends BaseEntity
{
	protected DateTime $request_date;
	protected int $request_status_cd = 0;

	public function __construct(DateTime $request_date, int $request_status_cd)
	{
		$this->request_date = $request_date;
		$this->request_status_cd = $request_status_cd;
	}

	/**
	 * フォーマットされた対象日付を文字列として取得する
	 *
	 * @return string フォーマットされた日付文字列
	 */
	public function getTargetDateString(): string
	{
		$date = new DateTime($this->request_date->format('Ymd'));
		$w = $date->format("w");
		$str = $date->format("Y年m月d日");

		$eWeek = eWeek();

		if (array_key_exists($w, $eWeek)) {
			$str .= "(" . $eWeek[$w] . ")";
		}

		return $str;
	}

	public function getCssClasName(): string
	{
		$str = "";

		$now = new DateTime();
		$request_date = new DateTime($this->request_date->format('Ymd'));

		if ($now->format("Y-m-d") > $request_date->format("Y-m-d")) {
			$str .= " passed ";
		}

		if ($now->format("Y-m-d") == $request_date->format("Y-m-d")) {
			$str .= " today ";
		}

		return $str;
	}

	public function getRequestStatusCSSClass(string $baseClassName = null): string
	{
		if ($baseClassName != null) {
			$baseClassName = $baseClassName . ' ';
		} else {
			$baseClassName = '';
		}

		switch ($this->request_status_cd) {
			case '1':
				return $baseClassName . 'requesting';
			case '2':
				return $baseClassName . 'approved';
			case '3':
				return $baseClassName . 'rejected';
			default:
				return $baseClassName;
		}
	}

	public function getRequestStatusName(): string
	{

		$eRequestHolidayStatus = eRequestHolidayStatus();

		if (array_key_exists($this->request_status_cd, $eRequestHolidayStatus)) {
			return $eRequestHolidayStatus[$this->request_status_cd];
		}

		return '未申請';
	}
}
