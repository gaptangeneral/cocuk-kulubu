<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\TeacherPayment;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Display all installments for all students.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $installments = Installment::with(['student' => function($q) {
            $q->withTrashed();
        }])
            ->orderBy('term_date', 'asc')
            ->orderBy('status', 'asc')
            ->get();

        // Calculate totals
        $totalAmount = $installments->sum('amount');
        $totalPaid = $installments->sum('paid_amount');
        $totalRemaining = $totalAmount - $totalPaid;
        $overdueCount = $installments->filter(function ($inst) {
            return $inst->term_date < now() && $inst->status !== 'odendi';
        })->count();

        // Fetch Teacher Payments (Expenses)
        $expenses = TeacherPayment::with('user')->orderBy('payment_date', 'desc')->get();
        $totalExpenses = $expenses->sum('amount');

        // Calculate Net Balance (Income - Expense)
        $netBalance = $totalPaid - $totalExpenses;

        return view('payments.index', compact(
            'installments',
            'expenses',
            'totalAmount',
            'totalPaid',
            'totalRemaining',
            'totalExpenses',
            'netBalance',
            'overdueCount'
        ));
    }

    /**
     * Get installments for a specific student.
     *
     * @param  int  $studentId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getInstallments(int $studentId): JsonResponse
    {
        $student = Student::findOrFail($studentId);
        $installments = Installment::where('student_id', $studentId)
            ->orderBy('term_date')
            ->get();

        // Calculate totals
        $totalDebt = $installments->sum('amount');
        $totalPaid = $installments->sum('paid_amount');
        $remainingDebt = $totalDebt - $totalPaid;

        return response()->json([
            'success' => true,
            'data' => [
                'student' => $student,
                'installments' => $installments,
                'totals' => [
                    'total_debt' => $totalDebt,
                    'total_paid' => $totalPaid,
                    'remaining_debt' => $remainingDebt,
                ]
            ]
        ]);
    }

    /**
     * Generate installments for a student automatically.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateInstallments(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|integer|exists:students,id',
            'installment_count' => 'required|integer|min:1|max:24',
            'start_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Doğrulama hatası.',
                'errors' => $validator->errors()
            ], 422);
        }

        $student = Student::findOrFail($request->student_id);
        
        // Check if student has installments already
        $existingInstallments = Installment::where('student_id', $student->id)->count();
        if ($existingInstallments > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Bu öğrenci için zaten taksit planı oluşturulmuş.'
            ], 400);
        }

        // Check if student has total_fee
        if (!$student->total_fee || $student->total_fee <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Öğrenci toplam ücreti tanımlı değil.'
            ], 400);
        }

        $installmentCount = $request->installment_count;
        $startDate = $request->start_date;
        $amountPerInstallment = $student->total_fee / $installmentCount;

        $installments = [];
        for ($i = 0; $i < $installmentCount; $i++) {
            $termDate = date('Y-m-d', strtotime($startDate . " +{$i} months"));
            
            $installment = Installment::create([
                'student_id' => $student->id,
                'term_date' => $termDate,
                'amount' => round($amountPerInstallment, 2),
                'paid_amount' => 0,
                'status' => 'odenmedi',
                'paid_date' => null,
            ]);

            $installments[] = $installment;
        }

        return response()->json([
            'success' => true,
            'message' => "{$installmentCount} adet taksit başarıyla oluşturuldu.",
            'data' => $installments
        ]);
    }

    /**
     * Make a payment for a specific installment.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function makePayment(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'installment_id' => 'required|integer|exists:installments,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Doğrulama hatası.',
                'errors' => $validator->errors()
            ], 422);
        }

        $installment = Installment::findOrFail($request->installment_id);
        
        // Validate payment amount doesn't exceed remaining amount
        $remainingAmount = $installment->amount - $installment->paid_amount;
        if ($request->amount > $remainingAmount) {
            return response()->json([
                'success' => false,
                'message' => "Ödeme tutarı kalan tutarı ({$remainingAmount} TL) aşamaz."
            ], 400);
        }

        // Update installment
        $newPaidAmount = $installment->paid_amount + $request->amount;
        $installment->paid_amount = $newPaidAmount;

        // Determine status
        if ($newPaidAmount >= $installment->amount) {
            $installment->status = 'odendi';
            $installment->paid_date = now();
        } else {
            $installment->status = 'kismen_odendi';
        }

        $installment->save();

        return response()->json([
            'success' => true,
            'message' => 'Ödeme başarıyla kaydedildi.',
            'data' => $installment
        ]);
    }
}
