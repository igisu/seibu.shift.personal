<?php

namespace App\Entities\Data;

use App\Entities\BaseEntity;
use DateTime;

/**
 * 操作履歴
 * t_history_my
 */
class THistoryMy extends BaseEntity
{
	protected string $history_id;
	protected string $history_time;
	protected int $history_type = 1;
	protected ?int $staff_no = null;
	protected string $staff_name = "";
	protected string $operation;


	public function getFormatHistoryDate(): string
	{
		return $this->_formatDateTime($this->history_time, 'Y/m/d');
	}

	public function getFormatHistoryTime(): string
	{
		return $this->_formatDateTime($this->history_time, 'H:i:s');
	}

	public function getFormatWeek(): string
	{
		return $this->_getWeekName($this->history_time);
	}

	/**
	 * 履歴タイプ名を取得する
	 *
	 * @return string
	 */
	public function getHistoryTypeName(): string
	{
		$eHistoryType = eHistoryType();
		return array_key_exists($this->history_type, $eHistoryType) ? $eHistoryType[$this->history_type] : "";
	}

	/**
	 * エラー履歴かどうか
	 *
	 * @return boolean
	 */
	public function isError(): bool
	{
		return ($this->history_type == 2);
	}
}
