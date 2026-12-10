<?php

namespace App\Models\Data;

use App\Entities\Data\TAuthMy;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;
use DateTime;

class TAuthMyModel extends BaseModel
{
	private string $table = 't_auth_my';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	public function read(array $where): ?TAuthMy
	{
		$query = $this->builder->where($where)->get();
		$row = $query->getRow();

		if (!$row) {
			return null;
		}

		$tAuth = new TAuthMy();
		$tAuth->fill($row);

		return $tAuth;
	}

	public function add(TAuthMy $auth): bool
	{
		return $this->builder->insert($auth->toArray());
	}

	public function edit(TAuthMy $auth): bool
	{
		return $this->builder->update($auth->toArray(), ['auth_key' => $auth->auth_key]);
	}


	public function remove(string $authKey): bool
	{
		return $this->builder->delete(['auth_key' => $authKey]);
	}

	/**
	 * メンテナンス（指定日よりも古い履歴を削除する）
	 *
	 * @param DateTime $limit 指定日
	 * @return boolean
	 */
	public function maintenance(DateTime $limit): bool
	{
		$where = [
			'reauth_date < ' => $limit->format('Y-m-d 00:00:00')
		];
		return $this->builder->delete($where);
	}
}
