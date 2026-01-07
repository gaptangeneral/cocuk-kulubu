<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentTemplateExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function array(): array
    {
        return [
            [
                '12345678901',           // TC Kimlik No
                'Ali Yılmaz',            // Ad Soyad
                '2015-05-23',            // Doğum Tarihi
                'Atatürk İlkokulu',      // Okul Adı
                '3. Sınıf',              // Sınıf
                'Mehmet Yılmaz',         // Veli Adı
                '05551234567',           // Veli Telefon
                'Cumhuriyet Mah. No:5',  // Adres
                '25000',                 // Toplam Ücret
                '1000',                  // Peşinat
                'taksitli',              // Ödeme Yöntemi
                '12',                    // Taksit Sayısı
                '1'                      // Durum
            ]
        ];
    }

    public function headings(): array
    {
        return [
            'TC Kimlik No',
            'Ad Soyad',
            'Doğum Tarihi (YYYY-AA-GG)',
            'Okul Adı',
            'Sınıf',
            'Veli Adı',
            'Veli Telefon',
            'Adres',
            'Toplam Ücret',
            'Peşinat',
            'Ödeme Yöntemi (pesin/taksitli)',
            'Taksit Sayısı',
            'Durum (1=Aktif, 0=Pasif)'
        ];
    }

    public function title(): string
    {
        return 'Öğrenci Kayıt Şablonu';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1    => ['font' => ['bold' => true]],
            // Style the example row as italic gray text to indicate it's an example
            2    => ['font' => ['italic' => true, 'color' => ['rgb' => '808080']]],
        ];
    }
}
