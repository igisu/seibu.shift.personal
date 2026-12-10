<?php

namespace App\Models\Data;

use App\Entities\Data\THistoryMy;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;
use DateTime;

class THistoryMyModel extends BaseModel
{
	private string $table = 't_history_my';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	/**
	 * 操作離席リストを取得する
	 *
	 * @param array $where 条件
	 * @param array $like LIKE条件
	 * @param string $orderby ソートキー
	 * @param string $sort ソート順
	 * @param integer|null $limit 取得数
	 * @param integer|null $offset 
	 * @return array
	 */
	public function list(
		array $where = [],
		array $like = [],
		string $orderby = 'history_time',
		string $sort = 'desc',
		?int $limit = null,
		?int $offset = null
	): array {

		//条件を設定
		if ($where) {
			$this->builder->where($where);
		}

		//LIKEを設定
		if ($like) {

			foreach ($like as $k => $v) {
				//グルーピング -->
				$this->builder->groupStart();

				if (is_array($v)) {
					foreach ($v as $rv) {
						$this->builder->orLike($k, $rv);
					}
				} else {
					$this->builder->orLike($k, $v);
				}
				// <-- グルーピング
				$this->builder->groupEnd();
			}
		}

		//並び順
		if (is_string($orderby) && is_string($sort)) {
			$this->builder->orderBy($orderby, $sort);
		}

		//取得数を設定
		if (is_numeric($limit) && is_numeric($offset)) {
			$this->builder->limit($limit, ($offset - 1) * $limit);
		}

		//クエリ実行
		$query = $this->builder->get();

		$result = [];
		foreach ($query->getResult() as $v) {
			$history = new THistoryMy();
			$history->fill($v);
			$result[] = $history;
		}

		return $result;
	}

	/**
	 * 総件数を取得する
	 *
	 * @param array $where
	 * @return integer
	 */
	public function count(array $where = [], array $like = [],): int
	{
		//条件を設定
		if ($where) {
			$this->builder->where($where);
		}

		//LIKEを設定
		if ($like) {

			foreach ($like as $k => $v) {
				//グルーピング -->
				$this->builder->groupStart();

				if (is_array($v)) {
					foreach ($v as $rv) {
						$this->builder->orLike($k, $rv);
					}
				} else {
					$this->builder->orLike($k, $v);
				}
				// <-- グルーピング
				$this->builder->groupEnd();
			}
		}

		$query = $this->builder->get();

		return $query->getNumRows();
	}

	/**
	 * 追加
	 *
	 * @param THistoryMy $history
	 * @return boolean
	 */
	public function add(THistoryMy $history): bool
	{
		return $this->builder->insert($history->toArray());
	}

	/**
	 * メンテナンス（指定日よりも古い履歴を削除する）
	 *
	 * @param DateTime $limit
	 * @return boolean
	 */
	public function maintenance(DateTime $limit): bool
	{
		$where = [
			'history_time < ' => $limit->format('Y-m-d 00:00:00')
		];
		return $this->builder->delete($where);
	}
}
