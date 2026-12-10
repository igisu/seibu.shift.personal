<?php

namespace App\Models\Data;

use App\Entities\Data\MStaff;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;

/**
 * スタッフマスタ
 */
class MStaffModel extends BaseModel
{
	private string $table = 'm_staff';
	private BaseBuilder $builder;

	public function __construct()
	{
		parent::__construct();
		$this->builder = $this->db->table($this->table);
	}

	/**
	 * スタッフリストを取得する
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
		string $orderby = 'sort',
		string $sort = 'asc',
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
				if (is_array($v)) {
					foreach ($v as $rv) {
						$this->builder->like($k, $rv);
					}
				} else {
					$this->builder->like($k, $v);
				}
			}
		}

		//並び順
		$this->builder->orderBy('disabled_flg', 'asc');

		if (is_string($orderby) && is_string($sort)) {
			$this->builder->orderBy($orderby, $sort);
		}

		//ソートが指定されてなければ、最後にソートを追加
		if ($orderby != 'sort') {
			$this->builder->orderBy('sort', 'asc');
		}

		//取得数を設定
		if (is_numeric($limit) && is_numeric($offset)) {
			$this->builder->limit($limit, ($offset - 1) * $limit);
		}

		//クエリ実行
		$query = $this->builder->get();

		$result = [];
		foreach ($query->getResult() as $v) {
			$mstaff = new MStaff();
			$mstaff->fill($v);

			$result[] = $mstaff;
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
				if (is_array($v)) {
					foreach ($v as $rv) {
						$this->builder->like($k, $rv);
					}
				} else {
					$this->builder->like($k, $v);
				}
			}
		}

		$query = $this->builder->get();

		return $query->getNumRows();
	}

	/**
	 * スタッフを1件取得する
	 *
	 * @param array $where 条件
	 * @return MStaff|null
	 */
	public function read(array $where = []): ?MStaff
	{

		//条件を設定
		if ($where) {
			$this->builder->where($where);
		}

		//クエリ実行
		$query = $this->builder->get();
		$row = $query->getRow();

		if (!$row) {
			return null;
		}

		$staff = new MStaff();
		$staff->fill($row);

		return $staff;
	}

	/**
	 * スタッフを追加する
	 *
	 * @param MStaff $staff 追加するスタッフ
	 * @return boolean
	 */
	public function add(MStaff $staff): bool
	{
		//トランザクション開始
		$this->db->transStart();

		//採番を行う
		$query = $this->builder->orderBy('staff_no', 'desc')->limit()->get();
		$row = $query->getRow();

		if ($row) {
			//最大+1
			$staff->staff_no = $row->staff_no + 1;
		} else {
			//スタッフがいなければ1から（ありえないが）
			$staff->staff_no = 1;
		}

		//表示順がなければスタッフCDと同じ値
		if (!is_numeric($staff->sort) || $staff->sort < 1) {
			$staff->sort = $staff->staff_no;
		}

		//登録
		$this->builder->insert($staff->toArray());

		$this->db->transComplete();

		return $this->db->transStatus();
	}

	/**
	 * スタッフを編集する
	 *
	 * @param MStaff $staff 編集対象スタッフ
	 * @return boolean
	 */
	public function edit(MStaff $staff): bool
	{
		//表示順がなければスタッフCDと同じ値
		if (!is_numeric($staff->sort) || $staff->sort < 1) {
			$staff->sort = $staff->staff_no;
		}

		return $this->builder->update($staff->toArray(), ['staff_no' => $staff->staff_no]);
	}

	/**
	 * スタッフを削除する
	 *
	 * @param MStaff $staff 削除対象スタッフ
	 * @return boolean
	 */
	public function remove(MStaff $staff): bool
	{
		return $this->builder->delete(['staff_no' => $staff->staff_no]);
	}

	/**
	 * スタッフCDリストからスタッフを取得する
	 *
	 * @param array<int> $staffNoList
	 * @return array<MStaff>
	 */
	public function listInStaffNo(array $staffNoList): array
	{
		$this->builder->whereIn('staff_no', $staffNoList);

		$query = $this->builder->get();

		$result = [];
		foreach ($query->getResult() as $v) {
			$mstaff = new MStaff();
			$mstaff->fill($v);

			$result[] = $mstaff;
		}

		return $result;
	}
}
