<?php

namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class StudentImport implements ToModel ,WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */


    public function model(array $row)
    {
         $exists = Student::where('name', $row['name'])
            ->where('class', $row['class'])
            ->where('subject', $row['subject'])
            ->first();

        if ($exists) {
            return null; //  skip duplicate
        }
        return new Student([
            'name'=>$row['name'],
            'class' => $row['class'],
            'subject' => $row['subject'],
            'marks'=>$row['marks']
        ]);
    }


}
