<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title><?= $view->getSiteName(); ?></title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">

    <?= csrf_meta('loggedin-csrf') ?>

    <!-- style -->
    <link rel="stylesheet" href="<?= site_url('assets/vendor/bs5.3/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= site_url('assets/vendor/bs-icons/bootstrap-icons.min.css'); ?>">
    <link rel="stylesheet" href="<?= site_url('assets/vendor/flatpickr/flatpickr.4.6.13.min.css'); ?>">
    <link rel="stylesheet" href="<?= $view->getCssPath(); ?>">

    <!-- js -->
    <script src="<?= site_url('assets/vendor/bs5.3/js/bootstrap.bundle.min.js'); ?>"></script>
    <script src="<?= site_url('assets/vendor/flatpickr/flatpickr.4.6.13.min.js'); ?>"></script>
    <script src="<?= site_url('assets/vendor/flatpickr/l10n/ja.js'); ?>"></script>
    <script src="<?= site_url('assets/vendor/axios.min.js'); ?>"></script>
    <script src="<?= site_url('assets/js/main.js?ver=1'); ?>"></script>

    <script>
        const ROOT = '<?= site_url(); ?>';
    </script>

</head>

<body id="<?= $view->getBodyId(); ?>">

    <div class="site-wrapper">

        <header id="header">
            <div class="header-side">
                <?php if ($view->getBackUrl()) : ?>

                    <a href="<?= $view->getBackUrl(); ?>" class="btn-back">
                        <i class="bi bi-arrow-left-short"></i>
                    </a>

                <?php endif; ?>
            </div>
            <div class="header-title">
                <a class="site-name" href="<?= site_url(); ?>"><?= $view->getSiteName(); ?></a>
            </div>
            <div class="header-side"></div>
        </header>

        <div class="content-wrapper">

            <?php if ($view->getPageTitle()) : ?>

                <div id="page-title-block">

                    <h1 class="page-title">
                        <span><?= $view->getPageTitle(); ?></span>
                    </h1>

                    <?php if ($view->getPageTitleSub()) : ?>
                        <h2 class="page-sub-title"><?= $view->getPageTitleSub(); ?></h2>
                    <?php endif; ?>

                </div>

            <?php endif; ?>

            <div id="content">

                <?php if ($view->isMessage()) : ?>

                    <div class="alert <?= $view->getMessageLevel(); ?>"><?= $view->getMessage(); ?></div>

                <?php endif; ?>

                <?= $this->renderSection('content') ?>

            </div>

            <footer id="footer">

                <div class="footer-cr">
                    &copy; <?= $view->getToday()->format('Y'); ?>. EMU. All rights reserved.
                </div>

                <?php if (!uIsRelease()) : ?>

                    <div class="env-info"><?= ENVIRONMENT; ?> mode</div>

                <?php endif; ?>

            </footer>

        </div>

        <aside id="site-end-logout">
            <a class="btn-logout" href="<?= site_url('logout'); ?>">
                <i class="bi bi-door-open-fill"></i> ログアウト
            </a>
        </aside>

    </div>

</body>

</html>
