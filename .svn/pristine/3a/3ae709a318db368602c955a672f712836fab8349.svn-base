<?php

namespace App\Entities;

class BaseMasterEntity extends BaseEntity
{
	protected $create_date;
	protected $create_user;
	protected $last_modify;
	protected $last_modify_user;

	/**
	 * フォーマットされた作成日時を取得する
	 *
	 * @param string|null $format
	 * @return string
	 */
	public function getCreateDateFormat(string $format = null): string
	{
		return $this->_formatDateTime($this->create_date, $format);
	}

	/**
	 * フォーマットされた更新日時を取得する
	 *
	 * @param String|null $format
	 * @return string
	 */
	public function getLastModifyFormat(String $format = null): string
	{
		return $this->_formatDateTime($this->last_modify, $format);
	}
}
