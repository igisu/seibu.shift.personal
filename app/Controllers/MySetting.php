<?php

namespace App\Controllers;

use App\Models\MySettingModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class MySetting extends BaseLoggedin
{


    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        //bodyIDを付与
        $this->viewModel->setBodyId(__CLASS__);
    }

    public function index()
    {
        $page = [];
        $this->viewModel->setPage($page);

        $this->viewModel->setPageTitle('あなたの設定');
        $this->viewModel->setBackUrl('/');

        //ログインスタッフを取得
        $staff = $this->viewModel->getLoginStaff();

        //モデル読み込み
        $mySettingModel = new MySettingModel($staff);

        $shift = $mySettingModel->getStaffAbilityList();
        $page = [
            'staff' => $staff,
            'shift' => $shift,
        ];
        $this->viewModel->setPage($page);

        return view('mysetting/index', ['view' => $this->viewModel]);
    }
}
