<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonenModel extends Model
{
    public function getData()
    {
        $builder = $this->db->table('personen');
        $builder->select('*');
        return $builder->get()->getResultArray();
    }
}
