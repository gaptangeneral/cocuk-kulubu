<?php

namespace App\Imports;

use App\Models\Installment;
use App\Models\Student;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Row;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class StudentsImport implements OnEachRow, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    public function onRow(Row $row)
    {
        $rowIndex = $row->getIndex();
        $rowArr = $row->toArray();
        
        // Skip example data row if user forgot to delete it
        // Example row usually has specific dummy TC '12345678901'
        if (($rowArr['tc_kimlik_no'] ?? '') == '12345678901' && ($rowArr['ad_soyad'] ?? '') == 'Ali Yılmaz') {
            return; 
        }

        // Skip rows with missing essential data that might have passed basic filter but are invalid
        if (empty($rowArr['tc_kimlik_no']) || empty($rowArr['ad_soyad'])) {
            return;
        }

        // excelden gelen tarihleri formatlamak gerekebilir
        $birthDate = $rowArr['dogum_tarihi_yyyy_aa_gg'] ?? null;
        try {
            if (is_numeric($birthDate)) {
                 $birthDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($birthDate)->format('Y-m-d');
            }
        } catch (\Exception $e) {
            $birthDate = null;
        }

        // 0. Resolve Parent User (Create if not exists or if new student)
        $existingStudent = Student::where('tc_no', $rowArr['tc_kimlik_no'])->first();
        $parentId = $existingStudent?->parent_id;

        if (!$parentId) {
             $cleanPhone = preg_replace('/[^0-9]/', '', $rowArr['veli_telefon']);
             // Generate Username: veli_ + last 6 digits + random
             $baseUsername = 'veli_' . substr($cleanPhone, -6) . '_' . strtolower(\Illuminate\Support\Str::random(3));
             
             try {
                 $user = \App\Models\User::create([
                    'name' => $rowArr['veli_adi'],
                    'username' => $baseUsername,
                    'email' => $baseUsername . '@system.local',
                    'password' => $cleanPhone, // 'hashed' cast handles this
                    'role' => 'veli',
                 ]);
                 $parentId = $user->id;
             } catch (\Exception $e) {
                 // Fallback if username collision (very rare) or other error
                 // Log it but continue? Or just leave parent_id null?
                 // Let's try one more time with new random
                 $baseUsername .= 'x';
                 $user = \App\Models\User::create([
                    'name' => $rowArr['veli_adi'],
                    'username' => $baseUsername,
                    'email' => $baseUsername . '@system.local',
                    'password' => $cleanPhone,
                    'role' => 'veli',
                 ]);
                 $parentId = $user->id;
             }
        }

        // 1. Create/Update Student
        $student = Student::updateOrCreate(
            ['tc_no' => $rowArr['tc_kimlik_no']], // Search by TC
            [
                'parent_id' => $parentId,
                'full_name' => $rowArr['ad_soyad'],
                'birth_date' => $birthDate,
                'school_name' => $rowArr['okul_adi'],
                'grade_level' => $rowArr['sinif'],
                'parent_name' => $rowArr['veli_adi'],
                'parent_phone' => $rowArr['veli_telefon'],
                'address' => $rowArr['adres'],
                'total_fee' => $rowArr['toplam_ucret'] ?? 0,
                'down_payment' => $rowArr['pesinat'] ?? 0,
                'payment_method' => $rowArr['odeme_yontemi_pesintaksitli'] ?? 'pesin',
                'installment_count' => $rowArr['taksit_sayisi'] ?? 1,
                'status' => isset($rowArr['durum_1aktif_0pasif']) ? (bool)$rowArr['durum_1aktif_0pasif'] : true,
            ]
        );

        // 2. Generate Installments (Only if new or strictly requested to regenerate? For now, regenerate if no installments exist)
        // Check if installments exist. If so, maybe don't overwrite? Or overwrite?
        // User said "detect all rows and register". updateOrCreate handles registration. 
        // For installments, let's check if they exist first to avoid duplication on re-import.
        if ($student->wasRecentlyCreated || Installment::where('student_id', $student->id)->count() == 0) {
             $this->generateInstallments($student);
        }
    }

    private function generateInstallments(Student $student)
    {
        $totalFee = (float) $student->total_fee;
        $downPayment = (float) $student->down_payment;
        $remainingDebt = $totalFee - $downPayment;

        // A. Down Payment (Row 0)
        if ($downPayment > 0) {
            Installment::create([
                'student_id' => $student->id,
                'installment_no' => 0,
                'term_date' => now(),
                'amount' => $downPayment,
                'paid_amount' => $downPayment, 
                'status' => 'odendi',
                'notes' => 'Peşinat'
            ]);
        }

        // B. Remaining Installments
        if ($remainingDebt > 0) {
            // Determine count
            if ($student->payment_method == 'pesin') {
                $count = 1;
            } else {
                $count = (int) ($student->installment_count ?? 12);
            }

            $amountPerInstallment = $remainingDebt / $count;
            $startDate = now()->addMonth(); // First installment next month

            for ($i = 1; $i <= $count; $i++) {
                $termDate = (clone $startDate)->addMonths($i - 1);

                Installment::create([
                    'student_id' => $student->id,
                    'installment_no' => $i,
                    'term_date' => $termDate,
                    'amount' => $amountPerInstallment,
                    'paid_amount' => 0,
                    'status' => 'odenmedi'
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'tc_kimlik_no' => ['required', 'digits:11'], 
            'ad_soyad' => ['required', 'string'],
            'veli_adi' => ['required', 'string'],
            'veli_telefon' => ['required', 'string'],
        ];
    }

    public function customValidationAttributes()
    {
        return [
            'tc_kimlik_no' => 'TC Kimlik No',
            'ad_soyad' => 'Ad Soyad',
            'veli_adi' => 'Veli Adı',
            'veli_telefon' => 'Veli Telefon',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'required' => ':attribute alanı zorunludur.',
            'digits' => ':attribute :digits haneli olmalıdır.',
            'string' => ':attribute metin formatında olmalıdır.',
            'unique' => 'Bu :attribute sistemde zaten kayıtlı.',
        ];
    }
}
