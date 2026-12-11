<?php if ($unavailable) : ?>
    <p class="alert alert-warning">お知らせを取得できませんでした。</p>
<?php elseif ($notifications) : ?>
    <section id="staff-notifications" class="pb-3" aria-labelledby="staff-notifications-title">
        <h2 id="staff-notifications-title" class="block-title">お知らせ</h2>
        <div role="group" aria-label="未確認のお知らせ">
            <?php foreach ($notifications as $notification) : ?>
                <div class="overflow-hidden" data-notification>
                    <div class="notification-card mb-2">
                        <span class="notification-icon" aria-hidden="true">i</span>
                        <p class="notification-message"><?= esc($notification['message']) ?></p>
                        <time class="notification-time"><?= esc($notification['create_date']) ?></time>
                        <button type="button" class="btn btn-sm notification-confirm"
                            data-read-url="<?= esc(site_url('notifications/' . $notification['notification_id'] . '/read'), 'attr') ?>">
                            確認
                        </button>
                        <div role="status" class="notification-status text-danger">
                            <span data-notification-error></span>
                            <a data-notification-login hidden href="<?= esc(site_url('login'), 'attr') ?>">ログイン画面へ</a>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </section>
    <script defer src="<?= esc(site_url('assets/js/staff-notifications.js'), 'attr') ?>"></script>
<?php endif ?>
