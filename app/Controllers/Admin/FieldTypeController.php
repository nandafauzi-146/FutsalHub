<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FieldModel;
use App\Models\FieldTypeModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * @property CLIRequest|IncomingRequest $request
 * @property ResponseInterface $response
 */
class FieldTypeController extends BaseController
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

        return view('admin/field-types/index', [
            'types' => $types,
            'usageCounts' => $usageCounts,
        ]);
    }

    public function create()
    {
        return view('admin/field-types/form', ['type' => null]);
    }

    public function store()
    {
        if (!$this->validate(['name' => 'required|min_length[2]|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            return redirect()->back()->withInput()->with('errors', ['name' => 'Nama jenis permukaan wajib diisi.']);
        }

        $types = new FieldTypeModel();
        if ($types->where('name', $name)->first() !== null) {
            return redirect()->back()->withInput()->with('errors', ['name' => 'Jenis permukaan tersebut sudah ada.']);
        }
        if ($types->insert(['name' => $name]) === false) {
            return redirect()->back()->withInput()->with('errors', $types->errors());
        }

        return redirect()->to('/admin/field-types')->with('success', 'Jenis permukaan berhasil ditambahkan.');
    }

    public function edit(int $typeId)
    {
        $type = (new FieldTypeModel())->find($typeId);
        if ($type === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/field-types/form', ['type' => $type]);
    }

    public function update(int $typeId)
    {
        $types = new FieldTypeModel();
        $type = $types->find($typeId);
        if ($type === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (!$this->validate(['name' => 'required|min_length[2]|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            return redirect()->back()->withInput()->with('errors', ['name' => 'Nama jenis permukaan wajib diisi.']);
        }
        if ($types->where('name', $name)->where('id !=', $typeId)->first() !== null) {
            return redirect()->back()->withInput()->with('errors', ['name' => 'Jenis permukaan tersebut sudah ada.']);
        }

        $db = db_connect();
        $db->transBegin();
        if ($type['name'] !== $name) {
            $db->table('fields')->where('type', $type['name'])->update(['type' => $name]);
        }
        $updated = $types->update($typeId, ['name' => $name]);

        if (!$updated || !$db->transStatus()) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('errors', ['status' => 'Jenis permukaan gagal diperbarui.']);
        }
        $db->transCommit();

        return redirect()->to('/admin/field-types')->with('success', 'Jenis permukaan berhasil diperbarui.');
    }

    public function destroy(int $typeId)
    {
        $types = new FieldTypeModel();
        $type = $types->find($typeId);
        if ($type === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $inUse = (new FieldModel())->where('type', $type['name'])->countAllResults();
        if ($inUse > 0) {
            return redirect()->to('/admin/field-types')->with('errors', [
                'status' => 'Jenis permukaan masih digunakan oleh ' . $inUse . ' lapangan. Ubah jenis lapangan terlebih dahulu.',
            ]);
        }

        $types->delete($typeId);

        return redirect()->to('/admin/field-types')->with('success', 'Jenis permukaan berhasil dihapus.');
    }
}