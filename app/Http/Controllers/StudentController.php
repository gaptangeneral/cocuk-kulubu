<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display student list view.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('students.index');
    }

    /**
     * Show a single student as JSON.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id): JsonResponse
    {
        $student = Student::findOrFail($id);
        return response()->json($student);
    }

    /**
     * Fetch all students as JSON.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function fetchStudents(Request $request): JsonResponse
    {
        $query = Student::orderBy('created_at', 'desc');

        // Apply search filter if provided and not empty
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('full_name', 'like', "%{$searchTerm}%")
                  ->orWhere('tc_no', 'like', "%{$searchTerm}%")
                  ->orWhere('parent_name', 'like', "%{$searchTerm}%")
                  ->orWhere('parent_phone', 'like', "%{$searchTerm}%");
            });
        }


        $students = $query->with('parent')->get();
        return response()->json([
            'success' => true,
            'data' => $students
        ]);
    }

    /**
     * Store a newly created student in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'tc_no' => 'required|string|size:11|unique:students',
            'full_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'total_fee' => 'required|numeric|min:0',
            'down_payment' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:pesin,taksitli',
            'installment_count' => 'nullable|integer|min:1|max:24',
            'first_payment_date' => 'nullable|date|after_or_equal:today',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            $data = $request->except(['_token', 'first_payment_date']); // Exclude auxiliary fields
            $data['status'] = $request->input('status', '1') == '1';
            
            // Handle Payment Method Logic
            if ($request->payment_method == 'pesin') {
                $data['installment_count'] = 1;
            } else {
                $data['installment_count'] = $request->installment_count ?? 12; // Default 12
            }

            $downPayment = (float) ($request->down_payment ?? 0);
            $data['down_payment'] = $downPayment;

            // --- AUTO USER CREATION (VELI) ---
            // Clean phone for usage
            $cleanPhone = preg_replace('/[^0-9]/', '', $request->parent_phone);
            
            // Generate Username: veli_ + last 6 digits of phone + random suffix if needed
            $baseUsername = 'veli_' . substr($cleanPhone, -6) . '_' . strtolower(Str::random(3));
            
            // Create User
            $userInfo = \App\Models\User::create([
                'name' => $request->parent_name,
                'username' => $baseUsername,
                'email' => $baseUsername . '@system.local', // Dummy email to satisfy unique constraint
                'password' => $cleanPhone, // 'hashed' cast in User model handles hashing
                'role' => 'veli',
            ]);
            
            $data['parent_id'] = $userInfo->id;
            // -------------------------------

            $student = Student::create($data);

            // FINANCIAL LOGIC: (Total - Down Payment)
            $remainingDebt = $request->total_fee - $downPayment;

            // 1. Create Down Payment Installment (Row 0) - Always NOW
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

            // 2. Create Remaining Installments
            if ($remainingDebt > 0) {
                $count = (int) $data['installment_count'];
                
                // Distribute remainder
                $amountPerInstallment = $remainingDebt / $count;
                
                // Determine start date (Default to next month if not provided, or provided date)
                $startDate = $request->filled('first_payment_date') 
                    ? \Carbon\Carbon::parse($request->first_payment_date) 
                    : now()->addMonth();

                for ($i = 1; $i <= $count; $i++) {
                    // If i=1, use startDate. If i=2, startDate + 1 month.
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

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Kayıt Başarılı.']);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'SİSTEM HATASI: ' . $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    /**
     * Update specified student in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        $student = Student::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'tc_no' => [
                'required',
                'string',
                'size:11',
                Rule::unique('students', 'tc_no')->ignore($student->id),
            ],
            'full_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'school_name' => 'nullable|string|max:255',
            'grade_level' => 'required|string|max:50',
            'parent_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'total_fee' => 'required|numeric|min:0',
            'down_payment' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:pesin,taksitli',
            'status' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Doğrulama hatası.',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        $student->update([
            'tc_no' => $validated['tc_no'],
            'full_name' => $validated['full_name'],
            'birth_date' => $validated['birth_date'],
            'school_name' => $validated['school_name'] ?? null,
            'grade_level' => $validated['grade_level'],
            'parent_name' => $validated['parent_name'],
            'parent_phone' => $validated['parent_phone'],
            'address' => $validated['address'] ?? null,
            'total_fee' => $validated['total_fee'],
            'down_payment' => $validated['down_payment'] ?? 0,
            'payment_method' => $validated['payment_method'],
            'status' => $validated['status'] ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Öğrenci başarıyla güncellendi.',
            'data' => $student
        ]);
    }

    /**
     * Remove specified student from storage (soft delete).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'Öğrenci başarıyla silindi.'
        ]);
    }

    /**
     * Bulk delete selected students.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function bulkDestroy(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:students,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Geçersiz öğrenci seçimi.',
            ], 422);
        }

        $ids = $request->ids;
        $count = Student::whereIn('id', $ids)->delete();

        return response()->json([
            'success' => true,
            'message' => "{$count} öğrenci başarıyla silindi."
        ]);
    }

    /**
     * Ödeme planını sıfırlar ve yeniden oluşturur.
     */
    public function resetPaymentPlan(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        
        $request->validate([
            'total_fee' => 'required|numeric|min:0',
            'down_payment' => 'nullable|numeric|min:0',
            'installment_count' => 'required|integer|min:1|max:24',
        ]);

        try {
            DB::beginTransaction();

            // 1. Wipe Old Installments
            Installment::where('student_id', $student->id)->delete();

            // 2. Update Student Financial Data
            $totalFee = (float) $request->total_fee;
            $downPayment = (float) ($request->down_payment ?? 0);
            
            $student->update([
                'total_fee' => $totalFee,
                'down_payment' => $downPayment,
                'payment_method' => 'taksitli',
                'installment_count' => $request->installment_count
            ]);

            // 3. Create Down Payment (Row 0)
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

            // 4. Calculate Monthly Installments
            $remaining = $totalFee - $downPayment;
            $count = (int) $request->installment_count;
            
            // Optional: Support start date in reset too if sent, otherwise next month
            $startDate = $request->filled('first_payment_date') 
                ? \Carbon\Carbon::parse($request->first_payment_date) 
                : now()->addMonth();

            if ($remaining > 0 && $count > 0) {
                $amountPerInstallment = $remaining / $count;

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

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Ödeme planı başarıyla yapılandırıldı.']);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Hata: ' . $e->getMessage()], 500);
        }
    }
}
