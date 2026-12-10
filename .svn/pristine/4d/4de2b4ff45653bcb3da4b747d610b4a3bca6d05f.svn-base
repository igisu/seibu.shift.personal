<?php

namespace App\Entities\Screen\Home;

use App\Entities\BaseEntity;
use DateTime;

class ShiftListRow extends BaseEntity
{
	protected string $shift_ym;
	protected int $shift_type_cd;
	protected string $shift_type_name;
	protected int $rev;
	protected string $target_date;
	protected int $ability_cd;
	protected string $ability_name;

	/**
	 * フォーマットされた対象日付を文字列として取得する
	 *
	 * @return string フォーマットされた日付文字列
	 */
	public function getTargetDateString(): string
	{
		$date = new DateTime($this->target_date);
		$w = $date->format("w");
		$str = $date->format("Y年m月d日");

		$eWeek = eWeek();

		if (array_key_exists($w, $eWeek)) {
			$str .= "(" . $eWeek[$w] . ")";
		}

		return $str;
	}

	/**
	 * シフトの説明を取得する
	 *
	 * @return string シフトの説明
	 */
	public function getShiftDescription(): string
	{
		return $this->shift_type_name . " " . $this->ability_name;
	}

	public function getCssClasName(): string
	{
		$str = "";

		$now = new DateTime();
		$targetDate = new DateTime($this->target_date);

		if ($now->format("Y-m-d") > $targetDate->format("Y-m-d")) {
			$str .= " passed ";
		}

		if ($now->format("Y-m-d") == $targetDate->format("Y-m-d")) {
			$str .= " today ";
		}

		return $str;
	}
}
