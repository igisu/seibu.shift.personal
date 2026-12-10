<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use App\Entities\Data\TAuthMy;
use App\Models\Data\MStaffModel;
use App\Models\Data\TAuthMyModel;
use DateTime;

class LoginModel extends BaseModel
{

	private MStaff $loginStaff;
	private string $authKey;

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * ログインを実行する
	 *
	 * @param string $id
	 * @param string $pw
	 * @return boolean
	 */
	public function doLogin(string $id, string $pw): bool
	{
		if (!$id || !$pw) {
			$this->message = "IDとパスワードを入力してください。";
			return false;
		}

		$where = [
			'login_id' => $id,
			'login_pw' => $pw,
			'disabled_flg' => 0
		];

		//スタッフを取得
		$mStaffModel = new MStaffModel();
		$staff = $mStaffModel->read($where);

		if (!$staff) {
			$this->message = "IDまたはパスワードが正しくありません。";
			return false;
		}

		$this->loginStaff = $staff;

		//履歴用
		$historyModel = new HistoryModel($staff);
		$historyModel->add('ログインしました。');

		return true;
	}

	/**
	 * 認証キーを作成する
	 *
	 * @param string $ip IPアドレス
	 * @param string $ua UA
	 * @return boolean
	 */
	public function doAuth(string $ip, string $ua): bool
	{

		$this->authKey = uCreateAuthKey($this->loginStaff->staff_no);
		$now = new DateTime();

		$tAuthMy = new TAuthMy();
		$tAuthMy->auth_key    = $this->authKey;
		$tAuthMy->staff_no    = $this->loginStaff->staff_no;
		$tAuthMy->ip_address  = $ip;
		$tAuthMy->ua          = $ua;
		$tAuthMy->auth_date   = $now->format('Y-m-d H:i:s');
		$tAuthMy->reauth_date = $now->format('Y-m-d H:i:s');

		$tAuthModel = new TAuthMyModel();

		if (!$tAuthModel->add($tAuthMy)) {
			$this->message = "認証処理に失敗しました。再度お試しください。";
			return false;
		}

		return true;
	}

	/**
	 * 認証キーが有効かどうか
	 *
	 * @return boolean
	 */
	public function isAuth($authKey): bool
	{
		$tAuthMyModel = new TAuthMyModel();
		$tAuthMy = $tAuthMyModel->read(['auth_key' => $authKey]);

		if (!$tAuthMy) {
			return false;
		}

		$mStaffModel = new MStaffModel();
		$mStaff = $mStaffModel->read([
			'staff_no' => $tAuthMy->staff_no,
			'disabled_flg' => 0
		]);

		if (!$mStaff) {
			return false;
		}

		$this->loginStaff = $mStaff;

		//設定に基づいて認証時間を更新
		$now = new DateTime();

		$interval = $this->siteSettings->getReauthInterval();
		$reAuthDate = new DateTime($tAuthMy->reauth_date);
		$limitDate = new DateTime('- ' . $interval . ' minute');

		//設定日時よりも古い認証キーは再認証時間を更新する
		if ($reAuthDate < $limitDate) {
			$tAuthMy->reauth_date = $now->format('Y-m-d H:i:s');
			$tAuthMyModel->edit($tAuthMy);
		}

		return true;
	}

	public function doLogout($authKey)
	{
		$tAuthMyModel = new TAuthMyModel();
		return $tAuthMyModel->remove($authKey);
	}


	/**
	 * 作成された認証キーを取得する
	 *
	 * @return string
	 */
	public function getAuthKey(): string
	{
		return $this->authKey;
	}

	/**
	 * ログインしているスタッフを取得する
	 *
	 * @return MStaff
	 */
	public function getLoginStaff(): MStaff
	{
		return $this->loginStaff;
	}
}
