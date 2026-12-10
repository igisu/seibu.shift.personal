<?php

namespace App\Models\Data;

use App\Entities\Data\MStaffRequestProvisional;
use App\Models\BaseModel;
use CodeIgniter\Database\BaseBuilder;
use App\Entities\Data\MStaff;
use DateTime;

use CodeIgniter\Database\Exceptions\DatabaseException;

/**
 * スタッフ希望休申請マスタ
 */
class MStaffRequestProvisionalModel extends BaseModel
{
   private string $table = 'm_staff_request_provisional';
   private BaseBuilder $builder;

   public function __construct()
   {
      parent::__construct();
      $this->builder = $this->db->table($this->table);
   }

   /**
    * スタッフ希望休申請リストを取得する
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
      string $orderby = 'request_date',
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
      $this->builder->orderBy('request_date', 'asc');

      if (is_string($orderby) && is_string($sort)) {
         $this->builder->orderBy($orderby, $sort);
      }

      //ソートが指定されてなければ、最後にソートを追加
      if ($orderby != 'request_date') {
         $this->builder->orderBy('request_date', 'asc');
      }

      //取得数を設定
      if (is_numeric($limit) && is_numeric($offset)) {
         $this->builder->limit($limit, ($offset - 1) * $limit);
      }

      //クエリ実行
      $query = $this->builder->get();

      $result = [];
      foreach ($query->getResult() as $v) {
         $mstaff = new MStaffRequestProvisional();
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
    * スタッフ希望休申請を1件取得する
    *
    * @param array $where 条件
    * @return MStaffRepuestProvisional|null
    */
   public function read(array $where = []): ?MStaffRequestProvisional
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

      $staff = new MStaffRequestProvisional();
      $staff->fill($row);

      return $staff;
   }

   /** 希望休申請を登録する
    * @param MStaffRequestProvisional $mStaffRequestProvisional 希望休申請
    * @return boolean 結果
    */
   public function add(MStaffRequestProvisional $mStaffRequestProvisional): bool
   {
      //トランザクション開始
      $this->db->transStart();

      $this->builder->delete(['staff_no' => $mStaffRequestProvisional->staff_no, 'request_date' => $mStaffRequestProvisional->request_date, 'request_status_cd' => 2]);
      $this->builder->insert($mStaffRequestProvisional->toArray());

      $this->db->transComplete();

      return $this->db->transStatus();
   }

   /**
    * 希望休申請を取り消す
    *
    * @param MStaffRequestProvisional $mStaffRequestProvisional 取消対象の希望休申請
    * @param MStaff $loginStaff ログイン中のスタッフ(メタデータ更新用)
    * @return boolean 結果
    */
   public function remove(MStaffRequestProvisional $mStaffRequestProvisional): bool
   {
      $modifyDate = new DateTime();
      $this->builder->set('request_status_cd', 2);
      $this->builder->set('last_modify', $modifyDate->format('Y-m-d H:i:s'));
      $this->builder->set('last_modify_user', $mStaffRequestProvisional->last_modify_user);
      $this->builder->where(['staff_no' => $mStaffRequestProvisional->staff_no, 'request_date' => $mStaffRequestProvisional->request_date, 'request_status_cd' => 1]);
      return $this->builder->update();
   }
}
