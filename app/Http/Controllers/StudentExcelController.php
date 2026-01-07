<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentTemplateExport;
use App\Exports\StudentsExport;
use App\Imports\StudentsImport;
use Illuminate\Support\Facades\Log;

class StudentExcelController extends Controller
{
    public function downloadTemplate()
    {
        return Excel::download(new StudentTemplateExport, 'ogrenci_kayit_sablonu.xls', \Maatwebsite\Excel\Excel::XLS);
    }

    public function export()
    {
        return Excel::download(new StudentsExport, 'ogrenciler_' . date('Y-m-d') . '.xls', \Maatwebsite\Excel\Excel::XLS);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new StudentsImport, $request->file('file'));
            
            return response()->json([
                'success' => true,
                'message' => 'Öğrenciler başarıyla içeri aktarıldı.'
            ]);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             $failures = $e->failures();
             $messages = [];
             foreach ($failures as $failure) {
                 $messages[] = 'Satır ' . $failure->row() . ': ' . implode(', ', $failure->errors());
             }

             return response()->json([
                 'success' => false,
                 'message' => 'Doğrulama hatası:',
                 'errors' => $messages
             ], 422);
        } catch (\Exception $e) {
            Log::error($e);
            return response()->json([
                'success' => false,
                'message' => 'İçe aktarma sırasında bir hata oluştu: ' . $e->getMessage()
            ], 500);
        }
    }
}
