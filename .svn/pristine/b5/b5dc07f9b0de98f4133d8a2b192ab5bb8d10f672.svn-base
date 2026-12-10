<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use App\Entities\MonthLinks;
use App\Entities\Screen\CalendarCell;
use App\Entities\Screen\Home\ShiftListRow;
use App\Models\Data\MStaffRequestProvisionalModel;
use DateTime;

class HomeModel extends BaseModel
{
	private MStaff $loginStaff;
	private MonthLinks $monthLinks;

	private array $myShift;		//$myRequestと統合した変数$queryResultを使用するため未使用
	private array $myRequest;	//同上 

	//シフトと希望休を併せて取得した結果を格納する配列
	private array $queryResult;

	public function __construct(MStaff $loginStaff, MonthLinks $monthLinks)
	{
		parent::__construct();

		$this->loginStaff = $loginStaff;
		$this->monthLinks = $monthLinks;

		//シフトデータを取得しておく
		// $this->_selectMyshift();

		// $this->_getMStaffRequestProvisionalList();

		//シフトデータと希望休申請状況を取得
		$this->_selectCalendarFromDB();
	}

	public function getShiftCalender(): array
	{
		//範囲の条件
		$targetMonth = $this->monthLinks->from;
		$from = $this->monthLinks->getCalendarFrom();
		$to = $this->monthLinks->getCalendarTo();

		//描画用のカレンダー用の日付
		$range = uCreateTimeRange($from, $to, 'P1D');

		//最後の日付を足す
		array_push($range, $to);

		//週番号
		$weekNum = 1;

		$result = [];

		foreach ($range as $date) {
			$w = $date->format('w');

			//週ごとに作成
			if (!array_key_exists($weekNum, $result)) {
				$result[$weekNum] = [];
			}

			$isShift = false;
			$requestStatusCd = 0;

			foreach ($this->queryResult as $recordDate) {
				//シフト登録された日付ならフラグをtrue
				if ($date == new DateTime($recordDate->target_date)) {
					$isShift = true;
				}
				//希望休申請された日付なら申請状況CDを取得
				if ($date == new DateTime($recordDate->request_date)) {
					if ($recordDate->request_status_cd == 1) {
						$requestStatusCd = 1;
					}
				}
			}
			$cell = new CalendarCell($date, $targetMonth, $isShift, $requestStatusCd, false);
			$result[$weekNum][] = $cell;

			//土曜日の処理が終わったら週番号を加算
			if ($w == 6) {
				$weekNum++;
			}
		}

		return $result;
	}

	public function getShiftList(): array
	{
		$result = [];

		foreach ($this->queryResult as $v) {
			$currentYm = $this->monthLinks->getCurrentLink('Ym');
			$date = new DateTime($v->target_date);

			//当月のみ取得
			if ($currentYm != $date->format('Ym')) {
				continue;
			}
			//シフトが割り当てられていない日付
			if (!$v->target_date) {
				continue;
			}
			//能力名がnull
			if (!$v->ability_name) {
				//continue;
				$v->ability_name = "(削除された役割)";
			}

			$row = new ShiftListRow();

			$row->fill($v);

			if (!array_key_exists($date->format('Ymd'), $result)) {
				$result[$date->format('Ymd')] = [
					'date' => $row->getTargetDateString(),
					'class' => $row->getCssClasName(),
					'rows' => []
				];
			}

			$result[$date->format('Ymd')]['rows'][] = $row;
		}

		return $result;
	}


	/**
	 * 自身のシフトデータを取得する
	 *
	 * @return void
	 */
	private function _selectMyshift(): void
	{
		//_selectCalendarFromDB()へ統合したため未使用

		$shiftYmFrom = $this->monthLinks->getPrevLink('Ym');
		$shiftYmTo = $this->monthLinks->getNextLink('Ym');

		$from = $this->monthLinks->getCalendarFrom();
		$to = $this->monthLinks->getCalendarTo();

		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	SH.shift_ym, ";
		$sql .= " 	SH.shift_type_cd, ";
		$sql .= " 	MST.shift_type_name, ";
		$sql .= " 	SR.rev, ";
		$sql .= " 	SR.target_date, ";
		$sql .= " 	SR.ability_cd, ";
		$sql .= " 	MSA.ability_name ";
		$sql .= " FROM ";
		$sql .= " 	( ";
		$sql .= " 		SELECT ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			shift_type_cd, ";
		$sql .= " 			MAX(rev) AS maxrev ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift ";
		$sql .= " 		WHERE ";
		$sql .= " 			shift_ym >= " . $this->db->escape($shiftYmFrom) . " ";
		$sql .= " 			AND shift_ym <= " . $this->db->escape($shiftYmTo) . " ";
		$sql .= " 			AND open_flg != " . $this->db->escape(0) . " ";
		$sql .= " 		GROUP BY ";
		$sql .= " 			shift_ym, ";
		$sql .= " 			shift_type_cd ";
		$sql .= " 	) AS SH ";
		$sql .= " 	 ";
		$sql .= " 	INNER JOIN ( ";
		$sql .= " 		SELECT ";
		$sql .= " 			* ";
		$sql .= " 		FROM ";
		$sql .= " 			t_shift_resource ";
		$sql .= " 		WHERE ";
		$sql .= " 			staff_no = " . $this->db->escape($this->loginStaff->staff_no) . " ";
		$sql .= " 			AND target_date >= " . $this->db->escape($from->format('Y-m-d')) . " ";
		$sql .= " 			AND target_date <= " . $this->db->escape($to->format('Y-m-d')) . " ";
		$sql .= " 	) AS SR ";
		$sql .= " 		ON SR.shift_ym = SH.shift_ym AND SR.rev = SH.maxrev AND SR.shift_type_cd = SH.shift_type_cd ";
		$sql .= " ";
		$sql .= " 	INNER JOIN m_shift_type AS MST ON MST.shift_type_cd = SH.shift_type_cd ";
		$sql .= " 	LEFT JOIN m_shift_ability AS MSA ON MSA.shift_type_cd = SR.shift_type_cd AND MSA.ability_cd = SR.ability_cd ";
		$sql .= " ORDER BY ";
		$sql .= " 	SR.target_date ASC";

		$query = $this->db->query($sql);

		$this->myShift = $query->getResult();
	}

	/**
	 * DBから希望休申請日を取得する
	 *
	 * @return void
	 */
	private function _getMStaffRequestProvisionalList()
	{
		//_selectCalendarFromDB()へ統合したため未使用

		//スタッフ希望休申請モデル
		$mStaffRequestProvisionalModel = new MStaffRequestProvisionalModel();

		$from = $this->monthLinks->getCalendarFrom();
		$to = $this->monthLinks->getCalendarTo();

		$list = $mStaffRequestProvisionalModel->list([
			'staff_no = ' => $this->loginStaff->staff_no,
			'request_date >= ' => $from->format('Y-m-d'),
			'request_date <= ' => $to->format('Y-m-d'),
			'request_status_cd = ' => 1
		]);
		$this->myRequest = $list;
	}

	/**
	 * DBからシフトと希望休申請日を併せて取得する
	 *
	 * @return void
	 */
	private function _selectCalendarFromDB(): void
	{
		//対象月とその前後の月のシフト公開状況を格納する配列
		$shiftOpenResult = $this->_selectMyshiftOpen();

		$shiftYmFrom = $this->monthLinks->getPrevLink('Ym');
		$shiftYmTo = $this->monthLinks->getNextLink('Ym');

		$from = $this->monthLinks->getCalendarFrom();
		$to = $this->monthLinks->getCalendarTo();

		//対象月に公開されているシフトが存在するか
		$noShiftInThisMonth = false;

		foreach ($shiftOpenResult as $index => $result) {
			if ($index == 0) {
				//対象月の前月に公開されているシフトが存在するか(しなければシフト取得範囲から前月を除外する)
				if ($result->RESULT == 0) {
					$shiftYmFrom = $this->monthLinks->getCurrentLink('Ym');
					$from = new DateTime('first day of ' . $this->monthLinks->getCurrentLink('Y-m'));
				}
			} else if ($index == 1) {
				//対象月に公開されているシフトが存在しなければ、カレンダーから対象月を除外する
				if ($result->RESULT == 0) {
					$noShiftInThisMonth = true;
				}
			} else {
				//対象月の翌月に公開されているシフトが存在するか(しなければシフト取得範囲から翌月を除外する)
				if ($result->RESULT == 0) {
					$shiftYmTo = $this->monthLinks->getCurrentLink('Ym');
					$to = new DateTime('last day of ' . $this->monthLinks->getCurrentLink('Y-m'));
				}
			}
		}

		//	勤務日(希望休申請日かどうかは問わない)と希望休申請日(勤務のない日のみ)を結合して並び替え
		//
		//	SELECT(
		// 	SELECT (
		//			shift_ym, shift_type_cd, shift_type_name, rev, target_date, ability_cd, ability_name, request_date, request_status_cd, 勤務日or希望休申請日 as coalesce_date(時系列順に並べる用), シフトym or 希望休ym as coalesce_ym(WHERE用)
		//		) AS SHIFT WHERE (シフトの入ってる日のみ 希望休関連の値はnullでもok)
		// 	UNION ALL 
		//		SELECT (
		//			同上
		//		) AS REQUEST WHERE (希望休が申請されている日のみ シフト関連は必ずnull)
		//	) AS RESULT
		//
		// ORDER BY coalesce_date ASC、シフトタイプCD ASC、能力CD ASC

		$sql = "";
		$sql .= " SELECT ";
		$sql .= " 	* ";
		$sql .= " FROM ";
		$sql .= " ( ";
		$sql .= " 	SELECT ";
		$sql .= "		SHIFT.shift_ym, ";
		$sql .= "		SHIFT.shift_type_cd, ";
		$sql .= "		SHIFT.shift_type_name, ";
		$sql .= "		SHIFT.rev, ";
		$sql .= "		SHIFT.target_date, ";
		$sql .= "		SHIFT.ability_cd, ";
		$sql .= "		SHIFT.ability_name, ";
		$sql .= "		REQUEST.request_date, ";
		$sql .= "		REQUEST.request_status_cd, ";
		$sql .= "		COALESCE(CAST(SHIFT.target_date AS DATE), CAST(REQUEST.request_date AS DATE)) AS coalesce_date, ";
		$sql .= "		COALESCE (CAST(SHIFT.shift_ym AS CHAR(6)) , CAST(REQUEST.request_ym AS CHAR(6))) AS coalesce_ym ";
		$sql .= " 	FROM ";
		$sql .= "	( ";
		$sql .= " 		SELECT ";
		$sql .= " 			SH.shift_ym, ";
		$sql .= " 			SH.shift_type_cd, ";
		$sql .= " 			MST.shift_type_name, ";
		$sql .= "		 	SR.rev, ";
		$sql .= " 			SR.target_date, ";
		$sql .= " 			SR.ability_cd, ";
		$sql .= " 			MSA.ability_name ";
		$sql .= " 		FROM ";
		$sql .= " 		( ";
		$sql .= " 			SELECT ";
		$sql .= " 				shift_ym, ";
		$sql .= " 				shift_type_cd, ";
		$sql .= " 				MAX(rev) AS maxrev ";
		$sql .= " 			FROM ";
		$sql .= " 				t_shift ";
		$sql .= " 			WHERE ";
		$sql .= " 				shift_ym >= " . $this->db->escape($shiftYmFrom) . " ";
		$sql .= " 				AND shift_ym <= " . $this->db->escape($shiftYmTo) . " ";
		$sql .= " 				AND open_flg != " . $this->db->escape(0) . " ";
		$sql .= " 			GROUP BY ";
		$sql .= " 				shift_ym, ";
		$sql .= " 				shift_type_cd ";
		$sql .= " 		) AS SH ";
		$sql .= " 	 	";
		$sql .= " 		INNER JOIN ";
		$sql .= "		(";
		$sql .= " 			SELECT ";
		$sql .= " 				* ";
		$sql .= " 			FROM ";
		$sql .= " 				t_shift_resource ";
		$sql .= " 			WHERE ";
		$sql .= " 				staff_no = " . $this->db->escape($this->loginStaff->staff_no) . " ";
		$sql .= " 				AND target_date >= " . $this->db->escape($from->format('Y-m-d')) . " ";
		$sql .= " 				AND target_date <= " . $this->db->escape($to->format('Y-m-d')) . " ";
		$sql .= " 		) AS SR ";
		$sql .= " 			ON SR.shift_ym = SH.shift_ym AND SR.rev = SH.maxrev AND SR.shift_type_cd = SH.shift_type_cd ";
		$sql .= " 		";
		$sql .= " 		INNER JOIN ";
		$sql .= "			m_shift_type AS MST ON MST.shift_type_cd = SH.shift_type_cd ";
		$sql .= " 		LEFT JOIN ";
		$sql .= "			m_shift_ability AS MSA ON MSA.shift_type_cd = SR.shift_type_cd AND MSA.ability_cd = SR.ability_cd ";
		$sql .= "	) AS SHIFT ";
		$sql .= "	LEFT JOIN ";
		$sql .= "	( ";
		$sql .= "		SELECT ";
		$sql .= "			* ";
		$sql .= "		FROM ";
		$sql .= "			m_staff_request_provisional ";
		$sql .= "		WHERE ";
		$sql .= " 			staff_no = " . $this->db->escape($this->loginStaff->staff_no) . " ";
		$sql .= " 			AND request_date >= " . $this->db->escape($from->format('Y-m-d')) . " ";
		$sql .= " 			AND request_date <= " . $this->db->escape($to->format('Y-m-d')) . " ";
		$sql .= "			AND request_status_cd = 1 ";
		$sql .= "	) AS REQUEST ";
		$sql .= "	ON SHIFT.target_date = REQUEST.request_date ";
		$sql .= "	 ";
		$sql .= "	UNION ";
		$sql .= "	 ";
		$sql .= "	SELECT ";
		$sql .= "		SHIFT.shift_ym, ";
		$sql .= "		SHIFT.shift_type_cd, ";
		$sql .= "		SHIFT.shift_type_name, ";
		$sql .= "		SHIFT.rev, ";
		$sql .= "		SHIFT.target_date, ";
		$sql .= "		SHIFT.ability_cd, ";
		$sql .= "		SHIFT.ability_name, ";
		$sql .= "		REQUEST.request_date, ";
		$sql .= "		REQUEST.request_status_cd, ";
		$sql .= "		COALESCE (CAST(SHIFT.target_date AS DATE) , CAST(REQUEST.request_date AS DATE)) AS coalesce_date, ";
		$sql .= "		COALESCE (CAST(SHIFT.shift_ym AS CHAR(6)) , CAST(REQUEST.request_ym AS CHAR(6))) AS coalesce_ym ";
		$sql .= " 	FROM ";
		$sql .= "	( ";
		$sql .= " 		SELECT ";
		$sql .= " 			SH.shift_ym, ";
		$sql .= " 			SH.shift_type_cd, ";
		$sql .= " 			MST.shift_type_name, ";
		$sql .= "		 	SR.rev, ";
		$sql .= " 			SR.target_date, ";
		$sql .= " 			SR.ability_cd, ";
		$sql .= " 			MSA.ability_name ";
		$sql .= " 		FROM ";
		$sql .= " 		( ";
		$sql .= " 			SELECT ";
		$sql .= " 				shift_ym, ";
		$sql .= " 				shift_type_cd, ";
		$sql .= " 				MAX(rev) AS maxrev ";
		$sql .= " 			FROM ";
		$sql .= " 				t_shift ";
		$sql .= " 			WHERE ";
		$sql .= " 				shift_ym >= " . $this->db->escape($shiftYmFrom) . " ";
		$sql .= " 				AND shift_ym <= " . $this->db->escape($shiftYmTo) . " ";
		$sql .= " 				AND open_flg != " . $this->db->escape(0) . " ";
		$sql .= " 			GROUP BY ";
		$sql .= " 				shift_ym, ";
		$sql .= " 				shift_type_cd ";
		$sql .= " 		) AS SH ";
		$sql .= " 	 	";
		$sql .= " 		INNER JOIN ";
		$sql .= "		(";
		$sql .= " 			SELECT ";
		$sql .= " 				* ";
		$sql .= " 			FROM ";
		$sql .= " 				t_shift_resource ";
		$sql .= " 			WHERE ";
		$sql .= " 				staff_no = " . $this->db->escape($this->loginStaff->staff_no) . " ";
		$sql .= " 				AND target_date >= " . $this->db->escape($from->format('Y-m-d')) . " ";
		$sql .= " 				AND target_date <= " . $this->db->escape($to->format('Y-m-d')) . " ";
		$sql .= " 		) AS SR ";
		$sql .= " 			ON SR.shift_ym = SH.shift_ym AND SR.rev = SH.maxrev AND SR.shift_type_cd = SH.shift_type_cd ";
		$sql .= " 		";
		$sql .= " 		INNER JOIN ";
		$sql .= "			m_shift_type AS MST ON MST.shift_type_cd = SH.shift_type_cd ";
		$sql .= " 		LEFT JOIN ";
		$sql .= "			m_shift_ability AS MSA ON MSA.shift_type_cd = SR.shift_type_cd AND MSA.ability_cd = SR.ability_cd ";
		$sql .= "	) AS SHIFT ";
		$sql .= "	RIGHT JOIN ";
		$sql .= "	( ";
		$sql .= "		SELECT ";
		$sql .= "			* ";
		$sql .= "		FROM ";
		$sql .= "			m_staff_request_provisional ";
		$sql .= "		WHERE ";
		$sql .= " 			staff_no = " . $this->db->escape($this->loginStaff->staff_no) . " ";
		$sql .= " 			AND request_date >= " . $this->db->escape($from->format('Y-m-d')) . " ";
		$sql .= " 			AND request_date <= " . $this->db->escape($to->format('Y-m-d')) . " ";
		$sql .= "			AND request_status_cd = 1 ";
		$sql .= "	) AS REQUEST ";
		$sql .= "	ON SHIFT.target_date = REQUEST.request_date ";
		$sql .= "	WHERE SHIFT.target_date IS NULL ";
		$sql .= " ) AS RESULT ";
		if ($noShiftInThisMonth) {
			$sql .= "WHERE RESULT.coalesce_ym != " . $this->db->escape($this->monthLinks->getCurrentLink('Ym')) . " ";
		}
		$sql .= " ORDER BY ";
		$sql .= " 	RESULT.coalesce_date ASC, RESULT.shift_type_cd ASC, RESULT.ability_cd ASC ";

		$query = $this->db->query($sql);

		$this->queryResult = $query->getResult();
	}

	/**
	 * 自身のシフトの公開状況を取得する
	 * 公開されている場合は割り当てられた能力数を取得する
	 *
	 * @return array
	 */
	private function _selectMyshiftOpen(): array
	{
		$shiftYmFrom = $this->monthLinks->getPrevLink('Ym');
		$shiftYmCurrent = $this->monthLinks->getCurrentLink('Ym');
		$shiftYmTo = $this->monthLinks->getNextLink('Ym');

		$sql = "";

		$sql .= " SELECT ";
		$sql .= " 	" . $this->db->escape($shiftYmFrom) . " AS MONTH,";
		$sql .= " 	COUNT(open_flg) AS RESULT ";
		$sql .= " FROM ";
		$sql .= "	t_shift ";
		$sql .= " LEFT JOIN ";
		$sql .= " 	m_staff_ability ";
		$sql .= " ON ";
		$sql .= " 	t_shift.shift_type_cd = m_staff_ability.shift_type_cd ";
		$sql .= " WHERE ";
		$sql .= "	shift_ym = " . $this->db->escape($shiftYmFrom) . " ";
		$sql .= "	AND open_flg != " . $this->db->escape(0) . " ";
		$sql .= "	AND staff_no = " . $this->db->escape($this->loginStaff->staff_no) . " ";
		$sql .= " UNION ";
		$sql .= " SELECT ";
		$sql .= " 	" . $this->db->escape($shiftYmCurrent) . " AS MONTH,";
		$sql .= " 	COUNT(open_flg) AS RESULT ";
		$sql .= " FROM ";
		$sql .= "	t_shift ";
		$sql .= " LEFT JOIN ";
		$sql .= " 	m_staff_ability ";
		$sql .= " ON ";
		$sql .= " 	t_shift.shift_type_cd = m_staff_ability.shift_type_cd ";
		$sql .= " WHERE ";
		$sql .= "	shift_ym = " . $this->db->escape($shiftYmCurrent) . " ";
		$sql .= "	AND open_flg != " . $this->db->escape(0) . " ";
		$sql .= "	AND staff_no = " . $this->db->escape($this->loginStaff->staff_no) . " ";
		$sql .= " UNION ";
		$sql .= " SELECT ";
		$sql .= " 	" . $this->db->escape($shiftYmTo) . " AS MONTH,";
		$sql .= " 	COUNT(open_flg) AS RESULT ";
		$sql .= " FROM ";
		$sql .= "	t_shift ";
		$sql .= " LEFT JOIN ";
		$sql .= " 	m_staff_ability ";
		$sql .= " ON ";
		$sql .= " 	t_shift.shift_type_cd = m_staff_ability.shift_type_cd ";
		$sql .= " WHERE ";
		$sql .= "	shift_ym = " . $this->db->escape($shiftYmTo) . " ";
		$sql .= "	AND open_flg != " . $this->db->escape(0) . " ";
		$sql .= "	AND staff_no = " . $this->db->escape($this->loginStaff->staff_no) . " ";

		$query = $this->db->query($sql);

		return $query->getResult();
	}
}
