<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FieldModel;
use App\Models\FieldTypeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class FieldController extends BaseController
{
    public function index()
    {
        $types = (new FieldTypeModel())->orderBy('name')->findAll();
        $usageRows = (new FieldModel())
            ->select('type, COUNT(*) AS usage_count')
            ->groupBy('type')
            ->findAll();
        $usageCounts = [];

        foreach ($usageRows as $row) {
            $usageCounts[$row['type']] = (int) $row['usage_count'];
        }

        return view('admin/fields/index', [
            'fields' => (new FieldModel())->orderBy('is_active', 'DESC')->orderBy('name')->findAll(),
            'fieldTypes' => $types,
            'fieldTypeUsage' => $usageCounts,
        ]);
    }

    public function create()
    {
        return view('admin/fields/form', ['field' => null, 'types' => (new FieldTypeModel())->getNames()]);
    }

    public function store()
    {
        if (!$this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fields = new FieldModel();
        $id = $fields->insert($this->fieldData());
        if ($id === false) {
            return redirect()->back()->withInput()->with('errors', $fields->errors());
        }

        return redirect()->to('/admin/fields')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(int $fieldId)
    {
        $field = (new FieldModel())->find($fieldId);
        if ($field === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/fields/form', ['field' => $field, 'types' => (new FieldTypeModel())->getNames()]);
    }

    public function update(int $fieldId)
    {
        $fields = new FieldModel();
        if ($fields->find($fieldId) === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (!$this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if (!$fields->update($fieldId, $this->fieldData())) {
            return redirect()->back()->withInput()->with('errors', $fields->errors());
        }

        return redirect()->to('/admin/fields')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(int $fieldId)
    {
        $fields = new FieldModel();
        if ($fields->find($fieldId) === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (!$fields->delete($fieldId)) {
            return redirect()->to('/admin/fields')->with('errors', ['status' => 'Lapangan tidak dapat dihapus.']);
        }

        return redirect()->to('/admin/fields')->with('success', 'Lapangan dan data booking terkait berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|min_length[3]|max_length[255]',
            'type' => 'required|is_not_unique[field_types.name]',
            'price_per_hour' => 'required|integer|greater_than[0]',
            'description' => 'permit_empty|max_length[1000]',
            'is_active' => 'required|in_list[0,1]',
        ];
    }

    private function fieldData(): array
    {
        return [
            'name' => trim((string) $this->request->getPost('name')),
            'type' => (string) $this->request->getPost('type'),
            'price_per_hour' => (int) $this->request->getPost('price_per_hour'),
            'description' => trim((string) $this->request->getPost('description')),
            'is_active' => (int) $this->request->getPost('is_active'),
        ];
    }
}