"use strict";

document.addEventListener("DOMContentLoaded", () => {
	//複数のイベントを同時にaddする
	const entryAddEventListenerMulti = (target, types, handler, useCapture) => {
		for (let type of types) {
			target.addEventListener(type, handler, useCapture);
		}
	};

	// ページタイトルをスクロール位置で変化
	const eventTypes = ["load", "scroll"];
	const pageTitle = document.getElementById("page-title-block");
	entryAddEventListenerMulti(window, eventTypes, (event) => {
		if (window.scrollY > 120) {
			pageTitle.classList.add("sticky");
		} else {
			pageTitle.classList.remove("sticky");
		}
	});

	//半角数値のみ
	const numOnly = document.querySelectorAll(".js-number-only");
	numOnly.forEach((target) => {
		target.addEventListener("change", (e) => {
			//半角へ変換
			const halfVal = e.target.value.replace(/[！-～]/g, function (tmpStr) {
				// 文字コードをシフト
				return String.fromCharCode(tmpStr.charCodeAt(0) - 0xfee0);
			});
			//不要な文字を除去
			e.target.value = halfVal.replace(/[^0-9]/g, "");
		});
	});

	const halfOnly = document.querySelectorAll(".js-half-only");
	halfOnly.forEach((target) => {
		console.log(target);
		target.addEventListener("change", (e) => {
			//半角へ変換
			const halfVal = e.target.value.replace(
				/[Ａ-Ｚａ-ｚ０-９]/g,
				function (s) {
					return String.fromCharCode(s.charCodeAt(0) - 65248);
				}
			);
			//不要な文字を除去
			e.target.value = halfVal.replace(/[^A-Za-z0-9]/g, "");
		});
	});

	//flatpickr起動
	const dtpOption = {
		disableMobile: true,
		locale: "ja",
		altInput: true,
		altFormat: "Y年m月d日（D）",
		dateFormat: "Y-m-d",
		minDate: "today",
		defaultDate: "today",
	};
	flatpickr(".js-date-picker", dtpOption);

	//bootstrap tooltip
	const tooltipTriggerList = document.querySelectorAll(
		'[data-bs-toggle="tooltip"]'
	);
	const tooltipList = [...tooltipTriggerList].map(
		(tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
	);
});
