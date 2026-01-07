

<?php $__env->startSection('title', 'Öğretmen Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-6">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Öğretmen Listesi</h1>
            <p class="text-sm text-gray-500 mt-1">Eğitmen kadrosunu ve finansal durumlarını yönetin.</p>
        </div>
        <a href="<?php echo e(route('print.teachers')); ?>" target="_blank" class="flex items-center justify-center gap-2 bg-white text-gray-700 hover:bg-gray-50 border border-gray-200 px-5 py-2.5 rounded-xl transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="font-semibold">Listeyi İndir</span>
        </a>
        <button onclick="openAddTeacherModal()" class="group flex items-center justify-center gap-2 bg-primary hover:bg-primaryHover text-white px-5 py-2.5 rounded-xl shadow-lg shadow-primary/30 transition-all duration-200 active:scale-95">
            <div class="bg-white/20 p-1 rounded-lg group-hover:bg-white/30 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <span class="font-semibold">Yeni Öğretmen Ekle</span>
        </button>
        <button onclick="openGlobalBranches()" class="flex items-center justify-center gap-2 bg-primary hover:bg-primaryHover text-white px-5 py-2.5 rounded-xl shadow-lg shadow-primary/30 transition-all duration-200 active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            <span class="font-semibold">Branşları Yönet</span>
        </button>
    </div>

    <!-- İstatistik Kartları -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Toplam Öğretmen</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo e($teachers->count()); ?></p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Toplam Maaş Yükü</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">₺<?php echo e(number_format($teachers->sum('teacherProfile.base_salary'), 2)); ?></p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-green-50 flex items-center justify-center text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Öğretmen Listesi -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Öğretmen</th>
                        <th class="px-6 py-4">Branş & İletişim</th>
                        <th class="px-6 py-4">Maaş Bilgisi</th>
                        <th class="px-6 py-4">Son Ödemeler</th>
                        <th class="px-6 py-4 text-right">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                                    <?php echo e(substr($teacher->name, 0, 1)); ?>

                                </div>
                                <div>
                                    <p class="font-medium text-gray-900"><?php echo e($teacher->name); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo e($teacher->username); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col" id="teacher-branches-<?php echo e($teacher->id); ?>">
                                <?php if($teacher->branches && $teacher->branches->count() > 0): ?>
                                    <div class="flex flex-wrap gap-1 mb-1">
                                        <?php $__currentLoopData = $teacher->branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="font-medium text-white bg-indigo-500 px-2 py-0.5 rounded text-xs">
                                                <?php echo e($branch->name); ?>

                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="font-medium text-gray-700 bg-gray-100 px-2 py-0.5 rounded w-fit text-xs mb-1">
                                        <?php echo e($teacher->teacherProfile->branch ?? 'Branş Yok'); ?>

                                    </span>
                                <?php endif; ?>
                                <span class="text-sm text-gray-500"><?php echo e($teacher->teacherProfile->phone ?? '-'); ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-900">₺<?php echo e(number_format($teacher->teacherProfile->base_salary ?? 0, 2)); ?></span>
                                <span class="text-xs text-gray-400">IBAN: <?php echo e($teacher->teacherProfile->iban ?? '-'); ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-xs space-y-1">
                                <?php $__empty_2 = true; $__currentLoopData = $teacher->teacherPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="text-gray-600 flex justify-between w-32">
                                        <span><?php echo e($payment->payment_date->format('d.m')); ?></span>
                                        <span class="font-medium">₺<?php echo e(number_format($payment->amount, 0)); ?></span>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    <span class="text-gray-400 italic">Ödeme yok</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <button onclick="openPaymentModal(<?php echo e($teacher->id); ?>, '<?php echo e($teacher->name); ?>')" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium transition-colors">
                                    Ödeme Yap
                                </button>
                                </button>
                                <button onclick="openHistoryModal(<?php echo e($teacher->id); ?>)" class="p-2 rounded-full text-blue-500 hover:bg-blue-50 hover:text-blue-700 transition-colors" title="Ödeme Geçmişi">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </button>
                                <button onclick="showTeacherCredentials('<?php echo e($teacher->username); ?>', '<?php echo e($teacher->teacherProfile->plain_password ?? ''); ?>')" class="p-2 rounded-full text-indigo-500 hover:bg-indigo-50 hover:text-indigo-700 transition-colors" title="Giriş Bilgileri">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                                </button>
                                <button onclick="openBranchModal(<?php echo e($teacher->id); ?>, '<?php echo e($teacher->name); ?>', <?php echo e(json_encode($teacher->branches->pluck('id'))); ?>)" class="p-2 rounded-full text-purple-500 hover:bg-purple-50 hover:text-purple-700 transition-colors" title="Branşları Yönet">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                </button>
                                <button onclick="editTeacher(<?php echo e($teacher->id); ?>)" class="p-2 rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-colors" title="Düzenle">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">Kayıtlı öğretmen bulunamadı.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Yeni Öğretmen Modal -->
<!-- Yeni Öğretmen Modal -->
<div id="addTeacherModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 transition-opacity" onclick="closeAddTeacherModal()"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl">
                
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900" id="modalTitle">Yeni Öğretmen Ekle</h3>
                        <p class="text-sm text-gray-500">Kişisel ve finansal bilgileri giriniz.</p>
                    </div>
                    <button type="button" onclick="closeAddTeacherModal()" class="text-gray-400 hover:text-gray-500 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="addTeacherForm" onsubmit="submitAddTeacher(event)">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="id" id="teacherId">
                    <div class="px-6 py-6 space-y-6 max-h-[70vh] overflow-y-auto custom-scrollbar">
                        
                        <div>
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Kimlik Bilgileri</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Ad Soyad <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kullanıcı Adı <span class="text-red-500">*</span></label>
                                    <input type="text" name="username" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Şifre <span class="text-red-500">*</span></label>
                                    <input type="password" name="password" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">E-Posta <span class="text-red-500">*</span></label>
                                    <input type="email" name="email" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-100">

                        <div>
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Profil ve İletişim</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Branş</label>
                                    <select name="branch" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                        <option value="">Seçiniz</option>
                                        <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($branch->name); ?>"><?php echo e($branch->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Telefon</label>
                                    <input type="text" name="phone" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-100">

                        <div>
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Finansal Bilgiler</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Aylık Maaş (₺)</label>
                                    <input type="number" name="base_salary" step="0.01" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Maaş Günü (1-31)</label>
                                    <input type="number" name="pay_day" min="1" max="31" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">IBAN</label>
                                    <input type="text" name="iban" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 rounded-b-3xl">
                        <button type="button" onclick="closeAddTeacherModal()" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors">İptal</button>
                        <button type="submit" class="px-5 py-2.5 bg-primary hover:bg-primaryHover text-white font-medium rounded-xl shadow-md shadow-indigo-200 transition-colors">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Ödeme Modal -->
<!-- Ödeme Modal -->
<div id="paymentModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 transition-opacity" onclick="closePaymentModal()"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Ödeme Yap</h3>
                        <p class="text-sm text-gray-500">Öğretmen: <span id="paymentTeacherName" class="font-semibold text-primary"></span></p>
                    </div>
                    <button type="button" onclick="closePaymentModal()" class="text-gray-400 hover:text-gray-500 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="paymentForm" onsubmit="submitPayment(event)">
                    <?php echo csrf_field(); ?>
                    <div class="px-6 py-6 space-y-6">
                        <input type="hidden" name="user_id" id="paymentTeacherId">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Ödeme Tutarı (₺) <span class="text-red-500">*</span></label>
                            <input type="number" name="amount" required step="0.01" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all text-lg font-semibold text-gray-900 placeholder-gray-400">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Ödeme Tarihi <span class="text-red-500">*</span></label>
                                <input type="date" name="payment_date" required value="<?php echo e(date('Y-m-d')); ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Ödeme Türü</label>
                                <select name="type" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all">
                                    <option value="salary">Maaş Ödemesi</option>
                                    <option value="advance">Avans</option>
                                    <option value="bonus">Prim / Ek Ders</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Açıklama</label>
                            <textarea name="description" rows="2" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all resize-none" placeholder="Opsiyonel açıklama..."></textarea>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 rounded-b-3xl">
                        <button type="button" onclick="closePaymentModal()" class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors">İptal</button>
                        <button type="submit" class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl shadow-md shadow-green-200 transition-colors">Ödemeyi Tamamla</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Geçmiş Modal -->
<div id="historyModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 transition-opacity" onclick="closeHistoryModal()"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                
                <div class="bg-white px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Ödeme Geçmişi</h3>
                        <p class="text-sm text-gray-500">Öğretmen: <span id="historyTeacherName" class="font-semibold text-primary"></span></p>
                    </div>
                    <button type="button" onclick="closeHistoryModal()" class="text-gray-400 hover:text-gray-500 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="px-6 py-6 max-h-[60vh] overflow-y-auto custom-scrollbar">
                    <div class="flex items-center gap-3 mb-6 bg-blue-50 p-4 rounded-xl text-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <div>
                            <p class="text-xs font-bold uppercase opacity-75">Maaş Günü</p>
                            <p class="font-bold text-lg">Her ayın <span id="historyPayDay"></span>. günü</p>
                        </div>
                    </div>

                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Son 5 Hareket</h4>
                    
                    <div id="historyList" class="space-y-3">
                        <!-- JS ile doldurulacak -->
                        <div class="text-center py-8 text-gray-400">Yükleniyor...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function openAddTeacherModal() {
        document.getElementById('addTeacherForm').reset();
        document.getElementById('teacherId').value = '';
        document.getElementById('modalTitle').innerText = 'Yeni Öğretmen Ekle';
        document.getElementById('addTeacherModal').classList.remove('hidden');
    }

    function closeAddTeacherModal() {
        document.getElementById('addTeacherModal').classList.add('hidden');
    }

    function openPaymentModal(id, name) {
        document.getElementById('paymentTeacherId').value = id;
        document.getElementById('paymentTeacherName').innerText = name;
        document.getElementById('paymentModal').classList.remove('hidden');
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
    }

    // History Modal Logic
    function closeHistoryModal() {
        document.getElementById('historyModal').classList.add('hidden');
    }

    async function openHistoryModal(id) {
        document.getElementById('historyModal').classList.remove('hidden');
        const list = document.getElementById('historyList');
        const nameEl = document.getElementById('historyTeacherName');
        const payDayEl = document.getElementById('historyPayDay');
        
        list.innerHTML = '<div class="text-center py-8 text-gray-400">Yükleniyor...</div>';
        nameEl.innerText = '';
        payDayEl.innerText = '-';

        try {
            const response = await fetch(`/teachers/${id}/payments`);
            const data = await response.json();

            if(data.success) {
                nameEl.innerText = data.teacher.name;
                payDayEl.innerText = data.teacher.pay_day || '-';
                
                if(data.payments.length === 0) {
                    list.innerHTML = '<div class="text-center py-8 text-gray-400 bg-gray-50 rounded-xl">Henüz ödeme kaydı yok.</div>';
                } else {
                    list.innerHTML = data.payments.map(p => `
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="bg-white p-2 rounded-lg shadow-sm text-green-600 font-bold">
                                    ₺${new Intl.NumberFormat('try').format(p.amount)}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">${p.type === 'salary' ? 'Maaş' : (p.type === 'advance' ? 'Avans' : 'Prim')}</p>
                                    <p class="text-xs text-gray-500">${p.payment_date}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-gray-400 block">${p.description ? p.description : ''}</span>
                            </div>
                        </div>
                    `).join('');
                }
            } else {
                list.innerHTML = '<div class="text-red-500 text-center">Veri alınamadı.</div>';
            }
        } catch (e) {
            console.error(e);
            list.innerHTML = '<div class="text-red-500 text-center">Bir hata oluştu.</div>';
        }
    }



    async function editTeacher(id) {
        // Modal aç
        document.getElementById('addTeacherForm').reset();
        document.getElementById('modalTitle').innerText = 'Öğretmen Düzenle';
        document.getElementById('addTeacherModal').classList.remove('hidden');

        try {
            const response = await fetch(`/teachers/${id}`);
            const result = await response.json();
            
            if (result.success) {
                const t = result.teacher;
                document.getElementById('teacherId').value = t.id;
                document.querySelector('[name="name"]').value = t.name;
                document.querySelector('[name="username"]').value = t.username;
                // Password is required for create, optional for update. We need to handle this in backend validation or handle here.
                // For now, let's keep it simple. If filling, maybe just don't fill password.
                document.querySelector('[name="email"]').value = t.email;
                document.querySelector('[name="branch"]').value = t.branch;
                document.querySelector('[name="phone"]').value = t.phone;
                document.querySelector('[name="base_salary"]').value = t.base_salary;
                document.querySelector('[name="pay_day"]').value = t.pay_day;
                document.querySelector('[name="iban"]').value = t.iban;

                // Adjust password field required
                document.querySelector('[name="password"]').required = false;
            } else {
                alert('Veri alınamadı.');
                closeAddTeacherModal();
            }
        } catch (e) {
            console.error(e);
            alert('Hata oluştu.');
            closeAddTeacherModal();
        }
    }

    async function submitAddTeacher(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        const id = document.getElementById('teacherId').value;
        
        let url = '<?php echo e(route('teachers.store')); ?>';
        let method = 'POST';

        if (id) {
            url = `/teachers/${id}`; // This matches default resource update route usually, but we defined put /{id} manually.
            formData.append('_method', 'PUT'); // Laravel method spoofing
            // fetch defaults to POST with body, but we can set POST and _method. 
            // Or use PUT method. If using FormData, POST + _method is often safer for file uploads, but standard logic works too.
            // Let's use standard POST with _method spoofing for Laravel.
        }

        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert(id ? 'Öğretmen güncellendi!' : 'Öğretmen başarıyla eklendi!');
                location.reload();
            } else {
                alert('Hata: ' + JSON.stringify(result.errors || result.message));
            }
        } catch (error) {
            console.error(error);
            alert('Bir hata oluştu.');
        }
    }

    async function submitPayment(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        try {
            const response = await fetch('<?php echo e(route('teachers.payment')); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Ödeme başarıyla kaydedildi!');
                location.reload();
            } else {
                alert('Hata: ' + JSON.stringify(result.errors || result.message));
            }
        } catch (error) {
            console.error(error);
            alert('Bir hata oluştu.');
        }
    }

    // Credentials Logic
    function showTeacherCredentials(username, password) {
        document.getElementById('credUsername').textContent = username;
        document.getElementById('credPassword').textContent = password || 'Belirlenmedi';
        document.getElementById('credentialsModal').classList.remove('hidden');
    }

    function closeCredentialsModal() {
        document.getElementById('credentialsModal').classList.add('hidden');
    }

    // --- GLOBAL BRANCH MANAGEMENT ---
    let allBranches = [];

    function openGlobalBranches() {
        document.getElementById('globalBranchModal').classList.remove('hidden');
        fetchGlobalBranches();
    }

    function closeGlobalBranches() {
        document.getElementById('globalBranchModal').classList.add('hidden');
    }

    async function fetchGlobalBranches() {
        const list = document.getElementById('globalBranchList');
        try {
            const res = await fetch('/api/branches');
            const data = await res.json();
            if(data.success) {
                allBranches = data.data; // Store for other modals
                renderGlobalBranches(allBranches);
            }
        } catch(e) {
            console.error(e);
            list.innerHTML = '<tr><td colspan="3" class="text-center text-red-500 p-4">Hata oluştu</td></tr>';
        }
    }

    function renderGlobalBranches(branches) {
        const list = document.getElementById('globalBranchList');
        if(branches.length === 0) {
            list.innerHTML = '<tr><td colspan="3" class="text-center text-gray-400 p-4">Hiç branş bulunamadı.</td></tr>';
            return;
        }
        
        list.innerHTML = branches.map(b => `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-mono text-purple-700 font-bold">${b.code}</td>
                <td class="px-4 py-3 font-medium text-gray-800">${b.name}</td>
                <td class="px-4 py-3 text-right">
                    <button onclick="deleteGlobalBranch(${b.id})" class="text-xs text-red-500 hover:underline">Sil</button>
                </td>
            </tr>
        `).join('');
    }

    async function submitNewBranch(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        try {
            const res = await fetch('/api/branches', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' },
                body: formData
            });
            const data = await res.json();
            if(data.success) {
                e.target.reset();
                fetchGlobalBranches(); // Refresh list
                refreshBranchDropdowns(); // Update new teacher modal
            } else {
                alert('Hata: ' + (data.message || JSON.stringify(data.errors)));
            }
        } catch(e) {
            alert('Bir hata oluştu.');
        }
    }

    // Refresh New Teacher Modal Dropdown
    async function refreshBranchDropdowns() {
        try {
            const res = await fetch('/api/branches');
            const data = await res.json();
            if(data.success) {
                allBranches = data.data;
                const select = document.getElementById('newTeacherBranchSelect');
                if(select) {
                    const currentVal = select.value;
                    select.innerHTML = '<option value="">Seçiniz</option>' + 
                        allBranches.map(b => `<option value="${b.name}" ${currentVal === b.name ? 'selected' : ''}>${b.name}</option>`).join('');
                }
            }
        } catch(e) {
            console.error('Branşlar güncellenemedi', e);
        }
    }

    async function deleteGlobalBranch(id) {
        if(!confirm('Bu branşı silmek istediğinize emin misiniz?')) return;
        try {
            const res = await fetch(`/api/branches/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' }
            });
            const data = await res.json();
            if(data.success) fetchGlobalBranches();
            else alert(data.message);
        } catch(e) {
            alert('Silinemedi.');
        }
    }

    // --- TEACHER BRANCH ASSIGNMENT ---
    
    // Updated signature to match blade call, but we ignore passed list and fetch fresh
    function openBranchModal(teacherId, teacherName, _ignoredList) {
        document.getElementById('teacherBranchModal').classList.remove('hidden');
        document.getElementById('branchTeacherName').innerText = teacherName;
        document.getElementById('targetTeacherId').value = teacherId;
        
        // Load data
        populateBranchSelect();
        fetchTeacherBranches(teacherId);
    }

    function closeTeacherBranchModal() {
        document.getElementById('teacherBranchModal').classList.add('hidden');
    }

    async function populateBranchSelect() {
        const select = document.getElementById('branchSelect');
        // If we don't have branches yet, fetch them
        if(allBranches.length === 0) {
            try {
                const res = await fetch('/api/branches');
                const data = await res.json();
                if(data.success) allBranches = data.data;
            } catch(e) {}
        }
        
        select.innerHTML = '<option value="">Branş Seçiniz</option>' + 
            allBranches.map(b => `<option value="${b.id}">${b.name} (${b.code})</option>`).join('');
    }

    async function fetchTeacherBranches(teacherId) {
        const list = document.getElementById('teacherBranchList');
        list.innerHTML = '<div class="text-center text-gray-400">Yükleniyor...</div>';
        
        try {
            const res = await fetch(`/api/teachers/${teacherId}/branches`);
            const data = await res.json();
            
            if(data.success && data.data.length > 0) {
                list.innerHTML = data.data.map(branch => `
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                        <div>
                            <span class="font-bold text-gray-800">${branch.name}</span>
                            <span class="text-xs text-gray-500 ml-2">(${branch.pivot.proficiency_level})</span>
                        </div>
                        <button onclick="removeTeacherBranch(${teacherId}, ${branch.id})" class="text-red-500 hover:bg-red-50 p-1 rounded transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                `).join('');
            } else {
                list.innerHTML = '<div class="text-center text-sm text-gray-400 italic py-4">Atanmış branş yok.</div>';
            }
        } catch(e) {
            console.error(e);
            list.innerHTML = '<div class="text-red-500 text-center">Yüklenemedi.</div>';
        }
    }

    async function assignBranchToTeacher(e) {
        e.preventDefault();
        const teacherId = document.getElementById('targetTeacherId').value;
        const formData = new FormData(e.target);
        
        try {
            const res = await fetch(`/api/teachers/${teacherId}/branches`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' },
                body: formData
            });
            const data = await res.json();
            
            if(data.success) {
                fetchTeacherBranches(teacherId); // Refresh list
                updateTeacherRowBranches(teacherId); // Refresh main table
            } else {
                alert(data.message);
            }
        } catch(e) {
            alert('Atama başarısız.');
        }
    }

    async function removeTeacherBranch(teacherId, branchId) {
        if(!confirm('Bu branşı öğretmenden kaldırmak istediğinize emin misiniz?')) return;
        try {
            const res = await fetch(`/api/teachers/${teacherId}/branches/${branchId}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' }
            });
            const data = await res.json();
            if(data.success) {
                fetchTeacherBranches(teacherId);
                updateTeacherRowBranches(teacherId); // Refresh main table
            }
        } catch(e) {
            alert('Silinemedi.');
        }
    }

    async function updateTeacherRowBranches(teacherId) {
        try {
            const res = await fetch(`/api/teachers/${teacherId}/branches`);
            const data = await res.json();
            
            const container = document.getElementById(`teacher-branches-${teacherId}`);
            if(!container || !data.success) return;

            let html = '';
            if(data.data.length > 0) {
                html = '<div class="flex flex-wrap gap-1 mb-1">';
                data.data.forEach(b => {
                    html += `<span class="font-medium text-white bg-indigo-500 px-2 py-0.5 rounded text-xs">${b.name}</span>`;
                });
                html += '</div>';
            } else {
                 // Fallback to profile branch or 'None' (client-side approximation)
                 html = '<span class="font-medium text-gray-700 bg-gray-100 px-2 py-0.5 rounded w-fit text-xs mb-1">Branş Yok</span>';
            }
            // Keep the phone number if it exists in the original HTML (hard to parse out, so we might need to fetch it too or just leave it)
            // Simpler approach: update just the top part. 
            // Better: Re-construct the whole container content. We lose the phone number unless we fetch it or store it.
            // Let's grab the phone span from current DOM before overwriting.
            const phoneSpan = container.querySelector('span.text-gray-500');
            const phoneHtml = phoneSpan ? phoneSpan.outerHTML : '<span class="text-sm text-gray-500">-</span>';
            
            container.innerHTML = html + phoneHtml;

        } catch(e) { console.error(e); }
    }


</script>

<!-- Global Branch Management Modal -->
<div id="globalBranchModal" class="fixed inset-0 z-[60] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeGlobalBranches()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-2xl">
                <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white">Branş Yönetimi</h3>
                    <button onclick="closeGlobalBranches()" class="text-indigo-200 hover:text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                
                <div class="p-6 space-y-6">
                    <!-- Add New Branch Form -->
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <h4 class="text-sm font-bold text-gray-700 mb-3">Yeni Branş Ekle</h4>
                        <form onsubmit="submitNewBranch(event)" class="flex flex-col sm:flex-row gap-3">
                            <input type="text" name="name" placeholder="Branş Adı (Örn: Matematik)" required class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all">
                            <div class="flex gap-3">
                                <input type="text" name="code" placeholder="Kod (MAT)" required maxlength="10" oninput="this.value = this.value.toUpperCase()" class="w-full sm:w-28 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 uppercase font-mono outline-none transition-all">
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium transition-colors shadow-lg shadow-indigo-200 whitespace-nowrap">Ekle</button>
                            </div>
                        </form>
                    </div>

                    <!-- Branch List -->
                    <div>
                        <h4 class="text-sm font-bold text-gray-700 mb-3">Mevcut Branşlar</h4>
                        <div class="border border-gray-200 rounded-xl overflow-hidden max-h-[400px] overflow-y-auto custom-scrollbar">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-gray-50 text-gray-500 font-medium border-b border-gray-200 sticky top-0">
                                    <tr>
                                        <th class="px-4 py-3">Kod</th>
                                        <th class="px-4 py-3">Ad</th>
                                        <th class="px-4 py-3 text-right">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody id="globalBranchList" class="divide-y divide-gray-100 bg-white">
                                    <!-- Populated by JS -->
                                    <tr><td colspan="3" class="px-4 py-8 text-center text-gray-400">Yükleniyor...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Teacher Assignment Modal -->
<div id="teacherBranchModal" class="fixed inset-0 z-[60] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeTeacherBranchModal()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-lg">
                <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-white">Öğretmen Branşları</h3>
                        <p id="branchTeacherName" class="text-indigo-100 text-sm"></p>
                    </div>
                    <button onclick="closeTeacherBranchModal()" class="text-indigo-200 hover:text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                
                <div class="p-6 space-y-6">
                    <input type="hidden" id="targetTeacherId">
                    
                    <!-- Assign New -->
                    <div class="bg-indigo-50 p-4 rounded-xl border border-indigo-100">
                        <h4 class="text-sm font-bold text-indigo-800 mb-3">Branş Ata</h4>
                        <form onsubmit="assignBranchToTeacher(event)" class="space-y-3">
                            <select id="branchSelect" name="branch_id" required class="w-full px-4 py-2 border border-indigo-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 bg-white">
                                <option value="">Branş Seçiniz</option>
                                <!-- Populated by JS -->
                            </select>
                            <div class="flex gap-2">
                                <select name="proficiency_level" class="flex-1 px-4 py-2 border border-indigo-200 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 bg-white">
                                    <option value="intermediate">Orta Seviye</option>
                                    <option value="advanced" selected>İleri Seviye</option>
                                    <option value="expert">Uzman</option>
                                </select>
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium transition-colors shadow-lg shadow-indigo-200">Ata</button>
                            </div>
                        </form>
                    </div>

                    <!-- Assigned List -->
                    <div>
                        <h4 class="text-sm font-bold text-gray-700 mb-3">Atanan Branşlar</h4>
                        <div class="space-y-2" id="teacherBranchList">
                             <!-- Populated by JS -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Credentials Modal -->
<div id="credentialsModal" class="fixed inset-0 z-[70] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity" onclick="closeCredentialsModal()"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-sm">
                <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        Öğretmen Giriş Bilgileri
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
                        <p class="text-[10px] text-gray-400 mt-2">(Tanımlı Şifre)</p>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex justify-center">
                    <button onclick="closeCredentialsModal()" class="w-full py-2 bg-white border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50">Kapat</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\cocukkulubu_kopya\resources\views/teachers/index.blade.php ENDPATH**/ ?>