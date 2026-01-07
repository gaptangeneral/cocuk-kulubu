

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-8">
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-3xl font-bold text-gray-900"><?php echo e($totalStudents); ?></p>
                    <p class="text-sm font-medium text-gray-500 mt-1">Toplam Öğrenci</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs font-medium text-success">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                <span>Aktif Dönem</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-3xl font-bold text-success">₺<?php echo e(number_format($totalRevenue, 2, ',', '.')); ?></p>
                    <p class="text-sm font-medium text-gray-500 mt-1">Toplam Tahsilat</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-green-50 flex items-center justify-center text-success">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
             <div class="mt-4 flex items-center text-xs font-medium text-success">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                <span>%12 Artış</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-3xl font-bold text-danger">₺<?php echo e(number_format($remainingDebt, 2, ',', '.')); ?></p>
                    <p class="text-sm font-medium text-gray-500 mt-1">Kalan Borç</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center text-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732L13.732 4c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs font-medium text-danger">
                <span>Tahsil edilmeli</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-3xl font-bold text-orange-500"><?php echo e($overduePayments); ?></p>
                    <p class="text-sm font-medium text-gray-500 mt-1">Geciken Ödeme</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l2 2m-2 0l2 2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs font-medium text-orange-500">
                <span>Acil işlem gerekli</span>
            </div>
        </div>
    </div>

    <!-- Charts Section (Vertical Stack) -->
    <div class="space-y-8 mb-8">
        <!-- Financial Overview (Area Chart) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-800">Finansal Genel Bakış</h2>
                <div class="flex gap-2">
                     <span class="flex items-center text-xs text-gray-500"><span class="w-3 h-3 rounded-full bg-indigo-500 mr-1"></span>Gelir</span>
                     <span class="flex items-center text-xs text-gray-500"><span class="w-3 h-3 rounded-full bg-red-400 mr-1"></span>Gider</span>
                </div>
            </div>
            <div id="financialChart" class="w-full h-80"></div>
        </div>

        <!-- Payment Status (Bar Chart) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
             <h2 class="text-lg font-bold text-gray-800 mb-6">Ödeme Durumları</h2>
             <div id="paymentChart" class="w-full h-64"></div>
        </div>

        <!-- Student Demographics (Donut Chart) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-6">Öğrenci Dağılımı</h2>
            <div id="studentChart" class="w-full h-64 flex justify-center"></div>
             <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                <?php $__currentLoopData = $studentGrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade => $count): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-2 bg-gray-50 rounded-lg">
                        <span class="block text-xs text-gray-500"><?php echo e($grade); ?>. Sınıf</span>
                        <span class="font-bold text-gray-800"><?php echo e($count); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        
        <!-- Recent Transactions -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-800">Son İşlemler</h2>
                <a href="<?php echo e(route('payments.general')); ?>" class="text-sm text-primary hover:text-primaryHover font-medium">Tümü</a>
            </div>
            
            <div class="flex-1 overflow-y-auto pr-2">
                <ul class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition-colors group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gray-50 group-hover:bg-white border border-gray-100 flex items-center justify-center text-gray-400 group-hover:text-primary transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h5 class="text-sm font-semibold text-gray-800"><?php echo e($transaction->student->full_name ?? 'Öğrenci Silinmiş'); ?></h5>
                                    <span class="text-xs text-gray-500"><?php echo e(\Carbon\Carbon::parse($transaction->paid_date)->format('d M Y')); ?></span>
                                </div>
                            </div>
                            <div class="text-sm font-bold text-success">
                                +₺<?php echo e(number_format($transaction->paid_amount, 2, ',', '.')); ?>

                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <li class="text-center py-8 text-gray-500 text-sm">
                            Henüz işlem kaydı bulunamadı.
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // 1. Financial Chart (Area)
    const financialOptions = {
        series: [{
            name: 'Gelir',
            data: <?php echo json_encode(array_column($monthlyStats, 'revenue')); ?>

        }, {
            name: 'Gider',
            data: <?php echo json_encode(array_column($monthlyStats, 'expenses')); ?>

        }],
        chart: {
            type: 'area',
            height: 320,
            toolbar: { show: false },
            fontFamily: "'Montserrat', sans-serif"
        },
        colors: ['#6366f1', '#f472b6'], // Indigo-500, Pink-400
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        xaxis: {
            categories: <?php echo json_encode(array_column($monthlyStats, 'month')); ?>,
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: {
                formatter: (value) => { return '₺' + (value/1000).toFixed(1) + 'k' }
            }
        },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.2,
                stops: [0, 90, 100]
            }
        },
        grid: {
            borderColor: '#f3f4f6',
            strokeDashArray: 4,
        },
        tooltip: {
            y: { formatter: (val) => '₺' + val.toLocaleString('tr-TR') }
        }
    };
    new ApexCharts(document.querySelector("#financialChart"), financialOptions).render();

    // 2. Student Chart (Donut)
    const studentGrades = <?php echo json_encode($studentGrades); ?>;
    const studentOptions = {
        series: Object.values(studentGrades),
        labels: Object.keys(studentGrades).map(k => k + '. Sınıf'),
        chart: {
            type: 'donut',
            height: 280,
            fontFamily: "'Montserrat', sans-serif"
        },
        colors: ['#5e72e4', '#2dce89', '#11cdef', '#fb6340', '#f5365c'], // Argone Colors
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Toplam',
                            formatter: (w) => w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                        }
                    }
                }
            }
        },
        legend: { position: 'bottom' },
        dataLabels: { enabled: false }
    };
    if (Object.keys(studentGrades).length > 0) {
        new ApexCharts(document.querySelector("#studentChart"), studentOptions).render();
    } else {
        document.querySelector("#studentChart").innerHTML = '<p class="text-center text-gray-500 py-10">Veri yok</p>';
    }

    // 3. Payment Status Chart (Bar)
    const paymentStats = <?php echo json_encode($paymentStats); ?>;
    const paymentOptions = {
        series: [{
            name: 'Adet',
            data: [paymentStats.paid, paymentStats.partial, paymentStats.pending, paymentStats.overdue]
        }],
        chart: {
            type: 'bar',
            height: 250,
            toolbar: { show: false },
            fontFamily: "'Montserrat', sans-serif"
        },
        colors: ['#2dce89', '#fb6340', '#adb5bd', '#f5365c'], // Green, Orange, Gray, Red
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: true,
                barHeight: '50%',
                distributed: true // Multi-color
            }
        },
        dataLabels: { enabled: true },
        xaxis: {
            categories: ['Ödendi', 'Kısmen', 'Bekleyen', 'Gecikmiş'],
        },
        legend: { show: false }, 
    };
    new ApexCharts(document.querySelector("#paymentChart"), paymentOptions).render();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\cocukkulubu_kopya\resources\views/dashboard/index.blade.php ENDPATH**/ ?>