<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use App\Entities\MonthLinks;
use App\Models\BaseModel;
use App\Entities\Data\MStaffRequestProvisional;
use App\Models\Data\MStaffRequestProvisionalModel;
use DateTime;
use App\Entities\Screen\CalendarCell;
use App\Entities\Screen\Holiday\HolidayListRow;
use Exception;

class HolidayModel extends BaseModel
{

	private MStaff $loginStaff;
	private MonthLinks $monthLinks;
	private array $calendar;
	private array $myRequest;

	public function __construct(MStaff $loginStaff, MonthLinks $monthLinks)
	{
		parent::__construct();

		$this->loginStaff = $loginStaff;
		$this->monthLinks = $monthLinks;

		//履歴用モデル
		$this->historyModel = new HistoryModel($loginStaff);

		$this->_getMStaffRequestProvisionalList();
	}

	public function getList()
	{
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

		return $list;
	}

	/**
	 * DBから対象月のカレンダーを取得する
	 *
	 * @param [type] $staffRequestProvisionalList
	 * @return array
	 */
	public function getCalender(): array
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

			$requestStatusCd = 0;

			//希望休申請リストの日付とカレンダーの日付が一致したら、カレンダーへ申請状況CDを入れる
			foreach ($this->myRequest as $request) {
				if ($date == new DateTime($request->request_date)) {
					if ($request->request_status_cd == 1) {
						$requestStatusCd = 1;
					}
				}
			}

			$canRequest = $date >= $this->siteSettings->getLimitFromDate() && $date  <  $this->siteSettings->getLimitOverDate();

			$cell = new CalendarCell($date, $targetMonth, false, $requestStatusCd, $canRequest);

			$result[$weekNum][] = $cell;

			//土曜日の処理が終わったら週番号を加算
			if ($w == 6) {
				$weekNum++;
			}
		}

		$this->calendar = $result;
		return $result;
	}

	public function getRequestStatusCd($requestDate)
	{
		foreach ($this->calendar as $week) {
			foreach ($week as $date) {
				if (new DateTime($date->getDateString('Y-m-d')) == $requestDate) {
					return $date->getRequestStatusCd();
				}
			}
		}
	}

	public function getRequestList($year, $month): array
	{
		$result = [];

		foreach ($this->calendar as $week) {
			foreach ($week as $date) {
				if ($date->getDateString('Ym') == $year . $month && $date->getRequestStatusCd() == 1) {
					$row = new HolidayListRow(new DateTime($date->getDateString('Ymd')), $date->getRequestStatusCd());
					$result[] = $row;
				}
			}
		}
		return $result;
	}

	public function validateAdd($postedDate): bool
	{
		//validateDelete()との違いは && $originalDate->getRequestStatusCd()のみ
		$targetDate = null;
		$wrongFlg = false;

		try {
			$targetDate = new DateTime($postedDate);
		} catch (Exception $ex) {
			$wrongFlg = true;
		}

		if (!$wrongFlg) {

			//カレンダーを一次元配列へ変換する(バリデーション用)
			$exCalendarArray = [];
			$exCalendarDateStringArray = [];
			$exCalendar = $this->getCalender();
			foreach ($exCalendar as $week) {
				foreach ($week as $date) {
					$exCalendarArray[] = $date;
					$exCalendarDateStringArray[] = $date->getDateString('Ymd');
				}
			}

			if (in_array($targetDate->format('Ymd'), $exCalendarDateStringArray)) {
				//申請できない日に申請されている
				foreach ($exCalendarArray as $originalDate) {
					if ($originalDate->getDateString('Ymd') == $targetDate->format('Ymd') && $originalDate->getRequestStatusCd() == 1) {
						$wrongFlg = true;
					}
					if ($targetDate < $this->siteSettings->getLimitFromDate() || $targetDate >= $this->siteSettings->getLimitOverDate()) {
						$wrongFlg = true;
					}
				}
			} else {
				//カレンダーの期間外に申請されている
				$wrongFlg = true;
			}
		}

		return !$wrongFlg;
	}

	public function validateDelete($postedDate): bool
	{
		$deleteDate = null;
		$wrongFlg = false;

		try {
			$deleteDate = new DateTime($postedDate);
		} catch (Exception $ex) {
			$wrongFlg = true;
		}

		if (!$wrongFlg) {

			//カレンダーを一次元配列へ変換する(バリデーション用)
			$exCalendarArray = [];
			$exCalendarDateStringArray = [];
			$exCalendar = $this->getCalender();
			foreach ($exCalendar as $week) {
				foreach ($week as $date) {
					$exCalendarArray[] = $date;
					$exCalendarDateStringArray[] = $date->getDateString('Ymd');
				}
			}

			if (in_array($deleteDate->format('Ymd'), $exCalendarDateStringArray)) {
				//申請できない日に申請されている
				foreach ($exCalendarArray as $originalDate) {
					if ($originalDate->getDateString('Ymd') == $deleteDate->format('Ymd') && $originalDate->getRequestStatusCd() != 1) {
						$wrongFlg = true;
					}
					if ($deleteDate < $this->siteSettings->getLimitFromDate() || $deleteDate >= $this->siteSettings->getLimitOverDate()) {
						$wrongFlg = true;
					}
				}
			} else {
				//カレンダーの期間外に申請されている
				$wrongFlg = true;
			}
		}

		return !$wrongFlg;
	}

	public function addHoliday($date): bool
	{
		$addDate = new MStaffRequestProvisional();

		$now = new DateTime();

		$addDate->staff_no = $this->loginStaff->staff_no;
		$addDate->request_date = $date->format('Y-m-d');
		$addDate->request_ym = $date->format('Ym');
		$addDate->request_status_cd = 1;
		$addDate->create_user = $this->loginStaff->staff_name;
		$addDate->create_date = $now->format('Y-m-d H:i:s');
		$addDate->last_modify = $now->format('Y-m-d H:i:s');
		$addDate->last_modify_user = $this->loginStaff->staff_name;

		$mStaffRequestProvisionalModel = new MStaffRequestProvisionalModel();
		$result = $mStaffRequestProvisionalModel->add($addDate);

		//履歴をセット
		if ($result) {
			$this->historyModel->add($date->format('Y年m月d日の') . "希望休を申請しました。", $result);
		} else {
			$this->historyModel->add($date->format('Y年m月d日の') . "希望休の申請に失敗しました。", $result);
		}

		return $result;
	}

	public function deleteHoliday($date): bool
	{
		$deleteDate = new MStaffRequestProvisional();

		$now = new DateTime();

		$deleteDate->staff_no = $this->loginStaff->staff_no;
		$deleteDate->request_date = $date->format('Y-m-d');
		$deleteDate->request_ym = $date->format('Ym');
		$deleteDate->request_status_cd = 1;
		$deleteDate->last_modify = $now->format('Y-m-d H:i:s');
		$deleteDate->last_modify_user = $this->loginStaff->staff_name;

		$mStaffRequestProvisionalModel = new MStaffRequestProvisionalModel();
		$result = $mStaffRequestProvisionalModel->remove($deleteDate);

		//履歴をセット
		if ($result) {
			$this->historyModel->add($date->format('Y年m月d日の') . "希望休申請を削除しました。", $result);
		} else {
			$this->historyModel->add($date->format('Y年m月d日の') . "希望休申請の削除に失敗しました。", $result);
		}

		return $result;
	}

	private function _getMStaffRequestProvisionalList()
	{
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
}
