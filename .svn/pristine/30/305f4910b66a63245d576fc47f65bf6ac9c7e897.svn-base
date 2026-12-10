<?php

namespace App\Models;


use App\Entities\Data\MStaff;
use App\Entities\Screen\MySetting\StaffAbilityList;

class MySettingModel extends BaseModel
{
   private $loginStaff;
   public function __construct(MStaff $loginStaff)
   {
      parent::__construct();
      $this->loginStaff = $loginStaff;
   }


   /**
    * スタッフを所持する能力を取得する
    *
    * @return array
    */
   public function getStaffAbilityList(): array
   {
      if (!$this->loginStaff) {
         return [];
      }

      $sql = "";

      $sql .= " SELECT ";
      $sql .= "   shift_type_name, ";
      $sql .= "   ability_name ";
      $sql .= " FROM ";
      $sql .= "   m_staff_ability AS o ";
      $sql .= " LEFT JOIN ";
      $sql .= " ( ";
      $sql .= "   SELECT ";
      $sql .= "      a.shift_type_cd, ";
      $sql .= "      a.shift_type_name, ";
      $sql .= "      b.ability_cd,  ";
      $sql .= "      b.ability_name ";
      $sql .= "   FROM ";
      $sql .= "      m_shift_ability AS b ";
      $sql .= "   LEFT JOIN ";
      $sql .= "   ( ";
      $sql .= "      SELECT ";
      $sql .= "         shift_type_cd, ";
      $sql .= "         shift_type_name ";
      $sql .= "      FROM ";
      $sql .= "         m_shift_type ";
      $sql .= "   ) AS a ";
      $sql .= "   ON ";
      $sql .= "      a.shift_type_cd = b.shift_type_cd ";
      $sql .= " ) AS j ";
      $sql .= " ON ";
      $sql .= "   o.shift_type_cd = j.shift_type_cd AND ";
      $sql .= "   o.ability_cd = j.ability_cd ";
      $sql .= " WHERE ";
      $sql .= "   staff_no =  " . $this->db->escape($this->loginStaff->staff_no) . " ";

      $query = $this->db->query($sql);

      // シフトタイプ別の2次元配列へ変換
      $result = [];
      foreach ($query->getResult() as $v) {

         $stc = $v->shift_type_name;

         if (!array_key_exists($stc, $result)) {
            $result[$stc] = new StaffAbilityList();
            $result[$stc]->fill($v);
         }

         $result[$stc]->setStaffAbility($v);
      }

      return $result;
   }
}
