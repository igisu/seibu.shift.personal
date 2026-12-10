<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use DateTime;
use Exception;

class SiteSettings extends BaseConfig
{
    // サイト名
    private string $siteName = "FIXIE";

    // 認証時間の更新を行う間隔（分）
    private int $reauthInterval = 30;

    // ログイン認証情報の保存日数
    private int $deleteAuthRange = 30;

    // 1ページあたりのリスト表示件数
    private int $perPage = 50;

    // 曜日
    private array $week = [];

    // 曜日タイプ
    private array $weekType = [];

    // 申請期限日
    private int $limitDay = 15;

    // シフトを確認可能な期間の上限 (月)
    private int $shiftCheckableTerm = 6;

    // 希望休を申請可能な期間の上限 (月)
    private int $requestableTerm = 6;

    public function __construct()
    {
        //列挙値をセット
        $this->week = eWeek();
        $this->weekType = eWeekType();
    }

    /**
     * サイト名を返却する
     *
     * @return string
     */
    public function getSiteName(): string
    {
        return $this->siteName;
    }

    /**
     * 認証情報の保存期間(日)を返却する
     *
     * @return int
     */
    public function getDeleteAuthRange(): int
    {
        return $this->deleteAuthRange;
    }

    /**
     * 認証キーの再認証時間を更新する間隔（分）を返却する
     *
     * @return integer
     */
    public function getReauthInterval(): int
    {
        return $this->reauthInterval;
    }

    /**
     * 1ページあたりのリスト表示件数を返却する
     *
     * @return integer
     */
    public function getPerPage(): int
    {
        return $this->perPage;
    }

    /**
     * 曜日列挙値を返却する
     *
     * @return array
     */
    public function getEnumWeek(): array
    {
        return $this->week;
    }

    /**
     * 曜日タイプを返却する
     *
     * @return array
     */
    public function getWeekType(): array
    {
        return $this->weekType;
    }

    /**
     * 希望休を申請可能な日付の初日を返却する
     * 
     * @return DateTime
     */
    public function getLimitFromDate(): DateTime
    {
        $today = new DateTime();
        $limitFromDate = new DateTime('first day of this month');
        $limitFromDate->setTime(0, 0, 0);

        if ((int)$today->format('d') <= $this->limitDay) {
            //申請期限日以前(翌月の希望休を申請可能)
            $limitFromDate->modify('+1 month');
        } else {
            //翌月申請不可
            $limitFromDate->modify('+2 month');
        }
        return $limitFromDate;
    }

    /**
     * 希望休を申請可能な日付を過ぎた初日を返却する
     *
     * @return DateTime
     */
    public function getLimitOverDate(): DateTime
    {
        $today = new DateTime();
        $limitOverDate = new DateTime('first day of this month');
        $limitOverDate->setTime(0, 0, 0);

        if ((int)$today->format('d') <= $this->limitDay) {
            //申請期限日以前(翌月の希望休を申請可能)
            $limitOverDate->modify('+' . $this->requestableTerm + 1  . ' month');
        } else {
            //翌月申請不可
            $limitOverDate->modify('+' . $this->requestableTerm + 2 . ' month');
        }
        return $limitOverDate;
    }

    /**
     * 希望休を確認可能な日付の初日を返却する
     *
     * @return DateTime
     */
    public function getCheckLimitFromDate(): DateTime
    {
        $today = new DateTime();
        $checkLimitFromDate = new DateTime('first day of this month');
        $checkLimitFromDate->setTime(0, 0, 0);
        if ((int)$today->format('d') > $this->limitDay) {
            $checkLimitFromDate->modify('+1 month');
        }
        return $checkLimitFromDate;
    }


    /**
     * シフト確認可能な期間の最終日を取得する
     *
     * @return integer
     */
    public function getShiftLimitToDate(): DateTime
    {
        $limitToDate = new DateTime('first day of this month');
        $limitToDate->modify('+' . $this->shiftCheckableTerm . ' month');
        $limitToDate->modify('last day of this month');
        return $limitToDate;
    }

    /**
     * 今月の申請期日を過ぎているか
     *
     * @return boolean
     */
    public function isTodayPastLimitDay(): bool
    {
        $today = new DateTime();
        if ((int)$today->format('d') > $this->limitDay) {
            return true;
        } else {
            return false;
        }
    }
}
