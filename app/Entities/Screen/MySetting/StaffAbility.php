<?php

namespace App\Entities\Screen\MySetting;

use App\Entities\Data\MStaffAbility;

class StaffAbility extends MStaffAbility
{

	protected $ability_name;

	public function getAbilityPt(): int
	{
		return is_numeric($this->ability_pt) ? $this->ability_pt : 100;
	}

	public function getPriority(): int
	{
		return is_numeric($this->priority) ? $this->priority : 1;
	}

	public function isSetting()
	{
		return (is_numeric($this->ability_pt) && is_numeric($this->priority));
	}

	public function getModeName(): string
	{
		return $this->isSetting() ? 'edit' : 'add';
	}

	public function getButtonName(): string
	{
		return $this->isSetting() ? '編集' : '追加';
	}
}
