<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Çocuk Kulübü'); ?> - Öğrenci Yönetim Sistemi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        /* Referans Tasarımın Arka Planı - Light Version */
        body {
            background-color: #f8fafc; /* Slate-50 */
            background-image: 
                radial-gradient(at 0% 0%, hsla(215, 28%, 90%, 1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(255, 39%, 90%, 1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339, 49%, 95%, 1) 0, transparent 50%);
            background-size: cover;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        /* Typography Defaults for Main Content (Excluding Sidebar) */
        .font-roboto h1, .font-roboto h2, .font-roboto h3, .font-roboto h4, .font-roboto h5, .font-roboto h6 {
            font-family: 'Montserrat', sans-serif;
        }

        /* Scrollbar Özelleştirme (Opsiyonel ama şık durur) */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="text-gray-800 h-screen overflow-hidden flex">

    <div id="backdrop" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden glass-backdrop transition-opacity"></div>

    <!-- Sidebar (Hidden for Veli, and for Calisan on Dashboard) -->
    <?php if(auth()->user()->role !== 'veli' && !(auth()->user()->role === 'calisan' && request()->routeIs('dashboard.index'))): ?>
    <aside id="sidebar" class="bg-gray-100 border-r border-gray-300 w-72 fixed lg:static inset-y-0 left-0 z-30 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 flex flex-col h-full shadow-xl lg:shadow-none text-gray-700 overflow-hidden">
        
        <a class="flex items-center w-full px-3 mt-3" href="<?php echo e(route('dashboard.index')); ?>">
            <?php if($globalSettings['logo_path'] ?? null): ?>
                 <img src="<?php echo e(asset('storage/' . $globalSettings['logo_path'])); ?>" class="w-8 h-8 rounded-full object-cover" alt="Logo">
            <?php else: ?>
                <svg class="w-8 h-8 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M11 17a1 1 0 001.447.894l4-2A1 1 0 0017 15V9.236a1 1 0 00-1.447-.894l-4 2a1 1 0 00-.553.894V17zM15.211 6.276a1 1 0 000-1.788l-4.764-2.382a1 1 0 00-.894 0L4.789 4.488a1 1 0 000 1.788l4.764 2.382a1 1 0 00.894 0l4.764-2.382zM4.447 8.342A1 1 0 003 9.236V15a1 1 0 00.553.894l4 2A1 1 0 009 17v-5.764a1 1 0 00-.553-.894l-4-2z" />
                </svg>
            <?php endif; ?>
            <span class="ml-2 text-sm font-bold text-gray-900"><?php echo e($globalSettings['institution_name'] ?? 'Çocuk Kulübü'); ?></span>
        </a>

        <!-- Navigation Section -->
        <div class="w-full px-2 mt-4 flex-1 overflow-y-auto custom-scrollbar">
            <div class="flex flex-col items-center w-full border-t border-gray-300 pt-3">
                
                <a class="flex items-center w-full h-12 px-3 mt-2 rounded transition-colors <?php echo e(request()->routeIs('dashboard.*') ? 'bg-gray-300 text-gray-900' : 'hover:bg-gray-300 hover:text-gray-900'); ?>" href="<?php echo e(route('dashboard.index')); ?>">
                    <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="ml-2 text-sm font-medium">Panel</span>
                </a>

                <!-- Students: Admin & Calisan Only -->
                <?php if(auth()->check() && in_array(auth()->user()->role, ['admin', 'calisan'])): ?>
                <a class="flex items-center w-full h-12 px-3 mt-2 rounded transition-colors <?php echo e(request()->routeIs('students.*') ? 'bg-gray-300 text-gray-900' : 'hover:bg-gray-300 hover:text-gray-900'); ?>" href="<?php echo e(route('students.index')); ?>">
                    <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="ml-2 text-sm font-medium">Öğrenciler</span>
                </a>
                <?php endif; ?>

                <!-- Academy: Visible to All (Label Logic included) -->
                <?php if(auth()->check()): ?>
                <a class="flex items-center w-full h-12 px-3 mt-2 rounded transition-colors <?php echo e(request()->routeIs('academy.*') ? 'bg-purple-100 text-purple-700 font-semibold' : 'hover:bg-gray-300 hover:text-gray-900'); ?>" href="<?php echo e(route('academy.index')); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-current" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span class="ml-2 text-sm font-medium"><?php echo e(auth()->user()->role == 'veli' ? 'Ders Programı' : 'Akademi'); ?></span>
                </a>
                <?php endif; ?>

                <!-- Teachers Link (Child of Academy) - Admin Only for Salaries -->
                <?php if(auth()->user()->role === 'admin'): ?>
                <a class="flex items-center w-full h-10 px-3 mt-1 ml-4 rounded transition-colors <?php echo e(request()->routeIs('teachers.*') ? 'text-purple-700 font-medium' : 'text-gray-500 hover:text-gray-900'); ?>" href="<?php echo e(route('teachers.index')); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="ml-2 text-sm">Öğretmenler</span>
                </a>
                <?php endif; ?>
                
                <!-- Meal Menu: Visible to All -->
                <?php if(auth()->check()): ?>
                <a class="flex items-center w-full h-10 px-3 mt-1 ml-4 rounded transition-colors <?php echo e(request()->routeIs('academy.meals.*') ? 'text-purple-700 font-medium' : 'text-gray-500 hover:text-gray-900'); ?>" href="<?php echo e(route('academy.meals.index')); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                         <!-- Using utensil icon --> 
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" opacity="0" /> 
                         <!-- Overwrite with better icon if needed, using simple academic icon for now or copy fork/knife path -->
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13h18M5 13a2 2 0 00-2 2v2a2 2 0 002 2h14a2 2 0 002-2v-2a2 2 0 00-2-2H5zm0 0V5a2 2 0 012-2h14a2 2 0 012 2v8" />
                    </svg>
                    <span class="ml-2 text-sm">Yemek Menüsü</span>
                </a>
                <?php endif; ?>

                <!-- Payments: Admin & Calisan Only -->
                <?php if(auth()->check() && in_array(auth()->user()->role, ['admin', 'calisan'])): ?>
                <a class="flex items-center w-full h-12 px-3 mt-2 rounded transition-colors <?php echo e(request()->routeIs('payments.*') ? 'bg-gray-300 text-gray-900' : 'hover:bg-gray-300 hover:text-gray-900'); ?>" href="<?php echo e(route('payments.general')); ?>">
                    <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="ml-2 text-sm font-medium">Ödemeler</span>
                </a>
                <?php endif; ?>

            </div>

            <!-- Settings: Admin & Calisan Only -->
            <?php if(auth()->check() && in_array(auth()->user()->role, ['admin', 'calisan'])): ?>
            <div class="flex flex-col items-center w-full mt-2 border-t border-gray-300 pt-2">
                <a class="relative flex items-center w-full h-12 px-3 mt-2 rounded transition-colors <?php echo e(request()->routeIs('settings.*') ? 'bg-gray-300 text-gray-900' : 'hover:bg-gray-300 hover:text-gray-900'); ?>" href="<?php echo e(route('settings.index')); ?>">
                    <svg class="w-6 h-6 stroke-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="ml-2 text-sm font-medium">Ayarlar</span>
                    <?php if(request()->routeIs('settings.*')): ?>
                        <span class="absolute top-0 left-0 w-2 h-2 mt-2 ml-2 bg-indigo-500 rounded-full"></span>
                    <?php endif; ?>
                </a>
            </div>
            <?php endif; ?>
        </div>
        </div>
        </nav>
        </a>
        
        <!-- User/Account Section -->
        <a class="flex items-center justify-center w-full h-16 mt-auto bg-gray-200 hover:bg-gray-300 hover:text-gray-900 transition-colors cursor-default" href="#">
            <div class="flex items-center w-full px-3 gap-3">
                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs ring-2 ring-white">
                    <?php echo e(substr(Auth::user()->name ?? 'A', 0, 1)); ?>

                </div>
                <div class="flex-1 min-w-0 text-left">
                    <p class="text-xs font-semibold text-gray-800 truncate"><?php echo e(Auth::user()->name ?? 'Admin'); ?></p>
                    <p class="text-[10px] text-gray-500 truncate">Yönetici</p>
                </div>
            </div>
        </a>
    </aside>
    <?php endif; ?>
    
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden relative font-roboto">
        
        <header class="h-20 flex items-center justify-between px-6 lg:px-8 bg-white/80 backdrop-blur-md border-b border-white/20 sticky top-0 z-10">
            
            <button id="mobileMenuBtn" class="lg:hidden p-2 text-gray-600 rounded-lg hover:bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div class="hidden lg:block">
                <?php if(auth()->check() && auth()->user()->role === 'veli' && auth()->user()->students->isNotEmpty()): ?>
                    <?php 
                        $studentName = auth()->user()->students->first()->full_name;
                        // Or iterate if multiple
                    ?>
                    <h2 class="text-2xl font-bold text-gray-800"><?php echo e($studentName); ?>'in Velisi</h2>
                    <p class="text-sm text-gray-500">Hoş geldiniz, öğrencinizin durumunu buradan takip edebilirsiniz.</p>
                <?php else: ?>
                    <h2 class="text-2xl font-bold text-gray-800"><?php echo $__env->yieldContent('title'); ?></h2>
                    <p class="text-sm text-gray-500">Hoş geldin, bugünün raporları hazır.</p>
                <?php endif; ?>
            </div>

            <div class="flex items-center gap-4 ml-auto">
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-white border border-red-100 text-red-500 rounded-xl hover:bg-red-50 transition-colors font-medium text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Çıkış</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 lg:p-8">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('backdrop');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');

        function toggleSidebar() {
            if (!sidebar) return;
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) {
                // Open Sidebar
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                setTimeout(() => {
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                }, 10);
            } else {
                // Close Sidebar
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.remove('opacity-100');
                backdrop.classList.add('opacity-0');
                setTimeout(() => {
                    if (sidebar.classList.contains('-translate-x-full')) {
                        backdrop.classList.add('hidden');
                    }
                }, 300);
            }
        }

        if (mobileMenuBtn && sidebar) {
            mobileMenuBtn.addEventListener('click', toggleSidebar);
        }
        if (backdrop && sidebar) {
            backdrop.addEventListener('click', toggleSidebar);
        }

        // Global Modal Helpers
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if(modal) {
                modal.classList.remove('hidden');
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if(modal) {
                modal.classList.add('hidden');
            }
        }
        
        // Close on escape
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                const modals = document.querySelectorAll('[role="dialog"]');
                modals.forEach(modal => {
                    if (!modal.classList.contains('hidden')) {
                        modal.classList.add('hidden');
                    }
                });
            }
        });
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\cocukkulubu_kopya\resources\views/layouts/app.blade.php ENDPATH**/ ?>