<?php

namespace App\Entities;

use DateTime;

/**
 * 基本エンティティ
 */
class BaseEntity
{

	public function __get($key)
	{
		if (property_exists($this, $key)) {
			return $this->{$key};
		}
	}

	public function __set($key, $value)
	{
		if (property_exists($this, $key)) {
			$this->{$key} = $value;
		}
	}

	/**
	 * 複数のデータ（配列）をプロパティにセットする
	 *
	 * @param mixed $values
	 * @return void
	 */
	public function fill(mixed $values): void
	{
		if (!$values) {
			return;
		}
		foreach ($values as $k => $v) {
			if (property_exists($this, $k)) {
				$this->{$k} = $v;
			}
		}
	}

	/**
	 * プロパティを連想配列へ変換する
	 *
	 * @return array
	 */
	public function toArray(): array
	{
		$result = [];
		foreach ($this as $k => $v) {
			$result[$k] = $v;
		}
		return $result;
	}

	/**
	 * 日時をフォーマットする
	 *
	 * @param string $date 日時文字列
	 * @param string $format 指定フォーマット
	 * @return string
	 */
	protected function _formatDateTime(string $date, $format = null): string
	{

		if (!$date) {
			return "--";
		}

		if (!$format) {
			$format = "Y/m/d H:i:s";
		}

		$dt = new DateTime($date);
		return $dt->format($format);
	}

	protected function _getWeekName(string $date): string
	{
		if (!$date) {
			return "";
		}
		$dt = new DateTime($date);
		$eWeek = eWeek();
		return isset($eWeek[$dt->format('w')]) ? $eWeek[$dt->format('w')] : "";
	}
}
