<?php

/*
	全画面ローダー
	include専用のビュー
	直接呼び出しはしないこと。
*/

?>
<div id="loader">
	<div class="loader-wrap">
		<div class="sk-folding-cube">
			<div class="sk-cube1 sk-cube"></div>
			<div class="sk-cube2 sk-cube"></div>
			<div class="sk-cube4 sk-cube"></div>
			<div class="sk-cube3 sk-cube"></div>
		</div>
		<div class="loader-text"><?= $view->getLoaderText(); ?></div>
	</div>
</div>
