<?php

namespace Database\Seeders;

use App\Services\TableService;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    protected $tableService;

    public function __construct(TableService $tableService)
    {
        $this->tableService = $tableService;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tables = [
            ['name' => 'Meja 01', 'capacity' => 2, 'status' => 'available'],
            ['name' => 'Meja 02', 'capacity' => 2, 'status' => 'available'],
            ['name' => 'Meja 03', 'capacity' => 4, 'status' => 'available'],
            ['name' => 'Meja 04', 'capacity' => 4, 'status' => 'available'],
            ['name' => 'Meja 05', 'capacity' => 6, 'status' => 'available'],
        ];

        foreach ($tables as $table) {
            $this->tableService->createTable($table);
        }
    }
}
