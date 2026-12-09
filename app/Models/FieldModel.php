<?php

namespace App\Models;

use CodeIgniter\Model;

class FieldModel extends Model
{
    public const TYPE_CLASS = [
        'vinyl' => '',
        'rumput sintetis' => 't1',
        'interlock' => 't2',
    ];
    protected $table = 'fields';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'name',
        'type',
        'price_per_hour',
        'description',
        'is_active',
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[255]',
        'type' => 'required|max_length[100]',
        'price_per_hour' => 'required|integer|greater_than[0]',
        'description' => 'permit_empty',
        'is_active' => 'permit_empty|in_list[0,1]',
    ];

    // Hanya lapangan yang aktif (untuk halaman user)
    public function getActive(): array
    {
        return $this->where('is_active', 1)->findAll();
    }
}