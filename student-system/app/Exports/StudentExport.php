<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;


class StudentExport implements  FromCollection ,WithHeadings
{
    use Exportable;
    protected $data;
    public function __construct( $data)
    {
        $this->data = $data;
        // dd($this->data);
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // return $this->data;
        // dd($this->data);
        return collect($this->data);
    }
     public function headings(): array
    {
        return [
            'Student Name',
            'Class',
            'Subject',
            'Marks',
        ];
    }
}
