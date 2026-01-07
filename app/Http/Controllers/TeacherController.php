<?php

namespace App\Http\Controllers;

use App\Models\TeacherPayment;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class TeacherController extends Controller
{
    /**
     * Öğretmen Listesi ve Yönetim Paneli
     */
    public function index()
    {
        // Sadece 'calisan' rolündeki kullanıcıları öğretmen olarak kabul ediyoruz
        // teacherProfile ile birlikte çekiyoruz
        $teachers = User::where('role', 'calisan')
            ->with(['teacherProfile', 'branches', 'teacherPayments' => function($q) {
                $q->latest()->limit(5);
            }])
            ->get();

        $branches = \App\Models\Branch::active()->get();

        return view('teachers.index', compact('teachers', 'branches'));
    }

    /**
     * Yeni Öğretmen Ekle
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6',
            'email' => 'nullable|email|unique:users', 
            'branch' => 'nullable|string',
            'phone' => 'required|string', // Phone required for password generation
            'base_salary' => 'nullable|numeric|min:0',
            'pay_day' => 'nullable|integer|min:1|max:31',
            'iban' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            // Manual Credentials (User must provide them)
            $username = $request->username;
            $password = $request->password;
            
            // Allow email to be auto-generated if not provided, or required? 
            // User requested manual control remove. So assume basic required logic.
            // But let's keep email generation as fallback if null 
            $email = $request->email;
            if(!$email) {
                $email = $username . '@system.local';
            }

            $user = User::create([
                'name' => $request->name,
                'username' => $username,
                'email' => $email,
                'password' => $password, // 'hashed' cast in User model handles hashing
                'role' => 'calisan', // Öğretmenler çalışan rolündedir
            ]);

            TeacherProfile::create([
                'user_id' => $user->id,
                'branch' => $request->branch,
                'phone' => $request->phone,
                'base_salary' => $request->base_salary ?? 0,
                'pay_day' => $request->pay_day,
                'iban' => $request->iban,
                'plain_password' => $password // Store plain password for display
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Öğretmen başarıyla eklendi.']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Bir hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Öğretmen Bilgilerini Güncelle (Maaş vb.)
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Sadece çalışan rolündeki kullanıcılar güncellenebilir (güvenlik)
        if ($user->role !== 'calisan') {
            return response()->json(['success' => false, 'message' => 'Bu işlem sadece öğretmenler için geçerlidir.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'branch' => 'nullable|string',
            'phone' => 'nullable|string',
            'base_salary' => 'nullable|numeric|min:0',
            'pay_day' => 'nullable|integer|min:1|max:31',
            'iban' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $user->update(['name' => $request->name]);

        $profile = $user->teacherProfile;
        if (!$profile) {
            $profile = new TeacherProfile(['user_id' => $id]);
        }

        $profile->fill([
            'branch' => $request->branch,
            'phone' => $request->phone,
            'base_salary' => $request->base_salary,
            'pay_day' => $request->pay_day,
            'iban' => $request->iban
        ]);
        $profile->save();

        return response()->json(['success' => true, 'message' => 'Öğretmen bilgileri güncellendi.']);
    }

    /**
     * Maaş/Avans Ödemesi Yap
     */
    public function makePayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'type' => 'required|in:salary,advance,bonus',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        TeacherPayment::create([
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'type' => $request->type,
            'description' => $request->description
        ]);

        return response()->json(['success' => true, 'message' => 'Ödeme kaydı oluşturuldu.']);
    }

    /**
     * Öğretmen Ödeme Geçmişini Getir
     */
    public function getPaymentHistory($id)
    {
        $teacher = User::with('teacherProfile')->findOrFail($id);

        if ($teacher->role !== 'calisan') {
            return response()->json(['success' => false, 'message' => 'Geçersiz kullanıcı'], 403);
        }

        $payments = TeacherPayment::where('user_id', $id)
            ->orderBy('payment_date', 'desc')
            ->limit(5) // Son 5 ödeme
            ->get()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'amount' => $payment->amount,
                    'type' => $payment->type,
                    'payment_date' => $payment->payment_date->format('d.m.Y'),
                    'description' => $payment->description
                ];
            });

        return response()->json([
            'success' => true, 
            'teacher' => [
                'name' => $teacher->name,
                'pay_day' => $teacher->teacherProfile->pay_day ?? '-'
            ],
            'payments' => $payments
        ]);
    }

    /**
     * Öğretmen Detayını Getir (Düzenleme için)
     */
    public function show($id)
    {
        $teacher = User::with('teacherProfile')->findOrFail($id);
        
        if ($teacher->role !== 'calisan') {
            return response()->json(['success' => false, 'message' => 'Geçersiz kullanıcı'], 403);
        }

        return response()->json([
            'success' => true,
            'teacher' => [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'username' => $teacher->username,
                'email' => $teacher->email,
                'branch' => $teacher->teacherProfile->branch ?? '',
                'phone' => $teacher->teacherProfile->phone ?? '',
                'base_salary' => $teacher->teacherProfile->base_salary ?? 0,
                'pay_day' => $teacher->teacherProfile->pay_day ?? '',
                'iban' => $teacher->teacherProfile->iban ?? ''
            ]
        ]);
    }
}
