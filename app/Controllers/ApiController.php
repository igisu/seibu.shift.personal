<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\HolidayModel;
use App\Models\LoginModel;
use App\Entities\MonthLinks;
use Psr\Log\LoggerInterface;
use DateTime;

class ApiController extends BaseLoggedin
{
   use ResponseTrait;

   public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
   {
      // Do Not Edit This Line
      parent::initController($request, $response, $logger);
   }

   public function doRequestHoliday($year, $month)
   {
      //API通信時の期間指定が不適切なら403エラー
      if (strlen($year) != 4) {
         return $this->setResponseFormat('json')->respond("", 403);
      }
      if (strlen($month) != 2) {
         return $this->setResponseFormat('json')->respond("", 403);
      }

      if ((int)$month < 1  || (int)$month > 12) {
         return $this->setResponseFormat('json')->respond("", 403);
      }

      $targetDate = new DateTime('last day of ' . $year . '-' . $month);

      if ($this->siteSettings->getLimitFromDate() > $targetDate || $targetDate >= $this->siteSettings->getLimitOverDate()) {
         return $this->setResponseFormat('json')->respond("", 403);
      }

      // POSTされたJSON文字列を取り出し
      $json =  $this->request->getJson(true);

      //何かを処理する
      $mode = $json['mode'];
      $date = $json['date'];

      //ログインスタッフを取得
      $staff = $this->viewModel->getLoginStaff();

      //タイトル
      $this->viewModel->setPageTitle('希望休申請');

      //対象範囲を決める
      $monthLinks = new MonthLinks($year, $month);

      //希望休モデル
      $holidayModel = new HolidayModel($staff, $monthLinks);

      $response = [
         'header' => [
            'result' => false,
            'message' => '',
         ]
      ];

      //1秒待機
      sleep(1);

      if ($mode == "0") {
         //追加
         if (!$holidayModel->validateAdd($date)) {
            return $this->setResponseFormat('json')->respond($response, 403);
         }

         $addDate = new DateTime($date);
         $result = $holidayModel->addHoliday($addDate);
         if ($result) {
            $response = [
               'header' => [
                  'result' => $result,
                  'message' => '希望休の申請に成功しました。',
               ]
            ];
         } else {
            $response = [
               'header' => [
                  'result' => $result,
                  'message' => '希望休の申請に失敗しました。',
               ]
            ];
         }
      } else {
         //削除
         if (!$holidayModel->validateDelete($date)) {
            return $this->setResponseFormat('json')->respond($response, 403);
         }

         $deleteDate = new DateTime($date);
         $result = $holidayModel->deleteHoliday($deleteDate);
         if ($result) {
            $response = [
               'header' => [
                  'result' => $result,
                  'message' => '希望休申請を取り下げました。',
               ]
            ];
         } else {
            $response = [
               'header' => [
                  'result' => $result,
                  'message' => '希望休申請を取り下げに失敗しました。',
               ]
            ];
         }
      }

      //JSON返却
      return $this->setResponseFormat('json')->respond($response, 200);
   }
}
