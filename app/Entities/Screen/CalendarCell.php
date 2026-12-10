<?php


namespace App\Entities\Screen;

use App\Entities\BaseEntity;
use DateTime;

class CalendarCell extends BaseEntity
{
	private DateTime $date;
	private DateTime $targetMonth;
	private bool $isShift;

	private int $requestStatusCd = 0;

	private bool $canRequest = false;

	public function __construct(
		DateTime $date,
		DateTime $targetMonth,
		bool $isShift,
		int $requestStatusCd,
		bool $canRequest,
	) {
		$this->date = $date;
		$this->targetMonth = $targetMonth;
		$this->isShift = $isShift;
		$this->requestStatusCd = $requestStatusCd;
		$this->canRequest = $canRequest;
	}

	/**
	 * カレンダー上の日付文字列を取得する
	 *
	 * @param string $format 日付フォーマット
	 * @return string
	 */
	public function getDateString($format = 'j'): string
	{
		return $this->date->format($format);
	}

	/**
	 * 1セルあたりのCSSクラス名を取得する
	 *
	 * @return string
	 */
	public function getCssClassName(): string
	{
		$cssName = "";

		//対象月かどうか
		if ($this->date->format('Ym') != $this->targetMonth->format('Ym')) {
			$cssName .= " non-target";
		}

		//シフトが入っているかどうか
		if ($this->isShift) {
			$cssName .= " on-shift";
		} else if ($this->requestStatusCd == 1) {
			$cssName .= " on-holiday";
		}

		return $cssName;
	}

	/**
	 * シフト状態のシンボルを取得する
	 */
	public function getShiftStatusSymbol(): string
	{
		$returnText = "";
		if ($this->isShift) {
			$returnText .= '<i class="bi bi-circle-fill"></i>';
		} else if ($this->requestStatusCd == 1) {
			$returnText .= '休';
		}
		return $returnText;
	}

	/**
	 * 今日かどうかを判定する
	 *
	 * @return boolean
	 */
	public function isToday(): bool
	{
		return $this->date->format('Y-m-d') == (new DateTime())->format('Y-m-d');
	}

	/**
	 * 申請状況CDを取得する
	 * 0:未申請
	 * 1:申請済
	 * 2:ユーザーにより申請取消済み
	 * 
	 * @return int
	 */
	public function getRequestStatusCd(): int
	{
		return $this->requestStatusCd;
	}

	public function getRequestStatusName(): string
	{
		if ($this->requestStatusCd == 1) {
			return '申請';
		} else {
			return '';
		}
	}

	public function canRequest(): bool
	{
		return $this->canRequest;
	}

	public function getIsShift(): bool
	{
		return $this->isShift;
	}

	//シフトと希望休申請を非表示にする
	public function setNonVisibleMonthDate(): void
	{
		$this->isShift = false;
		$this->requestStatusCd = 0;
	}

	public function getRequestStateCSS(): string
	{
		$cssName = "request-state";
		//希望休を申請可能な日付か
		if ($this->canRequest) {
			$cssName .= " can-request";
		}
		return $cssName;
	}
}
