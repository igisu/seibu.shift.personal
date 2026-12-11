<?php

namespace App\Controllers;

use App\Entities\MonthLinks;
use App\Models\Data\StaffNotificationModel;
use App\Models\HomeModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use DateTime;
use Psr\Log\LoggerInterface;
use Exception;

class Home extends BaseLoggedin
{
    private $year = null;
    private $month = null;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        //bodyIDを付与
        $this->viewModel->setBodyId(__CLASS__);
    }

    public function index($year = null, $month = null)
    {
        if ($year != null || $month != null) {
            //期間指定が不適切ならリダイレクト
            if (strlen($year) != 4) {
                return redirect()->to('');
            }
            if (strlen($month) != 2) {
                return redirect()->to('');
            }

            if ((int)$month < 1  || (int)$month > 12) {
                return redirect()->to('');
            }

            $now = new DateTime('first day of this month');
            $targetDate = new DateTime('last day of ' . $year . '-' . $month);

            //シフト確認可能な期間を超えている or 今月より前のシフトを確認しようとした
            if ($this->siteSettings->getShiftLimitToDate() < $targetDate || $now > $targetDate) {
                return redirect()->to('');
            }

            $this->year = $year;
            $this->month = $month;
        } else {
            $this->year = date('Y');
            $this->month = date('m');
        }
        //ログインスタッフを取得
        $staff = $this->viewModel->getLoginStaff();

        //対象範囲を決める
        $monthLinks = new MonthLinks($this->year, $this->month);

        //モデル読込
        $homeModel = new HomeModel($staff, $monthLinks);

        try {
            $notifications = (new StaffNotificationModel())->unreadFor($staff->staff_no);
            $notificationsUnavailable = false;
        } catch (DatabaseException $exception) {
            log_message('error', 'Unable to load staff notifications: {message}', ['message' => $exception->getMessage()]);
            $notifications = [];
            $notificationsUnavailable = true;
        }

        $page = [
            'notifications' => $notifications,
            'notificationsUnavailable' => $notificationsUnavailable,
            'monthLinks' => $monthLinks,
            'calender' => $homeModel->getShiftCalender(),
            'shiftList' => $homeModel->getShiftList(),
        ];
        $this->viewModel->setPage($page);

        //タイトル
        $this->viewModel->setPageTitle('HOME', 'こんにちは、' . $staff->staff_name . 'さん');

        return view('home/index', ['view' => $this->viewModel]);
    }
}
