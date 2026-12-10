<?php
$this->extend('layout/loggedin');
$this->section('content');

$page = $view->getPage();

$monthLinks = $page['monthLinks'];

$calendar = $page['calendar'];

$txtSend = "希望休を申請する";

$txtCancel = "取消";

$txtExit = "申請せずに戻る";

$canPrev = true;

$canNext = true;
?>

<article id="holiday-add">

	<div class="alert" id="holiday-result"></div>

	<div class="guide">
		希望休を申請するには、希望する日付のブロック<i class="guide-box"></i>を押してください。<br>
		希望休申請を取り下げるには、対象日の「申請」を押してください。
	</div>

	<div class="month-links pb-3">
		<a class="btn-move-link prev
			<?php if (new DateTime($view->getLimitFromDate()->format('Y-m-d')) > new DateTime($monthLinks->getPrevLink('Y-m-d'))) :
				echo ' disabled';
				$canPrev = false;
			endif ?>"
			<?php if ($canPrev) :
				echo 'href="' . site_url('/holiday/add' . '/' . $monthLinks->getPrevLink()) . '"';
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
				echo 'href="' . site_url('/holiday/add' . '/' . $monthLinks->getNextLink()) . '"';
			endif ?>><i class="bi bi-arrow-right-short"></i></a>
	</div>

	<div class="alert alert-warning" id="holiday-no-exists">まだ希望休がありません。</div>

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
							<td class="<?= $date->getCssClassName(); ?>">
								<div class="date">
									<span class="day <?= $date->isToday() ? 'today' : ''; ?>"><?= $date->getDateString(); ?></span>
								</div>
								<div class="date-cell">
									<?php if ($date->canRequest() || $date->getRequestStatusCd() == 1) : ?>
										<button type="button" class="<?= $date->getRequestStateCSS() ?>" value="<?= $date->getDateString('Y-m-d') ?>" data-mode="<?= $date->getRequestStatusCd() ?>">
											<div class="request-text"><?= $date->getRequestStatusName(); ?></div>
										</button>
										<?= $this->include('btn-loader/chaser'); ?>
									<?php endif ?>
								</div>
							</td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

</article>

<script>
	const buttons = document.querySelectorAll(".request-state.can-request");
	const resultText = document.getElementById("holiday-result");
	const noExistsText = document.getElementById("holiday-no-exists");

	document.addEventListener("DOMContentLoaded", function() {
		resultText.style.display = "none";
		noExistsText.style.display = "none";
		var countAlready = 0;
		var processingCount = 0;

		buttons.forEach(button => {
			const td = button.parentNode.parentNode;
			//初期描画用
			if (td.classList.contains("on-holiday") && !td.classList.contains("non-target")) {
				countAlready++;
			}

			button.addEventListener("click", function() {
				if (processingCount < 3) {
					processingCount++;
					this.disabled = true;
					const innerContent = this.querySelectorAll(".request-text")[0];
					innerContent.innerText = "";

					if (this.dataset.mode == "1") {
						td.classList.remove("on-holiday");
					}

					//ボタンに「pending」クラスを追加(処理中の表示用)
					this.classList.add("pending");
					this.classList.remove("can-request");

					const btnLoader = this.parentNode.querySelectorAll(".btn-loader")[0];
					console.log(btnLoader);
					btnLoader.classList.add("open");

					//ポストデータ
					const data = {
						mode: this.dataset.mode,
						date: this.value,
					};

					//疎通開始
					axios.post(ROOT + 'api/holiday/<?= $monthLinks->getCurrentLink() ?>', data)
						.then((res) => {
							//通信成功
							resultText.innerText = res.data.header.message;

							if (res.data.header.result) {
								resultText.classList.add("alert-success");
							} else {
								resultText.classList.add("alert-danger");
							}
							resultText.style.display = "block";

							if (this.dataset.mode == "1") {
								this.dataset.mode = "0";
							} else {
								this.dataset.mode = "1";
							}
						})
						.catch(err => {
							//通信失敗
							resultText.classList.add("alert-danger");
							resultText.style.display = "block";
							resultText.innerText = "通信に失敗しました。(" + err.status + ")";
						})
						.finally(() => {
							this.disabled = false;

							//処理完了後の描画
							this.classList.remove("pending");
							this.classList.add("can-request");
							if (this.dataset.mode == "1") {
								td.classList.add("on-holiday");
								innerContent.innerText = "申請";
							} else {
								innerContent.innerText = "";
							}

							countAlready = 0;
							buttons.forEach(button => {
								const currentTd = button.parentNode.parentNode;
								if (currentTd.classList.contains("on-holiday") && !currentTd.classList.contains("non-target")) {
									countAlready++;
								}
							});
							if (countAlready == 0) {
								noExistsText.style.display = "block";
							} else {
								noExistsText.style.display = "none";
							}
							btnLoader.classList.remove('open');
							processingCount--;
						});
				}
			});
		});

		//初期描画用
		if (countAlready == 0) {
			noExistsText.style.display = "block";
		}
	});
</script>

<?php
$this->endSection();
