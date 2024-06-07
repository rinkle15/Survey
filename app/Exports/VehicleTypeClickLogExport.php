<?php

namespace App\Exports;

use App\Models\VehicleTypeClickLogs;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VehicleTypeClickLogExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $filters;
    protected $columns;

    public function __construct(array $filters = [], array $columns = [
        'vehicle_type_click_logs.id', 'vehicle_types.name', 'vehicle_type_click_logs.created_at'
    ])
    {
        $this->filters = $filters;
        $this->columns = $columns;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = VehicleTypeClickLogs::query()->with(['vehicle_type']);

        // Apply filters
        if (isset($this->filters['user_id'])) {
            $query->where('user_id', $this->filters['user_id']);
        }

        // Join the profiles table
        $query->leftJoin('vehicle_types', 'vehicle_types.id', '=', 'vehicle_type_click_logs.vehicle_type_id');

        return $query->select($this->columns)->orderby('id', 'asc')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Vehicle',
            'Date',
        ];
    }
}
