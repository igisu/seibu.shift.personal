<?php

namespace App\Controllers;

use App\Models\Data\StaffNotificationModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\ResponseInterface;

class Notifications extends BaseLoggedin
{
    public function markRead(string $id): ResponseInterface
    {
        if (!preg_match('/\A[1-9][0-9]{0,18}\z/', $id)
            || (strlen($id) === 19 && strcmp($id, '9223372036854775807') > 0)) {
            return $this->result(false, 400);
        }

        $staff = $this->viewModel->getLoginStaff();

        try {
            $confirmed = (new StaffNotificationModel())->markRead($id, $staff->staff_no, $staff->staff_name);
        } catch (DatabaseException $exception) {
            log_message('error', 'Unable to confirm staff notification: {message}', ['message' => $exception->getMessage()]);
            return $this->result(false, 503);
        }

        return $this->result($confirmed, $confirmed ? 200 : 404);
    }

    private function result(bool $confirmed, int $status): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON([
            'header' => ['result' => $confirmed],
        ]);
    }
}
