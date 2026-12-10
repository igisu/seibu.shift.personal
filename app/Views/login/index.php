<?php
$page = $view->getPage();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
   <meta charset="UTF-8">
   <title><?= $view->getSiteName(); ?></title>
   <meta name="description" content="The small framework with powerful features">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="shortcut icon" type="image/png" href="/favicon.ico">

   <!-- style -->
   <link rel="stylesheet" href="<?= site_url('assets/vendor/bs5.3/css/bootstrap.css'); ?>">
   <link rel="stylesheet" href="<?= $view->getCssPath(); ?>">

</head>

<body id="<?= $view->getBodyId(); ?>">


   <div class="login-wrap">
      <div class="login-container">

         <header class="login-header">
            <h1 class="login-title"><?= $view->getSiteName(); ?></h1>
            <h2 class="login-subtitle">パーソナル</h2>
         </header>

         <div class="login-block">

            <?php if ($view->isMessage()) : ?>

               <div class="alert <?= $view->getMessageLevel(); ?>"><?= $view->getMessage(); ?></div>

            <?php endif; ?>

            <form method="post">

               <div class="mb-3">
                  <label for="login-id" class="form-label">ログインID</label>
                  <input type="text" name="login_id" class="form-control" id="login-id">
               </div>

               <div class="mb-4">
                  <label for="login-pw" class="form-label">パスワード</label>
                  <input type="password" name="login_pw" class="form-control" id="login-pw">
               </div>

               <div class="d-grid">
                  <button type="submit" class="btn btn-dark">ログイン</button>
               </div>

               <?= csrf_field() ?>

            </form>
         </div>

         <footer class="login-footer">

            <div class="cr">
               &copy; <?= $view->getToday()->format('Y'); ?>. EMU. All rights reserved.
            </div>

            <?php if (!uIsRelease()) : ?>

               <div class="env-info"><?= ENVIRONMENT; ?> mode</div>

            <?php endif; ?>

         </footer>

      </div>
   </div>

</body>

</html>
