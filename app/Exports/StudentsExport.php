<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StudentsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return Student::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'TC Kimlik No',
            'Ad Soyad',
            'Doğum Tarihi',
            'Okul Adı',
            'Sınıf',
            'Veli Adı',
            'Veli Telefon',
            'Adres',
            'Toplam Ücret',
            'Peşinat',
            'Ödeme Yöntemi',
            'Taksit Sayısı',
            'Durum'
        ];
    }

    public function map($student): array
    {
        return [
            $student->id,
            $student->tc_no,
            $student->full_name,
            $student->birth_date->format('Y-m-d'),
            $student->school_name,
            $student->grade_level,
            $student->parent_name,
            $student->parent_phone,
            $student->address,
            $student->total_fee,
            $student->down_payment,
            $student->payment_method,
            $student->installment_count,
            $student->status ? 'Aktif' : 'Pasif'
        ];
    }
}
