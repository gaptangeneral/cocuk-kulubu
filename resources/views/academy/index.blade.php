
@extends('layouts.app')

@section('title', 'Akademi Yönetimi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 py-6">
    
    <!-- Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl font-bold text-gray-800 truncate">Akademi Yönetimi</h1>
            <p class="text-sm text-gray-500 mt-1">Ders planlarını, kursları ve sınıfları tek bir yerden yönetin.</p>
        </div>
        <div class="flex flex-wrap items-center justify-start md:justify-end gap-3 w-full md:w-auto">
             <button onclick="openModal('classroomModal')" class="hidden group items-center justify-center gap-2 bg-white text-gray-700 border border-gray-200 hover:bg-gray-50 px-4 py-2.5 rounded-xl transition-all duration-200 active:scale-95 text-sm font-medium" id="addClassroomBtn">
                <span>Yeni Sınıf</span>
            </button>
            <a href="{{ route('print.schedule') }}" target="_blank" class="hidden group items-center justify-center gap-2 bg-white text-indigo-700 border border-indigo-200 hover:bg-indigo-50 px-4 py-2.5 rounded-xl transition-all duration-200 active:scale-95 text-sm font-medium" id="printScheduleBtn">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Programı İndir</span>
            </a>
            <button onclick="openModal('courseModal')" class="hidden group items-center justify-center gap-2 bg-white text-gray-700 border border-gray-200 hover:bg-gray-50 px-4 py-2.5 rounded-xl transition-all duration-200 active:scale-95 text-sm font-medium" id="addCourseBtn">
                <span>Yeni Kurs</span>
            </button>
            <button onclick="openModal('sessionModal')" class="group flex items-center justify-center gap-2 bg-primary hover:bg-primaryHover text-white px-5 py-2.5 rounded-xl shadow-lg shadow-primary/30 transition-all duration-200 active:scale-95 text-sm font-semibold" id="addSessionBtn">
                <div class="bg-white/20 p-1 rounded-lg group-hover:bg-white/30 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <span>Yeni Ders Planla</span>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Bugünkü Dersler</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $todaySessionsCount ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-purple-50 flex items-center justify-center text-purple-600 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Aktif Kurslar</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $activeCoursesCount ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Toplam Eğitmen</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $instructorsCount ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="bg-gray-100/50 p-1.5 rounded-2xl flex flex-nowrap md:flex-wrap items-center gap-2 w-full md:w-auto self-start overflow-x-auto">
        <button onclick="switchMainTab('sessions')" id="tab-sessions" class="flex-1 md:flex-none px-6 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 bg-white text-gray-800 shadow-sm shadow-gray-200 whitespace-nowrap">
            Ders Programı
        </button>
        <button onclick="switchMainTab('courses')" id="tab-courses" class="flex-1 md:flex-none px-6 py-2.5 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200 whitespace-nowrap">
            Kurs Yönetimi
        </button>
        <button onclick="switchMainTab('classrooms')" id="tab-classrooms" class="flex-1 md:flex-none px-6 py-2.5 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200 whitespace-nowrap">
            Sınıf Yönetimi
        </button>
    </div>

    <!-- Content Sections -->
    <!-- Sessions -->
    <div id="content-sessions" class="tab-content">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden min-h-[300px]">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50 sticky top-0 z-10">
                <h3 class="font-semibold text-gray-800">Ders Programı</h3>
            </div>
            <div class="p-4 sm:p-6 overflow-x-auto">
                <div id="schedule-container" class="min-w-full">
                    <div class="flex justify-center py-12">
                        <div class="flex items-center gap-2 text-gray-400">
                            <svg class="animate-spin h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Program yükleniyor...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Courses -->
    <div id="content-courses" class="tab-content hidden">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
             <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                <h3 class="font-semibold text-gray-800">Kurs Listesi</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px]">
                    <thead>
                        <tr class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-4">Kurs Adı</th>
                            <th class="px-6 py-4">Yaş Aralığı</th>
                            <th class="px-6 py-4">Kapasite</th>
                            <th class="px-6 py-4">Açıklama</th>
                            <th class="px-6 py-4 text-right">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($courses as $course)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900 align-middle">{{ $course->title }}</td>
                            <td class="px-6 py-4 text-gray-600 align-middle">{{ $course->age_range_min }} - {{ $course->age_range_max }} Yaş</td>
                            <td class="px-6 py-4 text-gray-600 align-middle">{{ $course->capacity }} Kişi</td>
                            <td class="px-6 py-4 text-sm text-gray-500 align-middle max-w-xs break-words">{{ $course->description ?? '-' }}</td>
                            <td class="px-6 py-4 text-right align-middle">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick='editCourse(@json($course))' class="p-2 rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-colors" title="Düzenle">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button onclick="deleteItem('courses', {{ $course->id }})" class="p-2 rounded-full text-red-400 hover:bg-red-50 hover:text-red-600 transition-colors" title="Sil">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">Kayıtlı kurs bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Classrooms -->
    <div id="content-classrooms" class="tab-content hidden">
         <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
             <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                <h3 class="font-semibold text-gray-800">Sınıf Listesi</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px]">
                    <thead>
                        <tr class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-4">Sınıf Adı</th>
                            <th class="px-6 py-4">Kapasite</th>
                            <th class="px-6 py-4 text-right">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($classrooms as $room)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900 align-middle">{{ $room->name }}</td>
                            <td class="px-6 py-4 text-gray-600 align-middle">{{ $room->capacity }} Kişi</td>
                            <td class="px-6 py-4 text-right align-middle">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick='editClassroom(@json($room))' class="p-2 rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-colors" title="Düzenle">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button onclick="deleteItem('classrooms', {{ $room->id }})" class="p-2 rounded-full text-red-400 hover:bg-red-50 hover:text-red-600 transition-colors" title="Sil">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-500">Kayıtlı sınıf bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Course -->
<div id="courseModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal('courseModal')"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg w-full">
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white z-10">
                    <h3 class="text-xl font-bold text-gray-900" id="courseModalTitle">Yeni Kurs Ekle</h3>
                    <button type="button" onclick="closeModal('courseModal')" class="text-gray-400 hover:text-gray-500 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form id="courseForm" onsubmit="submitCourse(event)">
                    @csrf
                    <input type="hidden" name="id" id="courseId">
                    <div class="px-6 py-6 space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kurs Adı <span class="text-red-500">*</span></label>
                            <input type="text" name="title" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Branş</label>
                            <select name="branch_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none appearance-none">
                                <option value="">Genel (Branşsız)</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Min. Yaş <span class="text-red-500">*</span></label>
                                <input type="number" name="age_range_min" required min="0" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Max. Yaş <span class="text-red-500">*</span></label>
                                <input type="number" name="age_range_max" required min="0" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kapasite <span class="text-red-500">*</span></label>
                            <input type="number" name="capacity" required min="1" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Açıklama</label>
                            <textarea name="description" rows="3" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all resize-none outline-none"></textarea>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 rounded-b-3xl border-t border-gray-100">
                        <button type="button" onclick="closeModal('courseModal')" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors">İptal</button>
                        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primaryHover text-white font-medium rounded-xl shadow-md shadow-indigo-200 transition-colors">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Classroom -->
<div id="classroomModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal('classroomModal')"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg w-full">
                 <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white z-10">
                    <h3 class="text-xl font-bold text-gray-900" id="classroomModalTitle">Yeni Sınıf Ekle</h3>
                    <button type="button" onclick="closeModal('classroomModal')" class="text-gray-400 hover:text-gray-500 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form id="classroomForm" onsubmit="submitClassroom(event)">
                    @csrf
                    <input type="hidden" name="id" id="classroomId">
                    <div class="px-6 py-6 space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Sınıf Adı <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none" placeholder="Örn: Derslik 101">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kapasite <span class="text-red-500">*</span></label>
                            <input type="number" name="capacity" required min="1" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none">
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 rounded-b-3xl border-t border-gray-100">
                        <button type="button" onclick="closeModal('classroomModal')" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors">İptal</button>
                        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primaryHover text-white font-medium rounded-xl shadow-md shadow-indigo-200 transition-colors">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Session -->
<div id="sessionModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal('sessionModal')"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg w-full">
                 <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white z-10">
                    <h3 class="text-xl font-bold text-gray-900" id="sessionModalTitle">Yeni Ders Programı Ekle</h3>
                    <button type="button" onclick="closeModal('sessionModal')" class="text-gray-400 hover:text-gray-500 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form id="sessionForm" onsubmit="submitSession(event)">
                    @csrf
                    <div class="px-6 py-6 space-y-5 max-h-[70vh] overflow-y-auto">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Kurs <span class="text-red-500">*</span></label>
                            <select name="course_id" id="sessionCourseId" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none appearance-none">
                                <option value="">Seçiniz</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Gün <span class="text-red-500">*</span></label>
                            <select name="day_of_week" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none appearance-none">
                                <option value="">Seçiniz</option>
                                <option value="pazartesi">Pazartesi</option>
                                <option value="sali">Salı</option>
                                <option value="carsamba">Çarşamba</option>
                                <option value="persembe">Perşembe</option>
                                <option value="cuma">Cuma</option>
                                <option value="cumartesi">Cumartesi</option>
                                <option value="pazar">Pazar</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Başlangıç <span class="text-red-500">*</span></label>
                                <input type="time" name="start_time" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Bitiş <span class="text-red-500">*</span></label>
                                <input type="time" name="end_time" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Sınıf <span class="text-red-500">*</span></label>
                            <select name="classroom_id" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none appearance-none">
                                <option value="">Seçiniz</option>
                                @foreach($classrooms as $room)
                                    <option value="{{ $room->id }}">{{ $room->name }} (Kap: {{ $room->capacity }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Eğitmen <span class="text-red-500">*</span></label>
                            <select name="instructor_id" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none appearance-none">
                                <option value="">Seçiniz</option>
                                @foreach(\App\Models\User::where('role', 'calisan')->get() as $instructor)
                                    <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                         <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Başlangıç Tarihi</label>
                                <input type="date" name="effective_from" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Bitiş Tarihi</label>
                                <input type="date" name="effective_until" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none">
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 rounded-b-3xl border-t border-gray-100 sticky bottom-0 z-20">
                        <button type="button" onclick="closeModal('sessionModal')" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors">İptal</button>
                        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primaryHover text-white font-medium rounded-xl shadow-md shadow-indigo-200 transition-colors">Oluştur</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Tab Logic
    function switchMainTab(tab) {
        // Headers
        ['sessions', 'courses', 'classrooms'].forEach(t => {
            const btn = document.getElementById(`tab-${t}`);
            const content = document.getElementById(`content-${t}`);
            
            if(t === tab) {
                // Active State
                btn.classList.add('bg-white', 'text-gray-800', 'shadow-sm', 'shadow-gray-200');
                btn.classList.remove('text-gray-500', 'hover:bg-white/50');
                content.classList.remove('hidden');
            } else {
                // Inactive State
                btn.classList.remove('bg-white', 'text-gray-800', 'shadow-sm', 'shadow-gray-200');
                btn.classList.add('text-gray-500', 'hover:bg-white/50');
                content.classList.add('hidden');
            }
        });

        // Action Buttons
        const addSessionBtn = document.getElementById('addSessionBtn');
        const addCourseBtn = document.getElementById('addCourseBtn');
        const addClassroomBtn = document.getElementById('addClassroomBtn');

        if(tab === 'sessions') {
            addSessionBtn.classList.remove('hidden');
            addSessionBtn.classList.add('flex');
            addCourseBtn.classList.add('hidden');
            addCourseBtn.classList.remove('flex');
            addClassroomBtn.classList.add('hidden');
            addClassroomBtn.classList.remove('flex');
        } else if(tab === 'courses') {
            addSessionBtn.classList.add('hidden');
            addSessionBtn.classList.remove('flex');
            addCourseBtn.classList.remove('hidden');
            addCourseBtn.classList.add('flex');
            addClassroomBtn.classList.add('hidden');
            addClassroomBtn.classList.remove('flex');
        } else {
            addSessionBtn.classList.add('hidden');
            addSessionBtn.classList.remove('flex');
            addCourseBtn.classList.add('hidden');
            addCourseBtn.classList.remove('flex');
            addClassroomBtn.classList.remove('hidden');
            addClassroomBtn.classList.add('flex');
        }

        const printBtn = document.getElementById('printScheduleBtn');
        if (tab === 'sessions') {
            printBtn.classList.remove('hidden');
            printBtn.classList.add('flex');
        } else {
            printBtn.classList.add('hidden');
            printBtn.classList.remove('flex');
        }
    }

    // Modal Logic
    function openModal(id) {
        if(id === 'courseModal') {
            document.getElementById('courseForm').reset();
            document.getElementById('courseId').value = '';
            document.getElementById('courseModalTitle').innerText = 'Yeni Kurs Ekle';
        } else if (id === 'classroomModal') {
            document.getElementById('classroomForm').reset();
            document.getElementById('classroomId').value = '';
            document.getElementById('classroomModalTitle').innerText = 'Yeni Sınıf Ekle';
        } else if (id === 'sessionModal') {
            document.getElementById('sessionForm').reset();
        }
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
         document.getElementById(id).classList.add('hidden');
    }

    // CRUD Logic
    async function submitCourse(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        const id = document.getElementById('courseId').value;
        const url = id ? `/academy/courses/${id}` : '/academy/courses';
        
        if(id) formData.append('_method', 'PUT');

        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const result = await response.json();
            if(result.success) {
                alert(result.message);
                location.reload();
            } else {
                let msg = 'Hata: ' + (result.message || 'Bilinmeyen hata');
                if (result.errors) {
                     msg += '\n' + Object.values(result.errors).flat().join('\n');
                }
                alert(msg);
            }
        } catch(e) {
            console.error(e);
            alert('İşlem başarısız.');
        }
    }

    async function submitClassroom(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        const id = document.getElementById('classroomId').value;
        const url = id ? `/academy/classrooms/${id}` : '/academy/classrooms';
        
        if(id) formData.append('_method', 'PUT');

        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const result = await response.json();
            if(result.success) {
                alert(result.message);
                location.reload();
            } else {
                alert(JSON.stringify(result.errors));
            }
        } catch(e) {
            console.error(e);
            alert('İşlem başarısız.');
        }
    }

    function editCourse(course) {
        document.getElementById('courseId').value = course.id;
        document.querySelector('[name="title"]').value = course.title;
        document.querySelector('[name="age_range_min"]').value = course.age_range_min;
        document.querySelector('[name="age_range_max"]').value = course.age_range_max;
        document.querySelector('[name="capacity"]').value = course.capacity;
        document.querySelector('[name="description"]').value = course.description || '';
        document.querySelector('[name="branch_id"]').value = course.branch_id || '';
        document.getElementById('courseModalTitle').innerText = 'Kurs Düzenle';
        document.getElementById('courseModal').classList.remove('hidden');
    }

    function editClassroom(room) {
        document.getElementById('classroomId').value = room.id;
        document.querySelector('[name="name"]').value = room.name;
        document.querySelector('[name="capacity"]').value = room.capacity;
        document.getElementById('classroomModalTitle').innerText = 'Sınıf Düzenle';
        document.getElementById('classroomModal').classList.remove('hidden');
    }

    async function deleteItem(type, id) {
        if(!confirm('Bu kaydı silmek istediğinize emin misiniz?')) return;

        try {
            const response = await fetch(`/academy/${type}/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ _method: 'DELETE' })
            });
             const result = await response.json();
            if(result.success) {
                alert(result.message);
                location.reload();
            } else {
                 alert('Silme başarısız.');
            }
        } catch(e) {
            console.error(e);
            alert('Hata oluştu.');
        }
    }

    // Load Schedule on Page Load
    document.addEventListener('DOMContentLoaded', () => {
        fetchSchedule();
    });

    async function fetchSchedule() {
        const container = document.getElementById('schedule-container');
        
        try {
            const response = await fetch('/api/courses/schedule');
            const data = await response.json();
            
            let html = '<div class="space-y-4">';
            const daysMap = {
                'pazartesi': 'Pazartesi',
                'sali': 'Salı',
                'carsamba': 'Çarşamba',
                'persembe': 'Perşembe',
                'cuma': 'Cuma',
                'cumartesi': 'Cumartesi',
                'pazar': 'Pazar'
            };

            let hasData = false;

            for (const [key, label] of Object.entries(daysMap)) {
                if (data[key] && data[key].length > 0) {
                    hasData = true;
                    html += `
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                            <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                                    <h4 class="font-bold text-gray-800 text-sm sm:text-base">${label}</h4>
                                </div>
                                <span class="text-xs text-gray-500 font-medium bg-white px-2 py-1 rounded-full border border-gray-200 shadow-sm">${data[key].length} Ders</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left border-collapse">
                                    <tbody class="divide-y divide-gray-100">
                    `;
                    
                    data[key].forEach(session => {
                        html += `
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="px-4 py-3 w-28 sm:w-32 whitespace-nowrap align-middle">
                                    <div class="flex flex-col">
                                        <span class="font-bold text-gray-800 text-base">${session.start_time}</span>
                                        <span class="text-xs text-gray-400 font-medium">${session.end_time}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-middle min-w-[200px]">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-orange-50 flex items-center justify-center text-orange-600 font-bold text-xs shrink-0">
                                            ${(session.course_title || 'KU').substring(0,2).toUpperCase()}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-semibold text-gray-900 truncate" title="${session.course_title}">${session.course_title}</div>
                                            <div class="text-xs text-gray-500 truncate">${session.branch_name || ''}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-middle hidden sm:table-cell min-w-[150px]">
                                    <div class="flex items-center gap-2 text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="truncate">${session.instructor_name}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-middle hidden sm:table-cell min-w-[120px]">
                                    <div class="flex items-center gap-2 text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                        </svg>
                                        <span class="truncate">${session.classroom_name}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right align-middle w-16">
                                    <button class="text-gray-400 hover:text-red-500 transition-colors p-2 rounded-lg hover:bg-red-50 opacity-100 sm:opacity-0 sm:group-hover:opacity-100" title="Dersi İptal Et/Sil" onclick="deleteSchedule(${session.id})">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });

                    html += `
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;
                }
            }

            if (!hasData) {
                html += `
                    <div class="flex flex-col items-center justify-center py-16 text-center px-4">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4 border border-gray-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Program Boş</h3>
                        <p class="text-gray-500 max-w-sm mt-2 text-sm">Henüz haftalık ders programı oluşturulmamış. "Yeni Ders Planla" butonu ile başlayın.</p>
                    </div>
                `;
            }

            html += '</div>';
            container.innerHTML = html;

        } catch (e) {
            console.error(e);
            container.innerHTML = '<div class="text-center py-12 text-red-500 bg-red-50 rounded-xl border border-red-100">Program yüklenirken bir hata oluştu.</div>';
        }
    }

    async function submitSession(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        const courseId = formData.get('course_id'); 
        
        if (!courseId) {
            alert('Lütfen bir kurs seçiniz.');
            return;
        }

        try {
            const response = await fetch(`/api/courses/${courseId}/schedule`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Ders programı eklendi!');
                closeModal('sessionModal');
                fetchSchedule();
            } else {
                let msg = 'Hata: ' + (result.message || 'Bilinmeyen hata');
                if (result.errors) {
                    msg += '\n' + Object.values(result.errors).flat().join('\n');
                }
                alert(msg);
            }
        } catch(e) {
            console.error(e);
            alert('Bir hata oluştu.');
        }
    }
    
    async function deleteSchedule(id) {
         if(!confirm('Bu ders planını silmek istediğinize emin misiniz?')) return;
         
         try {
             const response = await fetch(`/api/schedules/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
             });
             
             const result = await response.json();
             if(result.success) {
                 fetchSchedule();
             } else {
                 alert('Silme başarısız: ' + (result.message || ''));
             }
         } catch(e) {
             console.error(e);
             alert('Hata oluştu.');
         }
    }
</script>
