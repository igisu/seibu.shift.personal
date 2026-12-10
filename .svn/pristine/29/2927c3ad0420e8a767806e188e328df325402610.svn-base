<?php

namespace App\Entities\Data;

use App\Entities\BaseMasterEntity;

/**
 * スタッフマスタ
 * m_staff
 */
class MStaff extends BaseMasterEntity
{
	protected $staff_no = null;
	protected $staff_name = "";
	protected $week_workday = null;
	protected $week_holiday = null;
	protected $avoid_stepstone_flg = 0;
	protected $twice_work_flg = 0;
	protected $login_id = null;
	protected $login_pw = null;
	protected $sort;
	protected $disabled_flg = 0;

	/**
	 * 設定された勤務曜日を文字列から配列へ変更して取得する
	 *
	 * @return array
	 */
	public function getWeekHolidayArray(): array
	{
		if (is_null($this->week_holiday)) {
			return [];
		}

		return explode(',', $this->week_holiday);
	}

	public function getWeekWorkday(): string
	{
		if (!is_numeric($this->week_workday)) {
			return "--";
		}
		return $this->week_workday;
	}

	public function isAvoidStepstone(): bool
	{
		return ($this->avoid_stepstone_flg == 1);
	}

	public function isTwiceWork(): bool
	{
		return ($this->twice_work_flg == 1);
	}

	public function isDisabled(): bool
	{
		return ($this->disabled_flg == 1);
	}

	/**
	 * 自身のデータかどうか
	 * 
	 *
	 * @param integer $myStaffNo 自身のスタッフNO
	 * @return boolean true = 自分 , false = 自分以外
	 */
	public function isMyself(int $myStaffNo): bool
	{
		//自身のスタッフ情報は無効化出来ない
		return ($this->staff_no == $myStaffNo);
	}
}
