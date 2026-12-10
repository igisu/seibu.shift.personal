<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$staff = $page['staff'];

$shiftList = $page['shift'];


$csrf = [
	'token' => csrf_token(),
	'hash' => csrf_hash()
];

?>

<article id="mysetting-index">

	<h2 class="block-title">個人設定</h2>
	<p>設定が間違っている場合は、管理者へお問い合わせください。</p>

	<div class="personal-info">
		<table class="table-personal">
			<tbody>
				<tr>
					<th>お名前</th>
					<td><?= $staff->staff_name ?></td>
				</tr>
				<tr>
					<th>週勤務日数</th>
					<td><?= $staff->getWeekWorkday() ?> 日</td>
				</tr>
				<tr>
					<th>固定休曜日</th>
					<td>
						<div class="dayoff-list">

							<?php foreach ($view->getEnumWeek() as $index => $v) : ?>

								<span class="week <?php if (in_array($index, $staff->getWeekHolidayArray())) echo 'dayoff'; ?>"><?= $v; ?></span>

							<?php endforeach; ?>

						</div>
					</td>
				</tr>
				<?php /*
				<tr>
					<th>飛び石休み</th>
					<td><?= ($staff->isAvoidStepstone()) ? '回避する' : '回避しない'; ?></td>
				</tr>
				*/ ?>
				<tr>
					<th>1日勤務数</th>
					<td><?= ($staff->isTwiceWork()) ? '2回' : '1回'; ?></td>
				</tr>
			</tbody>
		</table>
	</div>

	<?php if ($shiftList): ?>
		<h2 class="block-title">担当シフト</h2>

		<div class="assigned-shift">
			<dl class="table-assigned-shift">
				<dt class="shift-type-name">シフト</dt>
				<dd class="ability">
					<div class="ability name">役割</div>
				</dd>
			</dl>
			<?php foreach ($shiftList as  $shift): ?>
				<dl class="table-assigned-shift">
					<dt class="shift-type-name"><?= $shift->shift_type_name ?></dt>
					<dd class="ability">
						<?php foreach ($shift->getAbilityList() as $index => $ability) : ?>
							<div class="ability name"><?= $ability->ability_name ?></div>
						<?php endforeach ?>
					</dd>
				</dl>
			<?php endforeach ?>
		</div>
	<?php else: ?>
		<div class="alert alert-warning">担当のシフトはありません。</div>
	<?php endif ?>
</article>

<?php
$this->endSection();
