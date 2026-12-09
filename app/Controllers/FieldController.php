<?php

namespace App\Controllers;

use App\Models\FieldModel;
use App\Models\FieldTypeModel;

class FieldController extends BaseController
{
    public function index()
    {
        $query = (new FieldModel())->where('is_active', 1);
        $search = trim((string) $this->request->getGet('q'));
        $type = (string) $this->request->getGet('type');

        if ($search !== '') {
            $query->groupStart()
                ->like('name', $search)
                ->orLike('description', $search)
                ->groupEnd();
        }

        $types = (new FieldTypeModel())->getNames();
        if (\in_array($type, $types, true)) {
            $query->where('type', $type);
        } else {
            $type = '';
        }

        return view('fields/index', [
            'fields' => $query->orderBy('name')->findAll(),
            'search' => $search,
            'selectedType' => $type,
            'types' => $types,
        ]);
    }
}