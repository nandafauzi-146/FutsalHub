<?php

namespace App\Models;

use CodeIgniter\Model;

class FieldTypeModel extends Model
{
    protected $table = 'field_types';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = ['name'];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
    ];

    public function getNames(): array
    {
        return array_column($this->orderBy('name')->findAll(), 'name');
    }
}