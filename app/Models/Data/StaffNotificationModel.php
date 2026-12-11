<?php

namespace App\Models\Data;

use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\Exceptions\DatabaseException;

class StaffNotificationModel extends BaseModel
{
    public function unreadFor(int $staffNo): array
    {
        $result = $this->db->table('t_staff_notifications')
            ->select('notification_id, message, create_date')
            ->where('staff_no', $staffNo)
            ->where('read_at', null)
            ->orderBy('create_date', 'DESC')
            ->orderBy('notification_id', 'DESC')
            ->get();

        if ($result === false) {
            throw new DatabaseException('Unable to retrieve staff notifications.');
        }

        return $result->getResultArray();
    }

    public function markRead(string $id, int $staffNo, string $staffName): bool
    {
        $now = date('Y-m-d H:i:s');
        $updated = $this->ownedNotification($id, $staffNo)
            ->where('read_at', null)
            ->update([
                'read_at' => $now,
                'last_modify' => $now,
                'last_modify_user' => $staffName,
            ]);

        if (!$updated) {
            throw new DatabaseException('Unable to update staff notification.');
        }

        if ($this->db->affectedRows() === 1) {
            return true;
        }

        // A retry after a successful write must preserve the original audit fields.
        $result = $this->ownedNotification($id, $staffNo)
            ->select('notification_id')
            ->where('read_at IS NOT NULL', null, false)
            ->get();
        if ($result === false) {
            throw new DatabaseException('Unable to verify staff notification.');
        }

        return $result->getNumRows() === 1;
    }

    private function ownedNotification(string $id, int $staffNo): BaseBuilder
    {
        // MySQL can compare an integer and a string as floating point.
        return $this->db->table('t_staff_notifications')
            ->where('staff_no', $staffNo)
            ->where('notification_id = CAST(' . $this->db->escape($id) . ' AS SIGNED)', null, false);
    }
}
