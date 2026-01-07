

<?php $__env->startSection('title', 'Öğrenci Listesi'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-6">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Öğrenci Yönetimi</h1>
            <p class="text-sm text-gray-500 mt-1">Tüm öğrencileri görüntüleyin ve finansal durumlarını takip edin.</p>
        </div>
        <div class="flex gap-3">
            <a href="<?php echo e(route('print.students')); ?>" target="_blank" class="flex items-center justify-center gap-2 bg-white text-gray-700 hover:bg-gray-50 border border-gray-200 px-5 py-2.5 rounded-xl transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="font-semibold">Listeyi İndir</span>
            </a>
            <!-- Excel Operations Dropdown -->
            <div class="relative">
                <button onclick="toggleExcelMenu()" id="excelMenuButton" class="flex items-center justify-center gap-2 bg-green-700 hover:bg-green-800 text-white px-5 py-2.5 rounded-xl shadow-lg shadow-green-900/20 transition-all duration-200" style="background-color: #1D6F42;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm1.8 18H8.2v-2h7.6v2zm0-4H8.2v-2h7.6v2zm0-4H8.2v-2h7.6v2zM13 9V3.5L18.5 9H13z"/>
                    </svg>
                    <span class="font-semibold">Excel İşlemleri</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div id="excelMenuDropdown" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 hidden z-50">
                    <div class="py-1">
                        <a href="<?php echo e(route('students.excel.template')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Şablon İndir
                        </a>
                        <button onclick="openExcelImportModal(); toggleExcelMenu()" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            Excel'den Aktar
                        </button>
                        <div class="border-t border-gray-100 my-1"></div>
                        <a href="<?php echo e(route('students.excel.export')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Tümünü Dışa Aktar
                        </a>
                    </div>
                </div>
            </div>

            <button onclick="openStudentModal()" class="group flex items-center justify-center gap-2 bg-primary hover:bg-primaryHover text-white px-5 py-2.5 rounded-xl shadow-lg shadow-primary/30 transition-all duration-200 active:scale-95">
                <div class="bg-white/20 p-1 rounded-lg group-hover:bg-white/30 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <span class="font-semibold">Yeni Öğrenci Ekle</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Toplam Öğrenci</p>
                    <p id="totalStudents" class="text-2xl font-bold text-gray-800 mt-1">0</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Aktif Kayıt</p>
                    <p id="activeStudents" class="text-2xl font-bold text-success">0</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-green-50 flex items-center justify-center text-success">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Pasif / Ayrılan</p>
                    <p id="inactiveStudents" class="text-2xl font-bold text-danger">0</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center text-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Anlaşılan Tutar</p>
                    <p id="totalFees" class="text-2xl font-bold text-primary">₺0</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
        <div class="flex flex-col md:flex-row gap-4 items-center">
            <div class="relative flex-1 w-full">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="text" id="searchInput" placeholder="Öğrenci adı, TC no veya veli adı ile arayın..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:bg-white transition-all text-sm">
            </div>
            <div class="flex gap-2 w-full md:w-auto">
                <button onclick="refreshStudents()" class="flex-1 md:flex-none flex items-center justify-center gap-2 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition-colors text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Yenile
                </button>
                <button onclick="bulkDelete()" class="flex-1 md:flex-none flex items-center justify-center gap-2 px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl transition-colors text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Seçilenleri Sil
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-left w-10">
                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Öğrenci Bilgileri</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Sınıf / Okul</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Veli İletişim</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Ücret</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Durum</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">İşlemler</th>
                    </tr>
                </thead>
                <tbody id="studentsTableBody" class="divide-y divide-gray-50">
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary mb-2"></div>
                                <span class="text-sm text-gray-500">Veriler yükleniyor...</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div id="emptyState" class="hidden flex flex-col items-center justify-center py-12 px-4">
            <div class="bg-gray-50 rounded-full p-6 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900">Henüz Öğrenci Yok</h3>
            <p class="text-gray-500 text-sm mt-1 mb-6 text-center max-w-xs">Sisteme kayıtlı öğrenci bulunmuyor. Yeni bir öğrenci ekleyerek başlayabilirsiniz.</p>
            <button onclick="openStudentModal()" class="text-sm font-medium text-primary hover:underline">Yeni Öğrenci Ekle</button>
        </div>
    </div>
</div>

<div id="studentModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 transition-opacity" onclick="closeStudentModal()"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl">
                
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900" id="modalTitle">Yeni Öğrenci Ekle</h3>
                        <p class="text-sm text-gray-500">Gerekli alanları doldurarak kaydedin.</p>
                    </div>
                    <button type="button" onclick="closeStudentModal()" class="text-gray-400 hover:text-gray-500 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="studentForm" onsubmit="handleSubmit(event)">
                    <!-- Tab Navigation -->
                    <div class="px-6 pt-5 pb-0 border-b border-gray-100 flex gap-4">
                        <button type="button" onclick="switchTab('info')" id="tab-btn-info" class="pb-3 border-b-2 font-medium text-sm transition-colors text-primary border-primary">
                            Öğrenci Bilgileri
                        </button>
                        <button type="button" onclick="switchTab('plan')" id="tab-btn-plan" class="pb-3 border-b-2 font-medium text-sm transition-colors text-gray-400 border-transparent hover:text-gray-600">
                            Ödeme Planı
                        </button>
                    </div>

                    <div class="px-6 py-6 space-y-6 max-h-[70vh] overflow-y-auto custom-scrollbar">
                        <input type="hidden" id="studentId" name="id">

                        <!-- Tab 1: Öğrenci Bilgileri -->
                        <div id="tab-content-info" class="space-y-6">
                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Kişisel Bilgiler</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">TC Kimlik No <span class="text-red-500">*</span></label>
                                        <input type="text" id="tc_no" name="tc_no" maxlength="11" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all" required>
                                        <p id="tc_no_error" class="text-red-500 text-xs mt-1 hidden"></p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Ad Soyad <span class="text-red-500">*</span></label>
                                        <input type="text" id="full_name" name="full_name" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Doğum Tarihi <span class="text-red-500">*</span></label>
                                        <input type="date" id="birth_date" name="birth_date" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Durum</label>
                                        <select id="status" name="status" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                            <option value="1">Aktif</option>
                                            <option value="0">Pasif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr class="border-gray-100">

                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Okul Bilgileri</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Okul Adı</label>
                                        <input type="text" id="school_name" name="school_name" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Sınıf <span class="text-red-500">*</span></label>
                                        <select id="grade_level" name="grade_level" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all" required>
                                            <option value="">Seçiniz</option>
                                            <?php $__currentLoopData = ['1. Sınıf', '2. Sınıf', '3. Sınıf', '4. Sınıf', '5. Sınıf', '6. Sınıf', '7. Sınıf', '8. Sınıf', '9. Sınıf', '10. Sınıf', '11. Sınıf', '12. Sınıf', 'Mezun']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($grade); ?>"><?php echo e($grade); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr class="border-gray-100">

                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Veli İletişim</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Veli Adı <span class="text-red-500">*</span></label>
                                        <input type="text" id="parent_name" name="parent_name" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Telefon <span class="text-red-500">*</span></label>
                                        <input type="tel" id="parent_phone" name="parent_phone" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all" required>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Adres</label>
                                        <textarea id="address" name="address" rows="2" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all resize-none"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 2: Ödeme Planı -->
                        <div id="tab-content-plan" class="hidden space-y-6">
                            <div class="bg-indigo-50/50 p-5 rounded-2xl border border-indigo-100">
                                <h4 class="text-xs font-bold text-primary uppercase tracking-wider mb-4 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Ödeme Yapılandırması
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Toplam Ücret (₺) <span class="text-red-500">*</span></label>
                                        <input type="number" id="total_fee" name="total_fee" step="0.01" class="w-full px-4 py-2.5 bg-white border border-indigo-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Peşinat (₺)</label>
                                        <input type="number" id="down_payment" name="down_payment" step="0.01" value="0" class="w-full px-4 py-2.5 bg-white border border-indigo-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Ödeme Yöntemi</label>
                                        <select id="payment_method" name="payment_method" class="w-full px-4 py-2.5 bg-white border border-indigo-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                            <option value="pesin">Peşin</option>
                                            <option value="taksitli">Taksitli</option>
                                        </select>
                                    </div>
                                    <div id="installmentCountContainer" class="hidden col-span-1 md:col-span-2">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Taksit Sayısı</label>
                                                <input type="number" id="installment_count" name="installment_count" min="1" max="24" value="12" class="w-full px-4 py-2.5 bg-white border border-indigo-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1.5">İlk Taksit Tarihi</label>
                                                <input type="date" id="first_payment_date" name="first_payment_date" class="w-full px-4 py-2.5 bg-white border border-indigo-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 rounded-b-3xl">
                        <button type="button" onclick="closeStudentModal()" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors">İptal</button>
                        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primaryHover text-white font-medium rounded-xl shadow-md shadow-indigo-200 transition-colors">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="paymentModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 transition-opacity" onclick="closePaymentModal()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl">
                
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Ödeme Detayları</h3>
                        <p id="paymentStudentName" class="text-sm text-primary font-medium mt-0.5">Öğrenci Adı</p>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" onclick="resetPaymentPlan()" class="px-3 py-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium rounded-lg transition-colors">
                            Planı Sıfırla
                        </button>
                        <button type="button" onclick="closePaymentModal()" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <div class="bg-indigo-50 rounded-2xl p-6 border border-indigo-100 mb-8">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center divide-y md:divide-y-0 md:divide-x divide-indigo-200">
                            <div class="p-2">
                                <p class="text-xs text-indigo-500 font-bold uppercase tracking-wider mb-1">Öğrenci</p>
                                <p id="summaryStudentName" class="font-extrabold text-lg text-gray-900 truncate">-</p>
                            </div>
                            <div class="p-2">
                                <p class="text-xs text-indigo-500 font-bold uppercase tracking-wider mb-1">Toplam Borç</p>
                                <p id="summaryTotalAmount" class="font-extrabold text-lg text-gray-900">₺0.00</p>
                            </div>
                            <div class="p-2">
                                <p class="text-xs text-indigo-500 font-bold uppercase tracking-wider mb-1">Ödenen</p>
                                <p id="summaryPaidAmount" class="font-extrabold text-lg text-green-600">₺0.00</p>
                            </div>
                            <div class="p-2">
                                <p class="text-xs text-indigo-500 font-bold uppercase tracking-wider mb-1">Kalan</p>
                                <p id="summaryRemainingAmount" class="font-extrabold text-lg text-red-600">₺0.00</p>
                            </div>
                        </div>
                    </div>

                    <div id="generateInstallmentsSection" class="hidden bg-gray-50 rounded-2xl p-6 border border-gray-100 mb-6">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            <h4 class="font-bold text-gray-800">Taksit Planı Oluştur</h4>
                        </div>
                        <form onsubmit="generateInstallments(event)" class="flex flex-col md:flex-row gap-4 items-end">
                            <div class="w-full">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Taksit Sayısı</label>
                                <input type="number" name="installmentCount" value="12" min="1" max="24" class="w-full px-4 py-2 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20" required>
                            </div>
                            <div class="w-full">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Başlangıç Tarihi</label>
                                <input type="date" name="startDate" id="startDate" class="w-full px-4 py-2 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20" required>
                            </div>
                            <button type="submit" class="w-full md:w-auto px-6 py-2 bg-primary hover:bg-primaryHover text-white font-medium rounded-xl transition-colors">Oluştur</button>
                        </form>
                    </div>

                    <div id="installmentsContainer" class="hidden">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            Ödeme Planı Detayı
                        </h4>
                        <div class="overflow-hidden rounded-xl border border-gray-100">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">No</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Vade</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Tutar</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Ödenen</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Kalan</th>
                                        <th class="px-4 py-3 text-center font-semibold text-gray-600">Durum</th>
                                        <th class="px-4 py-3 text-right font-semibold text-gray-600">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody id="installmentsTableBody" class="divide-y divide-gray-50"></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="noInstallmentsMessage" class="text-center py-10 hidden">
                        <p class="text-gray-400">Henüz bir ödeme planı oluşturulmamış.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="paymentFormModal" class="fixed inset-0 z-[60] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closePaymentFormModal()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all w-full max-w-sm">
                <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Ödeme Al</h3>
                    <button onclick="closePaymentFormModal()" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                <form onsubmit="makePayment(event)" class="p-6">
                    <input type="hidden" id="paymentInstallmentId">
                    <input type="hidden" id="paymentStudentId">
                    
                    <div class="text-center mb-6">
                        <p class="text-sm text-gray-500 mb-1">Kalan Borç</p>
                        <p id="paymentRemainingAmount" class="text-3xl font-bold text-primary">₺0.00</p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahsil Edilecek Tutar</label>
                        <input type="number" id="paymentAmount" step="0.01" min="0" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white text-lg font-semibold" required>
                    </div>

                    <button type="submit" class="w-full py-3 bg-success hover:bg-green-600 text-white font-bold rounded-xl shadow-lg shadow-green-200 transition-all">Ödemeyi Onayla</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables
let currentStudentId = null;
let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    fetchStudents();
    setupSearch();
    setupPaymentMethodToggle();
});

// Setup payment method toggle to show/hide installment count
function setupPaymentMethodToggle() {
    const paymentMethodSelect = document.getElementById('payment_method');
    const installmentCountContainer = document.getElementById('installmentCountContainer');
    
    if (paymentMethodSelect && installmentCountContainer) {
        paymentMethodSelect.addEventListener('change', function() {
            if (this.value === 'taksitli') {
                installmentCountContainer.classList.remove('hidden');
            } else {
                installmentCountContainer.classList.add('hidden');
                document.getElementById('installment_count').value = '';
            }
        });
    }
}

// Setup search with debounce
function setupSearch() {
    const searchInput = document.getElementById('searchInput');
    let debounceTimer;

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            const searchTerm = searchInput.value.trim();
            fetchStudents(searchTerm);
        }, 300);
    });
}

// Fetch students from API
async function fetchStudents(searchTerm = '') {
    const tableBody = document.getElementById('studentsTableBody');
    const emptyState = document.getElementById('emptyState');
    const selectAllCheckbox = document.getElementById('selectAll');

    try {
        let url = '/students/fetch';
        if (searchTerm) {
            url += '?search=' + encodeURIComponent(searchTerm);
        }

        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const result = await response.json();

        if (result.success && result.data) {
            const students = result.data;
            
            // Update stats
            updateStats(students);
            
            // Reset select all checkbox
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = false;
            }

            if (students.length === 0) {
                tableBody.innerHTML = '';
                tableBody.parentElement.parentElement.classList.add('hidden'); // Tabloyu gizle
                emptyState.classList.remove('hidden');
                return;
            }

            tableBody.parentElement.parentElement.classList.remove('hidden'); // Tabloyu göster
            emptyState.classList.add('hidden');
            renderStudentsTable(students);
        } else {
            throw new Error('Veri alınamadı');
        }
    } catch (error) {
        console.error('Fetch error:', error);
        tableBody.innerHTML = `<tr><td colspan="7" class="px-6 py-12 text-center text-red-500">Veriler yüklenirken bir hata oluştu.</td></tr>`;
    }
}

// Render students table
function renderStudentsTable(students) {
    const tableBody = document.getElementById('studentsTableBody');
    
    let html = '';
    students.forEach(function(student) {
        const statusBadge = student.status 
            ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>'
            : '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Pasif</span>';

        html += `
            <tr class="hover:bg-gray-50 transition-colors group">
                <td class="px-6 py-4">
                    <input type="checkbox" class="student-checkbox w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary" value="${student.id}">
                </td>
                <td class="px-6 py-4">
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-gray-900">${student.full_name || '-'}</span>
                        <span class="text-xs text-gray-500 font-mono mt-0.5">${student.tc_no || '-'}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-700">${student.grade_level || '-'}</span>
                        <span class="text-xs text-gray-400">${student.school_name || 'Okul Belirtilmedi'}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-700">${student.parent_name || '-'}</span>
                        <span class="text-xs text-gray-400">${student.parent_phone || '-'}</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="text-sm font-bold text-primary">₺${parseFloat(student.total_fee || 0).toFixed(2)}</span>
                </td>
                <td class="px-6 py-4">
                    ${statusBadge}
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button onclick="openPaymentModal(${student.id}, '${student.full_name}')" class="w-8 h-8 rounded-lg bg-green-50 text-green-600 hover:bg-green-100 flex items-center justify-center transition-colors" title="Ödemeler">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </button>
                        <button onclick="editStudent(${student.id})" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors" title="Düzenle">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </button>
                        <button onclick="showCredentials(${student.id}, '${student.parent?.username || '-'}', '${student.parent_phone}')" class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 flex items-center justify-center transition-colors" title="Giriş Bilgileri">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        </button>
                        <button onclick="deleteStudent(${student.id})" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors" title="Sil">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    
    tableBody.innerHTML = html;
}

// Update statistics
function updateStats(students) {
    const totalStudents = students.length;
    const activeStudents = students.filter(function(s) { return s.status; }).length;
    const inactiveStudents = totalStudents - activeStudents;
    const totalFees = students.reduce(function(sum, s) { return sum + parseFloat(s.total_fee || 0); }, 0);

    document.getElementById('totalStudents').textContent = totalStudents;
    document.getElementById('activeStudents').textContent = activeStudents;
    document.getElementById('inactiveStudents').textContent = inactiveStudents;
    document.getElementById('totalFees').textContent = '₺' + totalFees.toLocaleString('tr-TR', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
}

// Toggle select all checkboxes
function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.student-checkbox');
    
    checkboxes.forEach(function(checkbox) {
        checkbox.checked = selectAllCheckbox.checked;
    });
}

// Refresh students list
function refreshStudents() {
    const searchInput = document.getElementById('searchInput');
    fetchStudents(searchInput.value.trim());
}



// Close modal
function closeStudentModal() {
    document.getElementById('studentModal').classList.add('hidden');
    clearErrors();
}

// Edit student
async function editStudent(id) {
    try {
        const response = await fetch('/students/' + id, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const result = await response.json();

        if (result) {
            document.getElementById('modalTitle').textContent = 'Öğrenci Düzenle';
            document.getElementById('studentId').value = result.id;
            document.getElementById('tc_no').value = result.tc_no || '';
            document.getElementById('full_name').value = result.full_name || '';
            document.getElementById('birth_date').value = result.birth_date || '';
            document.getElementById('school_name').value = result.school_name || '';
            document.getElementById('grade_level').value = result.grade_level || '';
            document.getElementById('parent_name').value = result.parent_name || '';
            document.getElementById('parent_phone').value = result.parent_phone || '';
            document.getElementById('address').value = result.address || '';
            document.getElementById('total_fee').value = result.total_fee || '';
            document.getElementById('down_payment').value = result.down_payment || 0;
            document.getElementById('payment_method').value = result.payment_method || 'pesin';
            document.getElementById('installment_count').value = result.installment_count || '12';
            document.getElementById('status').value = result.status ? '1' : '0';
            
            // Trigger payment method change event to show/hide installment count
            const paymentMethodSelect = document.getElementById('payment_method');
            if (paymentMethodSelect) {
                paymentMethodSelect.dispatchEvent(new Event('change'));
            }
            
            document.getElementById('studentModal').classList.remove('hidden');
        } else {
            alert('Öğrenci bilgileri alınamadı.');
        }
    } catch (error) {
        console.error('Edit error:', error);
        alert('Öğrenci bilgileri yüklenirken bir hata oluştu.');
    }
}

// Handle form submit
async function handleSubmit(event) {
    event.preventDefault();
    clearErrors();

    const form = event.target;
    const formData = new FormData(form);
    const studentId = document.getElementById('studentId').value;

    // Convert to object
    const data = {};
    formData.forEach(function(value, key) {
        data[key] = value;
    });

    // Convert status to boolean
    if (data.status) {
        data.status = data.status === '1';
    }

    const url = studentId ? '/students/' + studentId : '/students';
    const method = studentId ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.success) {
            closeStudentModal();
            refreshStudents();
            alert(studentId ? 'Öğrenci başarıyla güncellendi.' : 'Öğrenci başarıyla kaydedildi.');
        } else {
            showErrors(result.errors);
        }
    } catch (error) {
        console.error('Submit error:', error);
        alert('İşlem sırasında bir hata oluştu.');
    }
}

// Delete student
async function deleteStudent(id) {
    if (!confirm('Bu öğrenciyi silmek istediğinize emin misiniz?')) {
        return;
    }

    try {
        const response = await fetch('/students/' + id, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const result = await response.json();

        if (result.success) {
            refreshStudents();
            alert('Öğrenci başarıyla silindi.');
        } else {
            alert('Silme işlemi başarısız oldu.');
        }
    } catch (error) {
        console.error('Delete error:', error);
        alert('Silme işlemi sırasında bir hata oluştu.');
    }
}

// Bulk delete students
async function bulkDelete() {
    const checkboxes = document.querySelectorAll('.student-checkbox:checked');
    
    if (checkboxes.length === 0) {
        alert('Lütfen silinecek öğrencileri seçin.');
        return;
    }

    if (!confirm(checkboxes.length + ' öğrenciyi silmek istediğinize emin misiniz?')) {
        return;
    }

    const ids = Array.from(checkboxes).map(function(cb) { return parseInt(cb.value); });

    try {
        const response = await fetch('/students/bulk-delete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ ids: ids })
        });

        const result = await response.json();

        if (result.success) {
            refreshStudents();
            alert(result.message);
        } else {
            alert('Toplu silme işlemi başarısız oldu.');
        }
    } catch (error) {
        console.error('Bulk delete error:', error);
        alert('Toplu silme işlemi sırasında bir hata oluştu.');
    }
}

// Show validation errors
function showErrors(errors) {
    for (const field in errors) {
        const errorElement = document.getElementById(field + '_error');
        if (errorElement) {
            errorElement.textContent = errors[field][0];
            errorElement.classList.remove('hidden');
        }
    }
}

// Clear validation errors
function clearErrors() {
    const errorElements = document.querySelectorAll('[id$="_error"]');
    errorElements.forEach(function(element) {
        element.textContent = '';
        element.classList.add('hidden');
    });
}

// Payment Modal Functions
function openPaymentModal(studentId, studentName) {
    currentStudentId = studentId;
    document.getElementById('paymentStudentName').textContent = studentName;
    document.getElementById('summaryStudentName').textContent = studentName;
    document.getElementById('paymentModal').classList.remove('hidden');
    
    // Set default start date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('startDate').value = today;
    
    // Reset summary
    document.getElementById('summaryTotalAmount').textContent = '₺0.00';
    document.getElementById('summaryPaidAmount').textContent = '₺0.00';
    document.getElementById('summaryRemainingAmount').textContent = '₺0.00';
    
    fetchInstallments();
}

function closePaymentModal() {
    document.getElementById('paymentModal').classList.add('hidden');
    currentStudentId = null;
}

async function fetchInstallments() {
    if (!currentStudentId) return;

    try {
        const response = await fetch('/students/' + currentStudentId + '/installments', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const result = await response.json();

        if (result.success && result.data) {
            const installments = result.data.installments;
            const totals = result.data.totals;
            
            if (totals) {
                document.getElementById('summaryTotalAmount').textContent = '₺' + parseFloat(totals.total_debt).toFixed(2);
                document.getElementById('summaryPaidAmount').textContent = '₺' + parseFloat(totals.total_paid).toFixed(2);
                document.getElementById('summaryRemainingAmount').textContent = '₺' + parseFloat(totals.remaining_debt).toFixed(2);
            }

            if (installments && installments.length > 0) {
                document.getElementById('installmentsContainer').classList.remove('hidden');
                document.getElementById('noInstallmentsMessage').classList.add('hidden');
                document.getElementById('generateInstallmentsSection').classList.add('hidden');
                renderInstallmentsTable(installments);
            } else {
                document.getElementById('installmentsContainer').classList.add('hidden');
                document.getElementById('noInstallmentsMessage').classList.remove('hidden');
                document.getElementById('generateInstallmentsSection').classList.remove('hidden');
            }
        }
    } catch (error) {
        console.error('Fetch installments error:', error);
    }
}

function renderInstallmentsTable(installments) {
    const tableBody = document.getElementById('installmentsTableBody');
    
    let totalAmount = 0;
    let paidAmount = 0;
    
    let html = '';
    installments.forEach(function(installment) {
        const amount = parseFloat(installment.amount || 0);
        const paid = parseFloat(installment.paid_amount || 0);
        const remaining = amount - paid;
        
        totalAmount += amount;
        paidAmount += paid;

        const today = new Date();
        const termDate = new Date(installment.term_date);
        const isOverdue = termDate < today && installment.status !== 'odendi';
        
        let statusBadge = '';
        if (installment.status === 'odendi') {
            statusBadge = '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-md bg-green-50 text-green-700">Ödendi</span>';
        } else if (installment.status === 'kismen_odendi') {
            statusBadge = '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-md bg-yellow-50 text-yellow-700">Kısmen</span>';
        } else if (isOverdue) {
            statusBadge = '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-md bg-red-50 text-red-700">Gecikmiş</span>';
        } else {
            statusBadge = '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-md bg-gray-50 text-gray-600">Bekliyor</span>';
        }

        html += `
            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors last:border-0">
                <td class="px-4 py-3 text-gray-500 font-mono text-xs">#${installment.installment_no || '-'}</td>
                <td class="px-4 py-3 text-gray-700">${installment.term_date || '-'}</td>
                <td class="px-4 py-3 font-medium text-gray-900">₺${amount.toFixed(2)}</td>
                <td class="px-4 py-3 text-green-600">₺${paid.toFixed(2)}</td>
                <td class="px-4 py-3 text-red-600 font-medium">₺${remaining.toFixed(2)}</td>
                <td class="px-4 py-3 text-center">${statusBadge}</td>
                <td class="px-4 py-3 text-right">
                    ${remaining > 0 ? `
                        <button onclick="openPaymentFormModal(${installment.id}, ${remaining.toFixed(2)})" class="text-xs font-medium bg-primary/10 hover:bg-primary hover:text-white text-primary px-3 py-1.5 rounded-lg transition-all">
                            Öde
                        </button>
                    ` : `
                        <span class="text-green-500"><svg class="w-5 h-5 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>
                    `}
                </td>
            </tr>
        `;
    });
    
    tableBody.innerHTML = html;
    
    // Update summary section
    document.getElementById('summaryTotalAmount').textContent = '₺' + totalAmount.toFixed(2);
    document.getElementById('summaryPaidAmount').textContent = '₺' + paidAmount.toFixed(2);
    document.getElementById('summaryRemainingAmount').textContent = '₺' + (totalAmount - paidAmount).toFixed(2);
}

async function generateInstallments(event) {
    event.preventDefault();
    
    if (!currentStudentId) return;

    const form = event.target;
    const formData = new FormData(form);
    
    const data = {
        student_id: currentStudentId,
        installment_count: parseInt(formData.get('installmentCount')),
        start_date: formData.get('startDate')
    };

    try {
        const response = await fetch('/students/installments/generate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.success) {
            fetchInstallments();
            alert('Taksit planı başarıyla oluşturuldu.');
        } else {
            alert(result.message || 'Taksit planı oluşturulamadı.');
        }
    } catch (error) {
        console.error('Generate installments error:', error);
        alert('Taksit planı oluşturulurken bir hata oluştu.');
    }
}

function openPaymentFormModal(installmentId, remainingAmount) {
    document.getElementById('paymentInstallmentId').value = installmentId;
    document.getElementById('paymentStudentId').value = currentStudentId;
    document.getElementById('paymentRemainingAmount').textContent = '₺' + remainingAmount.toFixed(2);
    document.getElementById('paymentAmount').value = remainingAmount.toFixed(2);
    document.getElementById('paymentFormModal').classList.remove('hidden');
}

function closePaymentFormModal() {
    document.getElementById('paymentFormModal').classList.add('hidden');
}

async function makePayment(event) {
    event.preventDefault();
    
    const installmentId = document.getElementById('paymentInstallmentId').value;
    const amount = parseFloat(document.getElementById('paymentAmount').value);

    if (!installmentId || !amount || amount <= 0) {
        alert('Geçersiz ödeme tutarı.');
        return;
    }

    try {
        const response = await fetch('/students/payments/make', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                installment_id: installmentId,
                amount: amount
            })
        });

        const result = await response.json();

        if (result.success) {
            closePaymentFormModal();
            fetchInstallments();
            refreshStudents();
            alert('Ödeme başarıyla alındı.');
        } else {
            alert(result.message || 'Ödeme işlemi başarısız oldu.');
        }
    } catch (error) {
        console.error('Make payment error:', error);
        alert('Ödeme işlemi sırasında bir hata oluştu.');
    }
}
async function resetPaymentPlan() {
    if (!currentStudentId) {
        alert('Lütfen bir öğrenci seçin.');
        return;
    }
    
    if (!confirm('Bu işlem mevcut taksit planını silecek ve yeni bir plan oluşturacak. Emin misiniz?')) {
        return;
    }
    
    try {
        const totalFee = prompt('Toplam Ücret (₺):', document.getElementById('total_fee').value || '0');
        const downPayment = prompt('Peşinat (₺):', document.getElementById('down_payment').value || '0');
        const installmentCount = prompt('Taksit Sayısı:', '12');
        
        if (!totalFee || !installmentCount) {
            alert('Geçersiz değerler.');
            return;
        }
        
        const response = await fetch('/students/' + currentStudentId + '/reset-payment-plan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                total_fee: parseFloat(totalFee),
                down_payment: parseFloat(downPayment) || 0,
                installment_count: parseInt(installmentCount),
                payment_method: 'taksitli'
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            fetchInstallments();
            alert('Ödeme planı başarıyla sıfırlandı.');
        } else {
            alert(result.message || 'Ödeme planı sıfırlanamadı.');
        }
    } catch (error) {
        console.error('Reset payment plan error:', error);
        alert('Ödeme planı sıfırlanırken bir hata oluştu.');
    }
}
// Tab Switching Logic
function switchTab(tabId) {
    // Hide all
    document.getElementById('tab-content-info').classList.add('hidden');
    document.getElementById('tab-content-plan').classList.add('hidden');
    
    // Reset buttons
    const btnInfo = document.getElementById('tab-btn-info');
    const btnPlan = document.getElementById('tab-btn-plan');
    
    btnInfo.classList.remove('text-primary', 'border-primary');
    btnInfo.classList.add('text-gray-400', 'border-transparent');
    
    btnPlan.classList.remove('text-primary', 'border-primary');
    btnPlan.classList.add('text-gray-400', 'border-transparent');
    
    // Show selected
    document.getElementById('tab-content-' + tabId).classList.remove('hidden');
    
    // Activate button
    const activeBtn = document.getElementById('tab-btn-' + tabId);
    activeBtn.classList.remove('text-gray-400', 'border-transparent');
    activeBtn.classList.add('text-primary', 'border-primary');
}

// Open modal for new student
function openStudentModal() {
    try {
        const modal = document.getElementById('studentModal');
        if (!modal) {
            console.error('Modal element not found');
            return;
        }

        const titleEl = document.getElementById('modalTitle');
        if (titleEl) titleEl.textContent = 'Yeni Öğrenci Ekle';
        
        const formEl = document.getElementById('studentForm');
        if (formEl) formEl.reset();
        
        const idEl = document.getElementById('studentId');
        if (idEl) idEl.value = '';
        
        modal.classList.remove('hidden');
        
        // Reset to first tab
        if (typeof switchTab === 'function') {
            switchTab('info');
        }
        
        // Set default date to today
        const today = new Date();
        const birthDateEl = document.getElementById('birth_date');
        if (birthDateEl) {
            birthDateEl.value = today.toISOString().split('T')[0];
        }
        
        // Set default first payment date to 1 month later
        const nextMonth = new Date(today);
        nextMonth.setMonth(nextMonth.getMonth() + 1);
        const paymentDateEl = document.getElementById('first_payment_date');
        if (paymentDateEl) {
            paymentDateEl.value = nextMonth.toISOString().split('T')[0];
        }
    } catch (error) {
        console.error('openModal error:', error);
        alert('Modal açılırken bir hata oluştu: ' + error.message);
    }
}
    function toggleExcelMenu() {
        const menu = document.getElementById('excelMenuDropdown');
        menu.classList.toggle('hidden');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('excelMenuDropdown');
        const button = document.getElementById('excelMenuButton');
        if (menu && !menu.classList.contains('hidden') && !menu.contains(event.target) && !button.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });

    function openExcelImportModal() {
        document.getElementById('excelImportModal').classList.remove('hidden');
        document.getElementById('importErrors').classList.add('hidden');
        document.getElementById('excelImportForm').reset();
        document.getElementById('fileNameDisplay').textContent = '';
    }

    function closeExcelImportModal() {
        document.getElementById('excelImportModal').classList.add('hidden');
    }

    async function handleExcelImport(event) {
        event.preventDefault();
        
        const fileInput = document.getElementById('excel_file');
        const file = fileInput.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('file', file);
        
        const btn = document.getElementById('importBtn');
        const loadingBtn = document.getElementById('importingBtn');
        const errorDiv = document.getElementById('importErrors');
        
        btn.classList.add('hidden');
        loadingBtn.classList.remove('hidden');
        errorDiv.classList.add('hidden');
        errorDiv.innerHTML = '';

        try {
            const response = await fetch("<?php echo e(route('students.excel.import')); ?>", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                alert(result.message);
                closeExcelImportModal();
                refreshStudents();
            } else {
                errorDiv.classList.remove('hidden');
                if (result.errors) {
                    errorDiv.innerHTML = '<ul class="list-disc list-inside">' + result.errors.map(e => `<li>${e}</li>`).join('') + '</ul>';
                } else {
                    errorDiv.textContent = result.message;
                }
            }
        } catch (error) {
            console.error('Import error:', error);
            errorDiv.classList.remove('hidden');
            errorDiv.textContent = 'Bir hata oluştu. Lütfen dosyanızı kontrol edin.';
        } finally {
            btn.classList.remove('hidden');
            loadingBtn.classList.add('hidden');
        }
    }
    // Credentials Modal
    function showCredentials(id, username, phone) {
        const password = phone.replace(/[^0-9]/g, ''); // Clean phone is the password
        document.getElementById('credUsername').textContent = username;
        document.getElementById('credPassword').textContent = password;
        
        // Show modal
        document.getElementById('credentialsModal').classList.remove('hidden');
    }

    function closeCredentialsModal() {
        document.getElementById('credentialsModal').classList.add('hidden');
    }
</script>

<!-- Credentials Modal -->
<div id="credentialsModal" class="fixed inset-0 z-[70] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeCredentialsModal()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-sm">
                <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        Veli Giriş Bilgileri
                    </h3>
                    <button onclick="closeCredentialsModal()" class="text-indigo-200 hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                <div class="p-6 space-y-4">
                    <div class="bg-indigo-50 p-4 rounded-xl border border-indigo-100 text-center">
                        <p class="text-xs text-indigo-500 font-bold uppercase mb-1">Kullanıcı Adı</p>
                        <p id="credUsername" class="text-xl font-mono font-bold text-gray-800 select-all"></p>
                    </div>
                    <div class="bg-indigo-50 p-4 rounded-xl border border-indigo-100 text-center">
                        <p class="text-xs text-indigo-500 font-bold uppercase mb-1">Şifre</p>
                        <p id="credPassword" class="text-xl font-mono font-bold text-gray-800 select-all"></p>
                        <p class="text-[10px] text-gray-400 mt-2">(Veli telefon numarası)</p>
                    </div>
                    <p class="text-sm text-center text-gray-500 px-4">
                        Bu bilgileri veli ile paylaşarak sisteme giriş yapmalarını sağlayabilirsiniz.
                    </p>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex justify-center">
                    <button onclick="closeCredentialsModal()" class="w-full py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50">Kapat</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Excel Import Modal -->
<div id="excelImportModal" class="fixed inset-0 z-[70] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeExcelImportModal()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all w-full max-w-md">
                <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Excel'den Öğrenci Aktar</h3>
                    <button onclick="closeExcelImportModal()" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                
                <form id="excelImportForm" onsubmit="handleExcelImport(event)" class="p-6">
                    <div class="mb-4">
                        <div class="flex items-center justify-center w-full">
                            <label for="excel_file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-3 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Yüklemek için tıklayın</span></p>
                                    <p class="text-xs text-gray-500">.xlsx veya .xls</p>
                                    <p id="fileNameDisplay" class="text-xs text-primary font-bold mt-2"></p>
                                </div>
                                <input id="excel_file" name="file" type="file" class="hidden" accept=".xlsx, .xls" required onchange="document.getElementById('fileNameDisplay').textContent = this.files[0].name" />
                            </label>
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 p-3 rounded-lg flex items-start gap-2 mb-6">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-xs text-blue-800">
                            <strong>Önemli:</strong> Lütfen önce şablonu indirin ve sütun başlıklarını değiştirmeden doldurun. "TC Kimlik No" benzersiz olmalıdır.
                        </p>
                    </div>

                    <div id="importErrors" class="hidden mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-xs text-red-600 max-h-32 overflow-y-auto"></div>

                    <button type="submit" id="importBtn" class="w-full py-3 bg-green-700 hover:bg-green-800 text-white font-bold rounded-xl shadow-lg shadow-green-900/20 transition-all flex items-center justify-center gap-2" style="background-color: #1D6F42;">
                        <span>İçe Aktar</span>
                    </button>
                    <button type="button" id="importingBtn" class="hidden w-full py-3 bg-gray-400 text-white font-bold rounded-xl cursor-not-allowed flex items-center justify-center gap-2" disabled>
                        <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>İşleniyor...</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\cocukkulubu_kopya\resources\views/students/index.blade.php ENDPATH**/ ?>