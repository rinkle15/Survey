<?php

namespace App\Exports;

use App\Models\LoginLog;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;


class LoginLogExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $filters;
    protected $columns;

    public function __construct(array $filters = [], array $columns = [
        'id',
        'location',
        'latitude',
        'longitude',
        'created_at'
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
        $query = LoginLog::query();

        // Apply filters
        if (isset($this->filters['user_id'])) {
            $query->where('user_id', $this->filters['user_id']);
        }

        $data = $query->select($this->columns)->orderby('id', 'asc')->get();

        // Add sequential index
        $indexedData = $data->map(function ($item, $key) {
            unset($item->id);
            $item->created_at = $item->created_at->setTimezone('Asia/Kolkata')->format("d-m-Y H:i:s");
            return collect(['index' => $key + 1])->merge($item);
        });

        return $indexedData;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Location',
            'Latitude',
            'Longitude',
            'Date',
        ];
    }
}
