<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;
use Config\SiteSettings;

class BaseModel
{
	/**
	 * サイト設定
	 *
	 * @var SiteSettings
	 */
	protected SiteSettings $siteSettings;
	protected string $message = "";
	protected BaseConnection $db;

	public function __construct()
	{
		$this->db = db_connect();

		// サイト設定読込
		$this->siteSettings = config('SiteSettings');
	}

	/**
	 * メッセージを取得する
	 *
	 * @return string
	 */
	public function getMessage(): string
	{
		return $this->message;
	}

	/**
	 * 履歴用モデル
	 *
	 * @var HistoryModel
	 */
	protected HistoryModel $historyModel;
}
