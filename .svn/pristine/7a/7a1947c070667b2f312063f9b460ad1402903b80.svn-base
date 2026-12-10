<?php

namespace App\Controllers;

use App\Models\LoginModel;
use App\Models\HolidayModel;
use App\Entities\MonthLinks;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use DateTime;
use Exception;

class Holiday extends BaseLoggedin
{
   private $monthLinks;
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
            return redirect()->to('holiday');
         }
         if (strlen($month) != 2) {
            return redirect()->to('holiday');
         }

         if ((int)$month < 1  || (int)$month > 12) {
            return redirect()->to('holiday');
         }

         $targetDate = new DateTime('last day of ' . $year . '-' . $month);

         //希望休を確認可能な期間を超えている or 今月より前の希望休を確認しようとした
         if ($targetDate >= $this->siteSettings->getLimitOverDate() || $targetDate < $this->siteSettings->getCheckLimitFromDate()) {
            return redirect()->to('holiday');
         }

         $this->year = $year;
         $this->month = $month;
      } else {
         if ($this->siteSettings->isTodayPastLimitDay()) {
            //今月の申請期限日を過ぎている場合は翌月の申請状況を表示
            $defaultDate = new DateTime('first day of this month');
            $defaultDate->modify('+1 month');

            $this->year = $defaultDate->format('Y');
            $this->month = $defaultDate->format('m');
         } else {
            $this->year = date('Y');
            $this->month = date('m');
         }
      }



      //ログインスタッフを取得
      $staff = $this->viewModel->getLoginStaff();

      //タイトル
      $this->viewModel->setPageTitle('希望休一覧');

      //対象範囲を決める
      $this->monthLinks = new MonthLinks($this->year, $this->month);

      //希望休モデル
      $holidayModel = new HolidayModel($staff, $this->monthLinks);

      $page = [
         'monthLinks' => $this->monthLinks,
         'calendar' => $holidayModel->getCalender(),
         'requestList' => $holidayModel->getRequestList($this->year, $this->month),
      ];
      $this->viewModel->setPage($page);
      $this->viewModel->setBackUrl('/');
      return view('holiday/index', ['view' => $this->viewModel]);
   }


   /**
    * 希望休登録
    *
    * @return void
    */
   public function add($year = null, $month = null)
   {
      if ($year != null || $month != null) {
         //期間指定が不適切ならリダイレクト
         if (strlen($year) != 4) {
            return redirect()->to('holiday');
         }
         if (strlen($month) != 2) {
            return redirect()->to('holiday');
         }

         if ((int)$month < 1  || (int)$month > 12) {
            return redirect()->to('holiday');
         }

         $targetDate = new DateTime('last day of ' . $year . '-' . $month);

         if ($this->siteSettings->getLimitFromDate() > $targetDate || $targetDate >= $this->siteSettings->getLimitOverDate()) {
            return redirect()->to('holiday/add');
         }

         $this->year = $year;
         $this->month = $month;
      } else {
         $defaultDate = $this->siteSettings->getLimitFromDate();

         $this->year = $defaultDate->format('Y');
         $this->month = $defaultDate->format('m');
      }

      //ログインスタッフを取得
      $staff = $this->viewModel->getLoginStaff();

      //タイトル
      $this->viewModel->setPageTitle('希望休申請');

      //対象範囲を決める
      $this->monthLinks = new MonthLinks($this->year, $this->month);

      //希望休モデル
      $holidayModel = new HolidayModel($staff, $this->monthLinks);

      //各種URLをセット
      $this->viewModel->setBackUrl('/holiday' . '/' . $this->year . '/' . $this->month);

      $page = [
         'monthLinks' => $this->monthLinks,
         'calendar' => $holidayModel->getCalender(),
      ];
      $this->viewModel->setPage($page);
      return view('holiday/add', ['view' => $this->viewModel]);
   }

   public function doAdd($year = null, $month = null): RedirectResponse
   {
      return redirect()->to('holiday/add');
      /*
      //旧処理
      $redirectAddress = "";
      if ($year != null || $month != null) {
         //期間指定が不適切ならリダイレクト
         if (strlen($year) != 4) {
            return redirect()->to('holiday');
         }
         if (strlen($month) != 2) {
            return redirect()->to('holiday');
         }

         if ((int)$month < 1  || (int)$month > 12) {
            return redirect()->to('holiday');
         }

         $this->year = $year;
         $this->month = $month;
         $redirectAddress = "holiday/add/" . $this->year . "/" . $this->month;
      } else {
         $defaultDate = $this->siteSettings->getLimitFromDate();

         $this->year = $defaultDate->format('Y');
         $this->month = $defaultDate->format('m');
         $redirectAddress = "holiday/add/" . $this->year . "/" . $this->month;
      }

      $post = $this->request->getPost();
      $postedDate = $post['add'];
      //バリデーションルール
      $rule = [
         'add' => 'required',
      ];
      $correct = $this->validateData($post, $rule);

      //ログインスタッフを取得
      $staff = $this->viewModel->getLoginStaff();

      //対象範囲を決める
      $this->monthLinks = new MonthLinks($this->year, $this->month);

      //希望休モデル
      $holidayModel = new HolidayModel($staff, $this->monthLinks);

      //不正な申請なら強制ログアウト
      if (!$correct || !$holidayModel->validateAdd($postedDate)) {
         //モデル読込
         $loginModel = new LoginModel();

         //認証テーブルから削除
         if (session()->has('authKey')) {
            $loginModel->doLogout(session('authKey'));
         }

         //セッションを削除
         session()->remove('authKey');

         //メッセージ
         //session()->setFlashdata('message', '');
         //session()->setFlashdata('messageLevel', 'alert-danger');

         return redirect()->to('login');
      }

      $addDate = new DateTime($postedDate);
      if ($holidayModel->addHoliday($addDate)) {
         session()->setFlashdata('message', '希望休の申請に成功しました。');
         session()->setFlashdata('messageLevel', 'alert-success');
      } else {
         session()->setFlashdata('message', '希望休の申請に失敗しました。');
         session()->setFlashdata('messageLevel', 'alert-danger');
      }
      */

      return redirect()->to($redirectAddress);
   }


   /**
    * 希望休削除
    *
    * @return void
    */
   public function doDelete($year = null, $month = null): RedirectResponse
   {
      return redirect()->to('holiday/add');
      /*
      //旧処理
      $redirectAddress = "";
      if ($year != null || $month != null) {
         //期間指定が不適切ならリダイレクト
         if (strlen($year) != 4) {
            return redirect()->to('holiday');
         }
         if (strlen($month) != 2) {
            return redirect()->to('holiday');
         }

         if ((int)$month < 1  || (int)$month > 12) {
            return redirect()->to('holiday');
         }

         $this->year = $year;
         $this->month = $month;
         $redirectAddress = "holiday/add/" . $this->year . "/" . $this->month;
      } else {
         $defaultDate = $this->siteSettings->getLimitFromDate();

         $this->year = $defaultDate->format('Y');
         $this->month = $defaultDate->format('m');
         $redirectAddress = "holiday/add/" . $this->year . "/" . $this->month;
      }

      $post = $this->request->getPost();
      $postedDate = $post['delete'];
      //バリデーションルール
      $rule = [
         'delete' => 'required',
      ];
      $correct = $this->validateData($post, $rule);

      //ログインスタッフを取得
      $staff = $this->viewModel->getLoginStaff();

      //対象範囲を決める
      $this->monthLinks = new MonthLinks($this->year, $this->month);

      //希望休モデル
      $holidayModel = new HolidayModel($staff, $this->monthLinks);

      //不正な申請なら強制ログアウト
      if (!$correct || !$holidayModel->validateDelete($postedDate)) {
         //モデル読込
         $loginModel = new LoginModel();

         //認証テーブルから削除
         if (session()->has('authKey')) {
            $loginModel->doLogout(session('authKey'));
         }

         //セッションを削除
         session()->remove('authKey');

         //メッセージ
         //session()->setFlashdata('message', '');
         //session()->setFlashdata('messageLevel', 'alert-danger');

         return redirect()->to('login');
      }

      $deleteDate = new DateTime($postedDate);
      if ($holidayModel->deleteHoliday($deleteDate)) {
         session()->setFlashdata('message', '希望休申請を取り下げました。');
         session()->setFlashdata('messageLevel', 'alert-success');
      } else {
         session()->setFlashdata('message', '希望休申請を取り下げに失敗しました。');
         session()->setFlashdata('messageLevel', 'alert-danger');
      }
      */

      return redirect()->to($redirectAddress);
   }
}
