<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Course;
use App\Models\Observation;
use App\Models\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AcademicController extends Controller
{
    /**
     * Oturumları (Dersleri) Listele
     */
    public function index()
    {
        // İstatistikler (Mock veya Gerçek Data)
        $todaySessionsCount = Session::whereDate('start_time', today())->count();
        $activeCoursesCount = Course::count(); // Aktif kurs mantığı eklenebilir
        $instructorsCount = \App\Models\User::where('role', 'calisan')->count(); // Basit varsayım

        // Oturumları Getir
        $sessions = Session::with(['course', 'instructor', 'classroom'])
            ->orderBy('start_time', 'desc')
            ->get();

        $courses = Course::all();
        $classrooms = Classroom::all();
        $branches = \App\Models\Branch::active()->get();

        return view('academy.index', compact('sessions', 'courses', 'classrooms', 'branches', 'todaySessionsCount', 'activeCoursesCount', 'instructorsCount'));
    }

    /**
     * Yemek Menüsü Sayfası
     */
    public function meals()
    {
        return view('academy.meals.index');
    }

    /**
     * Sınıf Oluştur
     */
    public function storeClassroom(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        Classroom::create($request->only('name', 'capacity'));
        return response()->json(['success' => true, 'message' => 'Sınıf oluşturuldu.']);
    }

    /**
     * Sınıf Güncelle
     */
    public function updateClassroom(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $classroom = Classroom::findOrFail($id);
        $classroom->update($request->only('name', 'capacity'));
        return response()->json(['success' => true, 'message' => 'Sınıf güncellendi.']);
    }

    /**
     * Sınıf Sil
     */
    public function deleteClassroom($id)
    {
        Classroom::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Sınıf silindi.']);
    }

    /**
     * Kurs Oluştur
     */
    public function storeCourse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'age_range_min' => 'required|integer|min:0',
            'age_range_max' => 'required|integer|gte:age_range_min',
            'capacity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        Course::create($request->all());
        return response()->json(['success' => true, 'message' => 'Kurs oluşturuldu.']);
    }

    /**
     * Kurs Güncelle
     */
    public function updateCourse(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'age_range_min' => 'required|integer|min:0',
            'age_range_max' => 'required|integer|gte:age_range_min',
            'capacity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $course = Course::findOrFail($id);
        $course->update($request->all());
        return response()->json(['success' => true, 'message' => 'Kurs güncellendi.']);
    }

    /**
     * Kurs Sil
     */
    public function deleteCourse($id)
    {
        Course::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Kurs silindi.']);
    }

    /**
     * Yeni Ders Oturumu Oluştur (Çakışma Kontrollü)
     */
    public function storeSession(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'instructor_id' => 'required|exists:users,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
        ], [
            'required' => ':attribute alanı zorunludur.',
            'exists' => 'Seçilen :attribute geçersiz.',
            'after' => ':attribute, şimdiki zamandan veya başlangıçtan sonra olmalıdır.'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $start = $request->start_time;
        $end = $request->end_time;

        // 0. Branş Uyumu Kontrolü (Hard Constraint)
        $course = Course::with('branch')->findOrFail($request->course_id);
        if ($course->branch_id) {
            $instructor = \App\Models\User::with('branches')->find($request->instructor_id);
            $hasBranch = $instructor->branches()->where('branches.id', $course->branch_id)->exists();
            
            if (!$hasBranch) {
                $branchName = $course->branch ? $course->branch->name : 'Bilinmeyen';
                 return response()->json(['success' => false, 'message' => "Hata: Seçilen eğitmen bu kursun branşına ({$branchName}) sahip değil."], 422);
            }
        }

        // 1. Eğitmen Çakışma Kontrolü
        $instructorConflict = Session::where('instructor_id', $request->instructor_id)
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('start_time', [$start, $end])
                      ->orWhereBetween('end_time', [$start, $end])
                      ->orWhere(function ($q) use ($start, $end) {
                          $q->where('start_time', '<=', $start)
                            ->where('end_time', '>=', $end);
                      });
            })->exists();

        if ($instructorConflict) {
            return response()->json(['success' => false, 'message' => 'Hata: Eğitmenin bu saat aralığında başka bir dersi var.'], 409);
        }

        // 2. Sınıf Çakışma Kontrolü
        $classroomConflict = Session::where('classroom_id', $request->classroom_id)
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('start_time', [$start, $end])
                      ->orWhereBetween('end_time', [$start, $end])
                      ->orWhere(function ($q) use ($start, $end) {
                          $q->where('start_time', '<=', $start)
                            ->where('end_time', '>=', $end);
                      });
            })->exists();

        if ($classroomConflict) {
            return response()->json(['success' => false, 'message' => 'Hata: Bu sınıf belirtilen saatlerde dolu.'], 409);
        }

        $session = Session::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Ders oturumu başarıyla oluşturuldu.',
            'data' => $session
        ], 201);
    }

    /**
     * Gözlem ve Not Ekleme
     */
    public function storeObservation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'session_id' => 'required|exists:sessions,id',
            'student_id' => 'required|exists:students,id',
            'competency_id' => 'nullable|exists:competencies,id',
            'rating' => 'nullable|integer|min:1|max:5',
            'media_files.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:10240', // 10MB max
            'private_note' => 'nullable|string',
            'public_note' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $mediaUrls = [];
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $path = $file->store('observations', 'public');
                $mediaUrls[] = $path;
            }
        }

        $observation = Observation::create([
            'session_id' => $request->session_id,
            'student_id' => $request->student_id,
            'competency_id' => $request->competency_id,
            'rating' => $request->rating,
            'media_urls' => $mediaUrls, // Cast to array in Model handles JSON encoding
            'private_note' => $request->private_note,
            'public_note' => $request->public_note,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Gözlem başarıyla kaydedildi.',
            'data' => $observation
        ], 201);
    }
}
