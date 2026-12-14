<?php

namespace App\Models;

use CodeIgniter\Model;

class TasksModel extends Model
{
    public function getTasks()
    {
        $builder = $this->db->table('tasks');
        $builder->select('*');
        $builder->orderBy('tasks');
        return $builder->get()->getResultArray();
    }

    public function getTask($id)
    {
        $builder = $this->db->table('tasks');
        $builder->select('*');
        $builder->where('id', $id);
        return $builder->get()->getRowArray();
    }

    public function insertTask($task)
    {
        $builder = $this->db->table('tasks');
        $builder->insert($task);
    }

    public function updateTask($id, $task)
    {
        $builder = $this->db->table('tasks');
        $builder->where('id', $id);
        $builder->update($task);
    }

    public function deleteTask($id)
    {
        $builder = $this->db->table('tasks');
        $builder->where('id', $id);
        $builder->delete();
    }
}
