-- Fresh, disposable MariaDB database only. Personal has no production DDL.
CREATE TABLE m_staff (staff_no INT PRIMARY KEY, staff_name VARCHAR(50), login_id VARCHAR(50), login_pw VARCHAR(50), disabled_flg INT);
CREATE TABLE t_auth_my (auth_key VARCHAR(100) PRIMARY KEY, staff_no INT, ip_address VARCHAR(100), ua TEXT, auth_date DATETIME, reauth_date DATETIME);
CREATE TABLE t_history_my (history_id VARCHAR(100) PRIMARY KEY, history_time DATETIME, history_type INT, staff_no INT, staff_name VARCHAR(50), operation TEXT);
CREATE TABLE t_shift (shift_ym CHAR(6), shift_type_cd INT, rev INT, open_flg INT);
CREATE TABLE t_shift_resource (shift_ym CHAR(6), shift_type_cd INT, rev INT, staff_no INT, target_date DATE, ability_cd INT);
CREATE TABLE m_staff_ability (staff_no INT, shift_type_cd INT, ability_cd INT);
CREATE TABLE m_shift_type (shift_type_cd INT PRIMARY KEY, shift_type_name VARCHAR(50));
CREATE TABLE m_shift_ability (shift_type_cd INT, ability_cd INT, ability_name VARCHAR(50));
CREATE TABLE m_staff_request_provisional (
    staff_no INT, request_date DATE, request_ym CHAR(6), request_status_cd INT, request_proc_date DATE,
    create_date DATETIME, create_user VARCHAR(50), last_modify DATETIME, last_modify_user VARCHAR(50)
);
CREATE TABLE t_staff_notifications (
    notification_id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    staff_no INT NOT NULL,
    notification_type INT NOT NULL,
    message VARCHAR(500) NOT NULL,
    read_at DATETIME NULL,
    create_date DATETIME NOT NULL,
    create_user VARCHAR(50) NOT NULL,
    last_modify DATETIME NOT NULL,
    last_modify_user VARCHAR(50) NOT NULL,
    INDEX (staff_no, read_at, create_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO m_staff VALUES (101,'架空スタッフA','fake-a','fake-pw',0),(102,'架空スタッフB','fake-b','fake-pw',0);
INSERT INTO m_shift_type VALUES (1,'架空シフト');
INSERT INTO m_shift_ability VALUES (1,1,'架空担当');
INSERT INTO m_staff_ability VALUES (101,1,1),(102,1,1);
INSERT INTO t_shift VALUES (DATE_FORMAT(UTC_TIMESTAMP() + INTERVAL 9 HOUR,'%Y%m'),1,1,1);
INSERT INTO t_shift_resource VALUES (DATE_FORMAT(UTC_TIMESTAMP() + INTERVAL 9 HOUR,'%Y%m'),1,1,101,DATE_FORMAT(UTC_TIMESTAMP() + INTERVAL 9 HOUR,'%Y-%m-05'),1);
INSERT INTO t_staff_notifications VALUES
    (9007199254740992,101,1,'2027年01月 シフトタイプ「<img src=x>」のシフトが新規公開されました',NULL,'2026-12-11 09:00:00','公開者','2026-12-11 09:00:00','公開者'),
    (9007199254740993,101,1,'2027年02月 シフトタイプ「架空シフト」のシフトが新規公開されました',NULL,'2026-12-11 09:00:00','公開者','2026-12-11 09:00:00','公開者'),
    (9007199254740994,102,1,'別スタッフ用',NULL,'2026-12-11 10:00:00','公開者','2026-12-11 10:00:00','公開者'),
    (9007199254740995,101,1,'確認済み','2026-12-12 08:00:00','2026-12-11 11:00:00','公開者','2026-12-12 08:00:00','架空スタッフA');
