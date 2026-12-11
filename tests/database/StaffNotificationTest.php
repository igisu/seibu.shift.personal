<?php

use App\Models\Data\StaffNotificationModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Test\CIUnitTestCase;

final class StaffNotificationTest extends CIUnitTestCase
{
    private BaseConnection $fixtureDb;
    private StaffNotificationModel $notifications;

    protected function setUp(): void
    {
        parent::setUp();
        helper('enum');

        // CI4's testing group is a prefixed, in-memory SQLite database.
        $this->fixtureDb = db_connect('tests');
        self::assertSame('SQLite3', $this->fixtureDb->DBDriver);
        self::assertSame(':memory:', $this->fixtureDb->getDatabase());
        $this->fixtureDb->query('CREATE TEMP TABLE db_t_staff_notifications (
            notification_id INTEGER PRIMARY KEY AUTOINCREMENT,
            staff_no INTEGER NOT NULL,
            notification_type INTEGER NOT NULL,
            message VARCHAR(500) NOT NULL,
            read_at DATETIME NULL,
            create_date DATETIME NOT NULL,
            create_user VARCHAR(50) NOT NULL,
            last_modify DATETIME NOT NULL,
            last_modify_user VARCHAR(50) NOT NULL
        )');
        $this->fixtureDb->query("INSERT INTO db_t_staff_notifications VALUES
            (9007199254740992, 101, 1, 'A', NULL, '2026-12-10 08:00:00', '管理者', '2026-12-10 08:00:00', '管理者'),
            (9007199254740993, 101, 1, 'B', NULL, '2026-12-10 08:00:00', '管理者', '2026-12-10 08:00:00', '管理者'),
            (9007199254740994, 102, 1, 'C', NULL, '2026-12-11 08:00:00', '管理者', '2026-12-11 08:00:00', '管理者'),
            (9007199254740995, 101, 1, 'D', '2026-12-12 08:00:00', '2026-12-11 08:00:00', '管理者', '2026-12-12 08:00:00', '本人')");
        $this->notifications = new StaffNotificationModel();
    }

    protected function tearDown(): void
    {
        $this->fixtureDb->query('DROP TABLE IF EXISTS temp.db_t_staff_notifications');
        parent::tearDown();
    }

    public function testUnreadOnlyForOwnerAndTieBreaksByExactId(): void
    {
        $before = $this->snapshot();
        self::assertSame(['B', 'A'], array_column($this->notifications->unreadFor(101), 'message'));
        self::assertSame(['C'], array_column($this->notifications->unreadFor(102), 'message'));
        self::assertSame([], $this->notifications->unreadFor(103));
        self::assertSame($before, $this->snapshot());
    }

    public function testConfirmationUpdatesOnlyExactIdAndRetryPreservesAudit(): void
    {
        $before = $this->snapshot();
        self::assertTrue($this->notifications->markRead('9007199254740993', 101, '本人'));
        $after = $this->snapshot();

        self::assertCount(4, $after);
        self::assertNotNull($after[1]['read_at']);
        self::assertSame($after[1]['read_at'], $after[1]['last_modify']);
        self::assertSame('本人', $after[1]['last_modify_user']);
        $before[1]['read_at'] = $after[1]['read_at'];
        $before[1]['last_modify'] = $after[1]['last_modify'];
        $before[1]['last_modify_user'] = '本人';
        self::assertSame($before, $after);
        self::assertTrue($this->notifications->markRead('9007199254740993', 101, '別の表示名'));
        self::assertSame($after, $this->snapshot());
        self::assertSame(['A'], array_column($this->notifications->unreadFor(101), 'message'));
    }

    public function testOtherOwnerAndMissingIdLeaveEverythingUnchanged(): void
    {
        $before = $this->snapshot();
        self::assertFalse($this->notifications->markRead('9007199254740994', 101, '本人'));
        self::assertFalse($this->notifications->markRead('1', 101, '本人'));
        self::assertSame($before, $this->snapshot());
    }

    public function testDatabaseFailureDoesNotConfirmNotification(): void
    {
        $before = $this->snapshot();
        $this->fixtureDb->query("CREATE TEMP TRIGGER fail_confirmation BEFORE UPDATE ON db_t_staff_notifications
            BEGIN SELECT RAISE(ABORT, 'test update failure'); END");
        try {
            $this->notifications->markRead('9007199254740993', 101, '本人');
            self::fail('Expected an update failure');
        } catch (DatabaseException) {
            self::assertSame($before, $this->snapshot());
        } finally {
            $this->fixtureDb->query('DROP TRIGGER fail_confirmation');
        }
        self::assertTrue($this->notifications->markRead('9007199254740993', 101, '本人'));
    }

    private function snapshot(): array
    {
        return $this->fixtureDb->table('t_staff_notifications')->orderBy('notification_id')->get()->getResultArray();
    }
}
