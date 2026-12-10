<?php

namespace App\Entities\Screen\MySetting;

use App\Entities\Data\MShiftType;

class StaffAbilityList extends MShiftType
{

	/**
	 * スタッフアビリティ
	 *
	 * @var array<StaffAbility>
	 */
	protected array $abilityList = [];

	public function setStaffAbility(object $data): void
	{
		$staffAbility = new StaffAbility();
		$staffAbility->fill($data);
		$this->abilityList[] = $staffAbility;
	}

	public function getAbilityList()
	{
		return $this->abilityList;
	}
}
