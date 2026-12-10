<?php

namespace App\Models;


use App\Entities\Data\MStaff;
use App\Entities\Data\THistoryMy;
use App\Models\Data\THistoryMyModel;
use DateTime;

class HistoryModel
{

	private MStaff $loginStaff;

	public function __construct(MStaff $loginStaff)
	{
		//ログインスタッフ情報をセット
		$this->loginStaff = $loginStaff;
	}

	/**
	 * 操作履歴を残す
	 *
	 * @param string $body 操作履歴内容
	 * @param boolean $isSuccess 成功かどうか
	 * @return void
	 */
	public function add(string $body, bool $isSuccess = true): void
	{
		$now = new DateTime();

		//内容をセット
		$tHistory = new THistoryMy();
		$tHistory->history_id = $this->createHistoryNo();
		$tHistory->history_time = $now->format('Y-m-d H:i:s');
		$tHistory->history_type = ($isSuccess) ? 1 : 2;
		$tHistory->staff_no = $this->loginStaff->staff_no;
		$tHistory->staff_name = $this->loginStaff->staff_name;
		$tHistory->operation = $body;

		//登録
		$tHistoryModel = new THistoryMyModel();
		$tHistoryModel->add($tHistory);
	}

	/**
	 * 操作履歴IDを作成する
	 *
	 * @return string
	 */
	private function createHistoryNo(): string
	{
		$now = new DateTime();

		$pattern = $now->format('Ymd') . 'yxxxxxxx' . $now->format('His') . 'xxxxx' . $this->loginStaff->staffNo . 'xxxxx';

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
