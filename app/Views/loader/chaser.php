<?php

/*
	全画面ローダー
	チェイサー型
	---------------------------------------------
	include専用のビュー
	直接呼び出しはしないこと。
*/

?>
<div id="loader">
	<div class="loader-wrap">
		<div class="sk-chase">
			<div class="sk-chase-dot"></div>
			<div class="sk-chase-dot"></div>
			<div class="sk-chase-dot"></div>
			<div class="sk-chase-dot"></div>
			<div class="sk-chase-dot"></div>
			<div class="sk-chase-dot"></div>
		</div>
		<div class="loader-text"><?= $view->getLoaderText(); ?></div>
	</div>
</div>
