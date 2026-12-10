<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$monthLinks = $page['monthLinks'];

$calendar = $page['calendar'];

$requestList = $page['requestList'];

$canPrev = true;

$canNext = true;
?>

<article id="holiday-index">

	<div class="month-links pb-3">
		<a class="btn-move-link prev
			<?php if (new DateTime($view->getCheckLimitFromDate()->format('Y-m-d')) > new DateTime($monthLinks->getPrevLink('Y-m-d'))):
				echo ' disabled';
				$canPrev = false;
			endif ?>"
			<?php if ($canPrev) :
				echo 'href="' . site_url('/holiday' . '/' . $monthLinks->getPrevLink()) . '"';
			endif ?>><i class="bi bi-arrow-left-short"></i></a>

		<div class="target-month">
			<?= $monthLinks->getCurrentName(); ?>
		</div>

		<a class="btn-move-link next
			<?php if (new DateTime($view->getLimitOverDate()->format('Y-m-d')) <= new DateTime($monthLinks->getNextLink('Y-m-d'))) :
				echo ' disabled';
				$canNext = false;
			endif ?>"

			<?php if ($canNext) :
				echo 'href="' . site_url('/holiday' . '/' . $monthLinks->getNextLink()) . '"';
			endif ?>><i class="bi bi-arrow-right-short"></i></a>
	</div>

	<?php if (!$requestList) : ?>
		<div class="alert alert-warning">まだ希望休を申請していません。</div>
	<?php endif; ?>
	<h2 class="block-title"><span>申請状況カレンダー</span><span class="holiday-count">
			<?= count($requestList) . '日' ?>
		</span></h2>
	<div class="holiday-calendar">
		<table class="table-calendar">
			<thead>
				<tr>
					<?php foreach ($monthLinks->getWeekList() as $k => $v) : ?>

						<th class="week-<?= $k; ?>"><?= $v; ?></th>

					<?php endforeach; ?>

				</tr>
			</thead>
			<tbody>

				<?php foreach ($calendar as $week) : ?>

					<tr>

						<?php foreach ($week as $date) : ?>

							<td class="<?= $date->getCssClassName(); ?> <?= $date->isToday() ? 'today' : ''; ?>">
								<div class="date">
									<span class="day"><?= $date->getDateString(); ?></span>
								</div>
								<div class="date-cell">
									<?php if ($date->getRequestStatusCd() == 1): ?>
										<div class="<?= $date->getRequestStateCss() ?>"><div class="request-text"><?= $date->getRequestStatusName(); ?></div></div>
									<?php endif ?>
								</div>
							</td>
						<?php endforeach; ?>

					</tr>

				<?php endforeach; ?>

			</tbody>
		</table>
	</div>
	<div class="main-menu pb-3 pt-2">
		<a
			href="/holiday/add/<?= $monthLinks->getCurrentLink() ?>"
			class="btn-menu-link btn-holiday">希望休を申請する</a>
	</div>
</article>

<?php
$this->endSection();
