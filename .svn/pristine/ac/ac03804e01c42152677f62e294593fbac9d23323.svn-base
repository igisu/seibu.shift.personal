<?php

namespace App\Entities\Data;

use App\Entities\BaseMasterEntity;

/**
 * シフトタイプマスタ
 * m_shift_type
 */
class MShiftType extends BaseMasterEntity
{
	protected $shift_type_cd = null;
	protected $shift_type_name = "";
	protected $multi_flg = 0;
	protected $sort = null;

	/**
	 * シフトタイプ名を取得する
	 *
	 * @return string
	 */
	public function getShiftTypeName(): string
	{
		return $this->shift_type_name ? $this->shift_type_name : '（削除されたシフトタイプ）';
	}

	/**
	 * シフトタイプモード名を取得する
	 *
	 * @return string
	 */
	public function getModeName(): string
	{
		$eShiftTypeMode = eShiftTypeMode();
		if (array_key_exists($this->multi_flg, $eShiftTypeMode)) {
			return $eShiftTypeMode[$this->multi_flg];
		}

		return "--";
	}

	public function getModeList(): array
	{
		return eShiftTypeMode();
	}
}
