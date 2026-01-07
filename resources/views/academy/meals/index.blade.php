@extends('layouts.app')

@section('title', 'Yemek Menüsü')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">🍽️ Yemek Menüsü Planlama</h1>
            <p class="text-gray-600 mt-1">Haftalık yemek listelerini oluşturun ve yayınlayın</p>
        </div>
        <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
             <a href="{{ route('print.menu') }}" target="_blank" class="w-full md:w-auto justify-center px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 flex items-center gap-2 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Menüyü İndir
            </a>
             <button onclick="openMealItemModal()" class="w-full md:w-auto justify-center px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 flex items-center gap-2 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Yeni Yemek Ekle
            </button>
            <button onclick="openCreatePlanModal()" class="w-full md:w-auto justify-center px-5 py-2.5 bg-primary hover:bg-primaryHover text-white font-medium rounded-xl shadow-lg shadow-indigo-200 flex items-center gap-2 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Yeni Hafta Planla
            </button>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button onclick="switchTab('weekly')" id="tab-weekly" class="border-primary text-primary whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Haftalık Menü
            </button>
            <button onclick="switchTab('items')" id="tab-items" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                Yemek Listesi
            </button>
        </nav>
    </div>

    <!-- Content: Weekly Menu -->
    <div id="content-weekly" class="space-y-6">
        <!-- Status Bar -->
        <!-- Status Bar -->
        <div id="plan-status-bar" class="hidden bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex flex-col md:flex-row gap-4 items-stretch md:items-center justify-between">
            <div class="flex flex-col md:flex-row items-stretch md:items-center gap-4 w-full md:w-auto">
                <div class="relative w-full md:w-auto">
                    <select id="plan-selector" onchange="onPlanSelectChange()" class="w-full md:w-auto pl-10 pr-8 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm font-medium focus:ring-primary focus:border-primary appearance-none cursor-pointer md:min-w-[240px]">
                        <!-- Populated by JS -->
                    </select>
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                
                <div class="hidden md:block h-8 w-px bg-gray-200"></div>

                <!-- Removed Title and Status Display per User Request -->
            </div>
            
            <div class="flex gap-2 w-full md:w-auto justify-center md:justify-end">
                <button onclick="deleteCurrentPlan()" class="px-4 py-2 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Sil
                </button>
                <button onclick="publishCurrentPlan()" id="btn-publish" class="hidden px-4 py-2 bg-green-50 text-green-700 hover:bg-green-100 rounded-lg text-sm font-medium transition-colors">
                    Yayınla
                </button>
                <div id="published-badge" class="hidden px-4 py-2 bg-green-100 text-green-800 rounded-lg text-sm font-bold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    YAYINDA
                </div>
            </div>
        </div>

        <!-- Meal Grid -->
        <div id="weekly-grid" class="flex flex-col gap-6">
            <!-- Populated by JS -->
            <div class="text-center py-12 text-gray-500">Yükleniyor...</div>
        </div>
    </div>

    <!-- Content: Meal Items -->
    <div id="content-items" class="hidden space-y-6">
        <!-- Filters -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex flex-wrap gap-4 items-center justify-between">
            <div class="relative w-full md:w-64">
                <input type="text" id="item-search" placeholder="Yemek ara..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
            <div class="flex gap-2">
                <select id="filter-category" onchange="fetchMealItems()" class="bg-gray-50 border border-gray-200 text-gray-700 text-sm rounded-lg focus:ring-primary focus:border-primary block p-2.5">
                    <option value="">Tüm Kategoriler</option>
                    <!-- Populated JS -->
                </select>
            </div>
        </div>

        <!-- Items Grid -->
        <div id="meal-items-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Populated JS -->
        </div>
    </div>
</div>

<!-- Modal: Add Meal to Plan -->
<div id="addMealModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 transition-opacity" onclick="closeModal('addMealModal')"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all w-full max-w-md">
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Menüye Yemek Ekle</h3>
                    <button onclick="closeModal('addMealModal')" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form id="addMealForm" onsubmit="submitAddToPlan(event)">
                    <input type="hidden" name="plan_id" id="modalPlanId">
                    <input type="hidden" name="day_of_week" id="modalDay">
                    <input type="hidden" name="meal_time" id="modalMealTime">
                    
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="text-sm text-gray-500 mb-2">Seçilen Gün ve Öğün</p>
                            <div class="px-3 py-2 bg-gray-50 rounded-lg text-sm font-medium text-gray-800 flex gap-2">
                                <span id="displayDay" class="capitalize"></span> / <span id="displayTime" class="capitalize"></span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Yemek Seçin</label>
                            <select name="meal_item_id" id="modalMealItemId" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none appearance-none">
                                <option value="">Seçiniz...</option>
                                <!-- Async Populated -->
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Porsiyon Notu (Opsiyonel)</label>
                            <input type="text" name="portion_note" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none" placeholder="Örn: Yarım porsiyon">
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-3 flex justify-end gap-3 rounded-b-2xl">
                        <button type="button" onclick="closeModal('addMealModal')" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-50">İptal</button>
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primaryHover">Ekle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Create New Item -->
<div id="mealItemModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 transition-opacity" onclick="closeModal('mealItemModal')"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all w-full max-w-md">
                 <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Yeni Yemek Tanımla</h3>
                    <button onclick="closeModal('mealItemModal')" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form id="createItemForm" onsubmit="submitNewItem(event)">
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Yemek Adı</label>
                            <input type="text" name="name" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                            <div class="flex gap-2">
                                <select name="category_id" id="newItemCategory" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none appearance-none">
                                    <!-- Populated JS -->
                                </select>
                                <button type="button" onclick="toggleNewCategoryInput()" class="px-3 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition-colors border border-indigo-100 font-bold text-lg" title="Yeni Kategori Ekle">+</button>
                            </div>
                            <div id="new-category-input-container" class="hidden mt-2 flex gap-2">
                                <input type="text" id="new-category-name" placeholder="Kategori Adı" class="flex-1 px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none">
                                <button type="button" onclick="submitNewCategory()" class="px-3 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 text-sm font-medium">Kaydet</button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Açıklama</label>
                            <textarea name="description" rows="2" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary focus:bg-white transition-all outline-none resize-none"></textarea>
                        </div>
                        <div class="flex items-center gap-2">
                             <input type="checkbox" name="is_vegetarian" id="isVeg" class="rounded text-primary focus:ring-primary">
                             <label for="isVeg" class="text-sm text-gray-700">Vejetaryen</label>
                        </div>
                    </div>
                     <div class="bg-gray-50 px-6 py-3 flex justify-end gap-3 rounded-b-2xl">
                        <button type="button" onclick="closeModal('mealItemModal')" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-50">İptal</button>
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primaryHover">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Create New Plan -->
<div id="createPlanModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900/50 transition-opacity" onclick="closeModal('createPlanModal')"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all w-full max-w-sm">
                <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Yeni Plan Oluştur</h3>
                    <button onclick="closeModal('createPlanModal')" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form onsubmit="submitCreatePlan(event)">
                    <div class="p-6 space-y-4">
                        <div class="bg-blue-50 text-blue-700 p-3 rounded-lg text-sm">
                            <p>Lütfen planın başlayacağı <b>Pazartesi</b> gününü seçin.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Başlangıç Tarihi</label>
                            <input type="date" id="newPlanDate" required class="w-full rounded-lg border-gray-200 focus:ring-primary focus:border-primary">
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-3 flex justify-end gap-3 rounded-b-2xl">
                        <button type="button" onclick="closeModal('createPlanModal')" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-50">İptal</button>
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primaryHover">Oluştur</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let currentPlanId = null;
    let cachedItems = [];
    let cachedCategories = [];

    document.addEventListener('DOMContentLoaded', () => {
        fetchCategories();
        fetchMealItems(); 
        fetchAllPlans(); // Load list of plans
        fetchCurrentPlan();
    });

    async function fetchCategories() {
        try {
            const res = await fetch('/api/meal-categories');
            cachedCategories = await res.json();
            
            // Populate category select boxes
            const options = cachedCategories.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
            document.getElementById('filter-category').innerHTML = '<option value="">Tüm Kategoriler</option>' + options;
            document.getElementById('newItemCategory').innerHTML = '<option value="">Seçiniz</option>' + options;
        } catch(e) { console.error(e); }
    }

    // Fetch all plans for the dropdown
    async function fetchAllPlans() {
        try {
            const res = await fetch('/api/meal-plans');
            const plans = await res.json();
            
            const selector = document.getElementById('plan-selector');
            if(selector) {
                // Keep selected value if possible
                const currentVal = selector.value;
                
                let html = '<option value="">Plan Seçin...</option>';
                plans.forEach(p => {
                     // Check if published
                    const isPublished = p.status === 'published';
                    // Format date roughly or use title if available
                    // p.week_start_date is YYYY-MM-DD
                    const dates = new Date(p.week_start_date).toLocaleDateString('tr-TR', {day: 'numeric', month: 'short'});
                    html += `<option value="${p.id}">${dates} - ${p.title || 'İsimsiz'} ${isPublished ? '(Yayında)' : '(Taslak)'}</option>`;
                });
                selector.innerHTML = html;
                
                if(currentVal) selector.value = currentVal;
            }
        } catch(e) { console.error(e); }
    }

    function onPlanSelectChange() {
        const id = document.getElementById('plan-selector').value;
        if(id) fetchPlanById(id);
    }

    async function fetchPlanById(id) {
         try {
            const res = await fetch(`/api/meal-plans/${id}`);
            if(!res.ok) throw new Error('Plan yüklenemedi');
            const data = await res.json();
            renderPlan(data);
         } catch(e) { console.error(e); }
    }

    async function fetchCurrentPlan() {
        const container = document.getElementById('weekly-grid');
        const statusBar = document.getElementById('plan-status-bar');
        
        try {
            const res = await fetch('/api/meal-plans/current');
            if (!res.ok) {
                if(res.status === 404) {
                     container.innerHTML = `
                        <div class="text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <h3 class="text-lg text-gray-600 font-medium">Bu hafta için plan bulunamadı.</h3>
                            <p class="text-gray-500 mb-4">Yukarıdaki menüden başka bir hafta seçebilir veya yeni bir plan oluşturabilirsiniz.</p>
                            <button onclick="openCreatePlanModal()" class="px-4 py-2 bg-primary text-white rounded-lg text-sm">Yeni Hafta Planla</button>
                        </div>
                     `;
                     // Ensure status bar is visible for the dropdown
                     statusBar.classList.remove('hidden');
                     
                     // Reset Status Bar Info - REMOVED
                     // document.getElementById('current-plan-title').textContent = '-';
                     // document.getElementById('current-plan-status').textContent = '-';
                     
                     // Hide actions since no plan is loaded
                     document.getElementById('btn-publish').classList.add('hidden');
                     document.getElementById('published-badge').classList.add('hidden');
                     // Find delete button - it doesn't have an ID, so let's just leave it or improve selection. 
                     // Ideally I should give IDs to delete button.
                     // For now, let's just make sure we set currentPlanId null so delete check fails.
                     currentPlanId = null;
                     return;
                }
                throw new Error('Hata');
            }
            const data = await res.json();
            renderPlan(data);

        } catch(e) { console.error(e); }
    }

    function renderPlan(data) {
        const container = document.getElementById('weekly-grid');
        const statusBar = document.getElementById('plan-status-bar');
        currentPlanId = data.plan.id;

        // Update Header - REMOVED per user request
        // document.getElementById('current-plan-title').textContent = data.plan.title;
        // document.getElementById('current-plan-status').textContent = data.plan.status === 'published' ? 'Yayınlandı' : 'Taslak';
        
        statusBar.classList.remove('hidden');

        // Sync dropdown
        const selector = document.getElementById('plan-selector');
        if(selector) selector.value = currentPlanId;

        // Buttons
        const publishBtn = document.getElementById('btn-publish');
        const badge = document.getElementById('published-badge');
        
        if (data.plan.status === 'draft') {
            publishBtn.classList.remove('hidden');
            badge.classList.add('hidden');
        } else {
            publishBtn.classList.add('hidden');
            badge.classList.remove('hidden');
        }

        // Render Grid
        const dayLabels = {
            'pazartesi': 'Pazartesi', 'sali': 'Salı', 'carsamba': 'Çarşamba', 
            'persembe': 'Perşembe', 'cuma': 'Cuma', 'cumartesi': 'Cumartesi', 'pazar': 'Pazar'
        };
        
        let html = '';
        const daysToShow = ['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma']; // School week usually

        daysToShow.forEach(day => {
            const dayData = data.menu[day] || {};
            
            html += `
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="font-bold text-gray-800 text-lg flex items-center gap-2">
                            <span class="w-2 h-6 rounded-full bg-primary/80 block"></span>
                            ${dayLabels[day]}
                        </h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-gray-100">
            `;

            const times = [
                {key: 'kahvalti', label: 'Kahvaltı', icon: '🍳'}, 
                {key: 'ogle', label: 'Öğle', icon: '🍲'},
                {key: 'ikindi', label: 'İkindi', icon: '🍎'},
                {key: 'aksam', label: 'Akşam', icon: '🌙'} 
            ];

            times.forEach(t => {
                const meals = dayData[t.key] || [];
                
                html += `
                    <div class="p-4 flex flex-col h-full hover:bg-gray-50/50 transition-colors group/col relative">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider flex items-center gap-1.5">
                                <span>${t.icon}</span> ${t.label}
                            </span>
                            <button onclick="openAddMeal('${day}', '${t.key}')" class="text-indigo-600 bg-indigo-50 hover:bg-indigo-100 p-2.5 rounded-lg transition-colors shadow-sm active:scale-95" title="Ekle">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                        
                        <div class="space-y-2 flex-1">
                `;
                
                if (meals.length === 0) {
                    html += `<div class="text-xs text-center text-gray-300 py-4 border-2 border-dashed border-gray-100 rounded-lg">Boş</div>`;
                } else {
                    meals.forEach(m => {
                        html += `
                            <div class="bg-white border border-gray-200 rounded-lg p-2.5 shadow-sm relative group/item hover:border-gray-300 transition-all">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">${m.name}</p>
                                        <p class="text-[10px] text-gray-500 uppercase font-medium">${m.category}</p>
                                    </div>
                                    <button onclick="removeMeal(${currentPlanId}, ${m.id})" class="text-gray-300 hover:text-red-500 opacity-0 group-hover/item:opacity-100 transition-opacity">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                                ${m.description ? `<p class="text-xs text-gray-500 mt-1 line-clamp-1">${m.description}</p>` : ''}
                                ${m.is_vegetarian ? `<span class="absolute bottom-2 right-2 text-[10px] bg-green-100 text-green-700 px-1 rounded">V</span>` : ''}
                            </div>
                        `;
                    });
                }

                html += `</div></div>`;
            });

            html += `</div></div>`;
        });
        
        container.innerHTML = html;
    }

    // --- Inventory Logic ---
    async function fetchMealItems() {
        const cat = document.getElementById('filter-category').value;
        const search = document.getElementById('item-search').value;
        const container = document.getElementById('meal-items-grid');
        
        // Basic url build
        let url = '/api/meal-items?';
        if(cat) url += `category_id=${cat}&`;
        if(search) url += `search=${search}`;

        const res = await fetch(url);
        cachedItems = await res.json();
        
        container.innerHTML = cachedItems.map(item => `
            <div class="bg-white p-4 rounded-xl border border-gray-200 hover:shadow-md transition-shadow flex items-start gap-4">
                <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-xl">
                    ${item.image_url ? `<img src="${item.image_url}" class="w-full h-full object-cover rounded-lg">` : '🍲'}
                </div>
                <div class="flex-1">
                    <div class="flex justify-between">
                        <h4 class="font-bold text-gray-800">${item.name}</h4>
                        <div class="flex gap-1">
                            ${item.is_vegetarian ? '<span class="text-xs bg-green-100 text-green-700 font-bold px-1.5 py-0.5 rounded">V</span>' : ''}
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-0.5">${item.category?.name || 'Kategorisiz'}</p>
                    <p class="text-sm text-gray-600 mt-2 line-clamp-2">${item.description || '-'}</p>
                </div>
            </div>
        `).join('');

        // Populate Add Modal Select as well
        const select = document.getElementById('modalMealItemId');
        select.innerHTML = '<option value="">Seçiniz...</option>' + cachedItems.map(i => `<option value="${i.id}">${i.name} (${i.category?.name})</option>`).join('');
    }
    
    // --- Actions ---
    function openCreatePlanModal() {
        // Reset Date Picker
        const input = document.getElementById('newPlanDate');
        if(input) input.value = '';
        openModal('createPlanModal');
    }

    async function submitCreatePlan(e) {
        e.preventDefault();
        const dateVal = document.getElementById('newPlanDate').value;
        
        if(!dateVal) {
             alert('Lütfen bir tarih seçin.');
             return;
        }

        // Validate Monday
        const d = new Date(dateVal);
        if(d.getDay() !== 1) { // 1 = Monday
             alert('Başlangıç tarihi Pazartesi olmalıdır.');
             return;
        }

        try {
            const res = await fetch('/api/meal-plans', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: JSON.stringify({ week_start_date: dateVal }) 
            });
            const result = await res.json();
            if(result.success) {
                closeModal('createPlanModal');
                alert('Plan başarıyla oluşturuldu!');
                fetchAllPlans(); // Refresh dropdown
                fetchPlanById(result.plan.id); // Load new plan
            } else {
                alert('Hata: ' + result.message);
            }
        } catch(e) { alert('Bir hata oluştu: ' + e); }
    }

    async function deleteCurrentPlan() {
        if(!currentPlanId) return;
        if(!confirm('Bu planı SİLMEK istediğinize emin misiniz? Bu işlem geri alınamaz!')) return;

        try {
             const res = await fetch(`/api/meal-plans/${currentPlanId}`, {
                method: 'DELETE',
                headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
            });
            const result = await res.json();
            if(result.success) {
                alert('Plan silindi.');
                fetchAllPlans();
                fetchCurrentPlan(); // Reload default logic
            } else {
                alert('Hata: ' + result.message);
            }
        } catch(e) { console.error(e); }
    }

    function openAddMeal(day, time) {
        if (!currentPlanId) {
            alert('Önce bir plan oluşturmalısınız.');
            return;
        }
        document.getElementById('modalPlanId').value = currentPlanId;
        document.getElementById('modalDay').value = day;
        document.getElementById('modalMealTime').value = time;
        document.getElementById('displayDay').textContent = day;
        document.getElementById('displayTime').textContent = time;
        
        // Refresh items just in case
        fetchMealItems(); // Or just rely on cache
        openModal('addMealModal');
    }

    async function submitAddToPlan(e) {
        e.preventDefault();
        const fd = new FormData(e.target);
        const planId = fd.get('plan_id');
        
        try {
            const res = await fetch(`/api/meal-plans/${planId}/meals`, {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json'},
                body: fd
            });
            const d = await res.json();
            if(d.success) {
                closeModal('addMealModal');
                fetchPlanById(planId); // Reload SPECIFIC plan
            } else alert('Hata oluştu');
        } catch(e) { console.error(e); }
    }
    
    async function removeMeal(planId, detailId) {
        if(!confirm('Bu yemeği menüden kaldırmak istiyor musunuz?')) return;
        try {
            await fetch(`/api/meal-plans/${planId}/meals/${detailId}`, {
                method: 'DELETE',
                headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
            });
            fetchPlanById(planId); // Reload SPECIFIC plan
        } catch(e) { console.error(e); }
    }
    
    async function publishCurrentPlan() {
        if(!confirm('Planı yayınlamak istediğinize emin misiniz?')) return;
        try {
             await fetch(`/api/meal-plans/${currentPlanId}/publish`, {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
            });
            fetchPlanById(currentPlanId); // Reload SPECIFIC plan
        } catch(e) { console.error(e); }
    }
    
    async function submitNewItem(e) {
        e.preventDefault();
        const fd = new FormData(e.target);
        // handle checkbox
        if(!fd.has('is_vegetarian')) fd.append('is_vegetarian', 0);
        else fd.set('is_vegetarian', 1);

        try {
            const res = await fetch('/api/meal-items', {
                 method: 'POST',
                 headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                 }, // FormData automatically sets Content-Type multipart? No for API expects JSON or handle multipart. 
                 // Controller uses $request->all(), handles both. But better sending JSON if simple.
                 // Let's use form data but Laravel handles it.
                 body: fd
            });
            const d = await res.json();
            if(d.success) {
                closeModal('mealItemModal');
                e.target.reset();
                fetchMealItems();
                alert('Yemek eklendi.');
            }
        } catch(e) { console.error(e); }
    }

    // Tabs
    function switchTab(tab) {
        document.getElementById('content-weekly').classList.add('hidden');
        document.getElementById('content-items').classList.add('hidden');
        document.getElementById('tab-weekly').classList.replace('border-primary', 'border-transparent');
        document.getElementById('tab-weekly').classList.replace('text-primary', 'text-gray-500');
        document.getElementById('tab-items').classList.replace('border-primary', 'border-transparent');
        document.getElementById('tab-items').classList.replace('text-primary', 'text-gray-500');

        document.getElementById('content-' + tab).classList.remove('hidden');
        const btn = document.getElementById('tab-' + tab);
        btn.classList.replace('border-transparent', 'border-primary');
        btn.classList.replace('text-gray-500', 'text-primary');
    }

    // Modal Helpers
    function openMealItemModal() { openModal('mealItemModal'); }

    function toggleNewCategoryInput() {
        const div = document.getElementById('new-category-input-container');
        div.classList.toggle('hidden');
        if(!div.classList.contains('hidden')) {
            document.getElementById('new-category-name').focus();
        }
    }

    async function submitNewCategory() {
        const nameInput = document.getElementById('new-category-name');
        const name = nameInput.value;
        if(!name) {
            alert('Lütfen kategori adı giriniz.');
            return;
        }

        try {
            const res = await fetch('/api/meal-categories', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ name: name })
            });

            const data = await res.json();
            if(data.success) {
                // Refresh categories
                await fetchCategories();
                // Select new category
                const select = document.getElementById('newItemCategory');
                if(select) select.value = data.category.id;
                
                // Reset and hide
                nameInput.value = '';
                toggleNewCategoryInput();
            } else {
                alert('Hata: ' + (data.message || 'Eklenemedi'));
            }
        } catch(e) { console.error(e); alert('Bir hata oluştu'); }
    }
</script>
@endsection
