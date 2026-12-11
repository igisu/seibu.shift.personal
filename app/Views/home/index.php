<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$monthLinks = $page['monthLinks'];
$calendar = $page['calender'];
$shiftList = $page['shiftList'];

$canPrev = true;

$canNext = true;
?>

<article id="home-index">

	<div class="main-menu pb-3">
		<a
			href="<?= site_url('holiday'); ?>"
			class="btn-menu-link btn-holiday">希望休申請</a>
		<a
			href="<?= site_url('mysetting'); ?>"
			class="btn-menu-link btn-mysetting">あなたの設定</a>
	</div>

	<?= view('home/notifications', ['notifications' => $page['notifications'], 'unavailable' => $page['notificationsUnavailable']]) ?>

	<div class="month-links pb-3">
		<a class="btn-move-link prev
			<?php if (new DateTime('first day of this month') > new DateTime($monthLinks->getPrevLink('Y-m-d'))) :
				echo ' disabled';
				$canPrev = false;
			endif ?>"
			<?php if ($canPrev) :
				echo 'href="' . site_url('/' . $monthLinks->getPrevLink()) . '"';
			endif ?>><i class="bi bi-arrow-left-short"></i></a>

		<div class="target-month">
			<?= $monthLinks->getCurrentName(); ?>
		</div>

		<a class="btn-move-link next
			<?php if (new DateTime($view->getShiftLimitToDate()->format('Y-m-d')) <= new DateTime($monthLinks->getNextLink('Y-m-d'))) :
				echo ' disabled';
				$canNext = false;
			endif ?>"
			<?php if ($canNext) :
				echo 'href="' . site_url('/' . $monthLinks->getNextLink()) . '"';
			endif ?>><i class="bi bi-arrow-right-short"></i></a>
	</div>

	<h2 class="block-title">シフトカレンダー</h2>

	<div class="shift-calendar">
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
									<span class="day "><?= $date->getDateString(); ?></span>
								</div>
								<div class="shift-status "><?= $date->getShiftStatusSymbol(); ?></div>
							</td>

						<?php endforeach; ?>

					</tr>

				<?php endforeach; ?>

			</tbody>
		</table>
	</div>

	<h2 class="block-title shift-detail-title">
		<span>シフト詳細</span>
		<span class="shift-count"><?= count($shiftList) ?>日</span>
	</h2>

	<?php if ($shiftList) : ?>

		<div class="shift-detail">

			<?php foreach ($shiftList as $shift) : ?>

				<dl class="shift-detail-item <?= $shift['class']; ?>">
					<dt class="shift-date"><?= $shift['date']; ?></dt>
					<dd class="shift-description">
						<?php foreach ($shift['rows'] as $row) : ?>
							<div><?= $row->getShiftDescription(); ?></div>
						<?php endforeach; ?>
					</dd>

				</dl>

			<?php endforeach; ?>
		</div>

	<?php else: ?>

		<div class="alert alert-warning">シフトは決まっていません。</div>

	<?php endif; ?>


</article>

<?php
$this->endSection();
