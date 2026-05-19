<?php

namespace App\Services;

use App\Repositories\TableRepository;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class TableService
{
    protected $repository;

    public function __construct(TableRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllTables()
    {
        return $this->repository->all();
    }

    public function createTable(array $data)
    {
        $table = $this->repository->create($data);
        $this->generateQrCode($table);
        return $table;
    }

    public function updateTable($id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function deleteTable($id)
    {
        $table = $this->repository->find($id);
        if ($table->qr_code) {
            Storage::disk('public')->delete($table->qr_code);
        }
        return $this->repository->delete($id);
    }

    public function generateQrCode($table)
    {
        $url = config('app.url') . '/pos?table_id=' . $table->id;
        $fileName = 'qrcodes/table-' . $table->id . '.svg';
        
        $qrCode = QrCode::format('svg')->size(200)->generate($url);
        
        Storage::disk('public')->put($fileName, $qrCode);
        
        $table->update(['qr_code' => $fileName]);
    }
}
