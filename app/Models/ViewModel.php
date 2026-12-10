<?php

namespace App\Models;

use App\Entities\Data\MStaff;
use Config\SiteSettings;
use DateTime;

class ViewModel
{
	private SiteSettings $siteSettings;
	private MStaff $loginStaff;

	private string $bodyId;
	private string $pageTitle = "";
	private string $pageTitleSub = "";
	private string $backUrl = "";
	private string $backButtonName = "戻る";
	private string $message = "";
	private string $messsageLevel = "";
	private string $loaderText = "処理中";

	private array $page = [];

	public function __construct()
	{
		// サイト設定読込
		$this->siteSettings = config('SiteSettings');
	}

	/**
	 * サイトタイトルを取得する
	 *
	 * @return void
	 */
	public function getSiteName(): string
	{
		return $this->siteSettings->getSiteName();
	}


	public function getEnumWeek(): array
	{
		return $this->siteSettings->getEnumWeek();
	}

	public function getPerPage(): int
	{
		return $this->siteSettings->getPerPage();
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

	/**
	 * ログインしているスタッフをセットする
	 *
	 * @param MStaff $staff
	 * @return void
	 */
	public function setLoginStaff(MStaff $staff): void
	{
		$this->loginStaff = $staff;
	}

	/**
	 * 現在時刻を取得する
	 *
	 * @return void
	 */
	public function getToday()
	{
		return new DateTime();
	}

	/**
	 * CSSパスを取得する
	 *
	 * @return string
	 */
	public function getCssPath(): string
	{
		// CSSファイル読み込み
		$cssPath = "assets/css/style.css";
		if (uIsRelease()) {
			$cssPath = "assets/css/style.min.css";
		}
		return site_url(uGetFileTimestamp($cssPath));
	}

	/**
	 * 印刷専用CSSパスを取得する
	 *
	 * @return string
	 */
	public function getCssPathForPrint(): string
	{
		// CSSファイル読み込み
		$cssPath = "assets/css/print.css";
		if (uIsRelease()) {
			$cssPath = "assets/css/print.min.css";
		}
		return site_url(uGetFileTimestamp($cssPath));
	}

	/**
	 * Vueパスを取得する
	 *
	 * @return string
	 */
	public function getVuePath(): string
	{
		// Vueファイル読み込み
		$vuePath = "assets/vendor/vue.global.js";
		if (uIsRelease()) {
			$vuePath = "assets/vendor/vue.global.prod.js";
		}
		return site_url($vuePath);
	}

	/**
	 * Vue-flatpickrパスを取得する
	 *
	 * @return string
	 */
	public function getVueFlatPickrPath(): string
	{
		// Vue-flatpickrファイル読み込み
		$vueFlatPickrPath = "assets/vendor/index.umd.min.js";

		return site_url($vueFlatPickrPath);
	}

	/**
	 * axiosパスを取得する
	 *
	 * @return string
	 */
	public function getAxiosPath(): string
	{
		// axiosファイル読み込み
		$axiosPath = "assets/vendor/axios.min.js";

		return site_url($axiosPath);
	}

	/**
	 * BODYタグのIDを取得する
	 *
	 * @return string
	 */
	public function getBodyId(): string
	{
		return $this->bodyId;
	}

	/**
	 * BODYタグのIDをセットする
	 *
	 * @param string $className
	 * @return void
	 */
	public function setBodyId(string $className): void
	{
		$arr = explode('\\', $className);
		if (is_array($arr) && end($arr)) {
			$this->bodyId = mb_strtolower(end($arr));
		}
	}

	/**
	 * ページタイトルを取得する
	 *
	 * @return string
	 */
	public function getPageTitle(): string
	{
		return $this->pageTitle;
	}

	/**
	 * サブタイトルを取得する
	 *
	 * @return string
	 */
	public function getPageTitleSub(): string
	{
		return $this->pageTitleSub;
	}

	/**
	 * ページタイトルをセットする
	 *
	 * @param string $title
	 * @return void
	 */
	public function setPageTitle(string $title, string $subtitle = ""): void
	{
		$this->pageTitle = $title;
		$this->pageTitleSub = $subtitle;
	}

	/**
	 * 戻りURLを取得する
	 *
	 * @return string
	 */
	public function getBackUrl(): string
	{
		if (!$this->backUrl) {
			return $this->backUrl;
		}
		return site_url($this->backUrl);
	}

	/**
	 * 戻りボタンの名称を取得する
	 *
	 * @return string
	 */
	public function getBackButtonName(): string
	{
		return $this->backButtonName;
	}

	/**
	 * 戻りURLをセットする
	 *
	 * @param string $backUrl 戻りURL
	 * @param string $backButtonName ボタン名
	 * @return void
	 */
	public function setBackUrl(string $backUrl, string $backButtonName = ""): void
	{
		$this->backUrl = $backUrl;
		if ($backButtonName) {
			$this->backButtonName = $backButtonName;
		}
	}

	/**
	 * メッセージがあるかを判定する
	 *
	 * @return boolean
	 */
	public function isMessage(): bool
	{
		return ($this->message && $this->messsageLevel);
	}

	/**
	 * メッセージがあるかを判定する
	 *
	 * @return boolean
	 */
	public function getMessage(): string
	{
		return $this->message;
	}

	public function getMessageLevel(): string
	{
		return $this->messsageLevel;
	}

	public function setMessage(mixed $text, mixed $level): void
	{
		if (is_string($text)) {
			$this->message = $text;
		}

		if (is_string($level)) {
			$this->messsageLevel = $level;
		}
	}

	/**
	 * ローディングのテキストを取得する
	 *
	 * @return string
	 */
	public function getLoaderText(): string
	{
		return $this->loaderText;
	}

	/**
	 * ローディングのテキストを変更する
	 *
	 * @param string|null $text ローディングテキスト
	 * @return void
	 */
	public function setLoaderText(?string $text = null): void
	{
		if ($text) {
			$this->loaderText = $text;
		}
	}

	/**
	 * ページ固有
	 *
	 * @return array
	 */
	public function getPage(): array
	{
		return $this->page;
	}

	public function setPage(array $page): void
	{
		foreach ($page as $k => $v) {
			$this->page[$k] = $v;
		}
	}

	/**
	 * 希望休を申請可能な日付の初日を返却する
	 *
	 * @return DateTime
	 */
	public function getLimitFromDate(): DateTime
	{
		return $this->siteSettings->getLimitFromDate();
	}

	/**
	 * 希望休を申請可能な日付を過ぎた初日を返却する
	 *
	 * @return DateTime
	 */
	public function getLimitOverDate(): DateTime
	{
		return $this->siteSettings->getLimitOverDate();
	}

	/**
	 * 希望休を確認可能な日付の初日を返却する
	 *
	 * @return DateTime
	 */
	public function getCheckLimitFromDate(): DateTime
	{
		return $this->siteSettings->getCheckLimitFromDate();
	}

	/**
	 * シフト確認可能な期間の最終日を取得する
	 *
	 * @return DateTime
	 */
	public function getShiftLimitToDate(): DateTime
	{
		return $this->siteSettings->getShiftLimitToDate();
	}
}
