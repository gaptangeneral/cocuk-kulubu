@extends('layouts.app')

@section('title', 'Ödemeler')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">💰 Ödemeler</h1>
        <p class="text-gray-600 mt-1">Tüm öğrenci ödemelerini görüntüleyin ve yönetin</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <!-- Toplam Tutar -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Toplam Tutar</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">₺{{ number_format($totalAmount, 2, ',', '.') }}</h3>
                </div>
                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Toplam Ödenen -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Toplam Ödenen</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-1">₺{{ number_format($totalPaid, 2, ',', '.') }}</h3>
                </div>
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Kalan Borç -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Kalan Borç</p>
                    <h3 class="text-2xl font-bold text-red-600 mt-1">₺{{ number_format($totalRemaining, 2, ',', '.') }}</h3>
                </div>
                <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Toplam Gider -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Personel Gideri</p>
                    <h3 class="text-2xl font-bold text-orange-600 mt-1">₺{{ number_format($totalExpenses, 2, ',', '.') }}</h3>
                </div>
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Net Kasa -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Net Kasa</p>
                    <h3 class="text-2xl font-bold {{ $netBalance >= 0 ? 'text-gray-800' : 'text-red-600' }} mt-1">₺{{ number_format($netBalance, 2, ',', '.') }}</h3>
                </div>
                <div class="w-12 h-12 {{ $netBalance >= 0 ? 'bg-indigo-50 text-indigo-600' : 'bg-red-50 text-red-600' }} rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                <button onclick="filterInstallments('all')" class="filter-btn px-4 py-2 rounded-lg transition-colors bg-[#5e72e4] text-white text-sm" data-filter="all">
                    Tümü
                </button>
                <button onclick="filterInstallments('odenmedi')" class="filter-btn px-4 py-2 rounded-lg transition-colors bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm" data-filter="odenmedi">
                    Ödenmedi
                </button>
                <button onclick="filterInstallments('kismen_odendi')" class="filter-btn px-4 py-2 rounded-lg transition-colors bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm" data-filter="kismen_odendi">
                    Kısmen
                </button>
                <button onclick="filterInstallments('odendi')" class="filter-btn px-4 py-2 rounded-lg transition-colors bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm" data-filter="odendi">
                    Ödendi
                </button>
                <button onclick="filterInstallments('overdue')" class="filter-btn px-4 py-2 rounded-lg transition-colors bg-gray-100 text-gray-700 hover:bg-gray-200 text-sm" data-filter="overdue">
                    Gecikmiş
                </button>
            </div>
            <button onclick="refreshInstallments()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-3 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 w-full md:w-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Yenile
            </button>
        </div>
    </div>

    <!-- Desktop Table View -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden hidden md:block">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Öğrenci</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Taksit No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Vade Tarihi</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tutar</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ödenen</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kalan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Durum</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">İşlem</th>
                    </tr>
                </thead>
                <tbody id="installmentsTableBody">
                    @forelse($installments as $installment)
                        @php
                            $amount = (float)$installment->amount;
                            $paid = (float)$installment->paid_amount;
                            $remaining = $amount - $paid;
                            $today = now();
                            $termDate = \Carbon\Carbon::parse($installment->term_date);
                            $isOverdue = $termDate->lt($today) && $installment->status !== 'odendi';
                        @endphp

                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors installment-row" 
                            data-status="{{ $installment->status }}" 
                            data-overdue="{{ $isOverdue ? '1' : '0' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex-shrink-0 w-10 h-10 bg-[#5e72e4] bg-opacity-10 rounded-full flex items-center justify-center">
                                        <span class="text-[#5e72e4] font-semibold text-sm">
                                            {{ (optional($installment->student)->full_name ?? '-')[0] ?? '-' }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ optional($installment->student)->full_name ?? 'Silinmiş Öğrenci' }}</p>
                                        <p class="text-xs text-gray-500">{{ optional($installment->student)->grade_level ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $installment->installment_no ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $installment->term_date }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-800">₺{{ number_format($amount, 2, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-green-600">₺{{ number_format($paid, 2, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-red-600">₺{{ number_format($remaining, 2, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($installment->status === 'odendi')
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Ödendi</span>
                                @elseif($installment->status === 'kismen_odendi')
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Kısmen Ödendi</span>
                                @elseif($isOverdue)
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Gecikmiş</span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Bekliyor</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($remaining > 0)
                                    <button onclick="openPaymentForm({{ $installment->id }}, {{ $remaining }})" class="px-3 py-1 text-xs font-medium bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                                        Ödeme Al
                                    </button>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-400 rounded-lg">Tamamlandı</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="text-gray-500 text-lg">Henüz taksit kaydı bulunmuyor.</p>
                                    <p class="text-gray-400 text-sm mt-1">Öğrenciler için taksit planı oluşturun.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-4">
        @forelse($installments as $installment)
            @php
                $amount = (float)$installment->amount;
                $paid = (float)$installment->paid_amount;
                $remaining = $amount - $paid;
                $today = now();
                $termDate = \Carbon\Carbon::parse($installment->term_date);
                $isOverdue = $termDate->lt($today) && $installment->status !== 'odendi';
            @endphp
            
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100 installment-row"
                 data-status="{{ $installment->status }}" 
                 data-overdue="{{ $isOverdue ? '1' : '0' }}">
                
                <!-- Header: Student & Status -->
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#5e72e4] bg-opacity-10 rounded-full flex items-center justify-center text-[#5e72e4] font-bold text-sm">
                            {{ (optional($installment->student)->full_name ?? '-')[0] ?? '-' }}
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">{{ optional($installment->student)->full_name ?? 'Silinmiş Öğrenci' }}</h4>
                            <p class="text-xs text-gray-500">{{ optional($installment->student)->grade_level ?? '' }}</p>
                        </div>
                    </div>
                    <div>
                        @if($installment->status === 'odendi')
                            <span class="px-2 py-1 text-xs font-bold rounded bg-green-100 text-green-800">Ödendi</span>
                        @elseif($installment->status === 'kismen_odendi')
                            <span class="px-2 py-1 text-xs font-bold rounded bg-yellow-100 text-yellow-800">Kısmen</span>
                        @elseif($isOverdue)
                            <span class="px-2 py-1 text-xs font-bold rounded bg-red-100 text-red-800">Gecikmiş</span>
                        @else
                            <span class="px-2 py-1 text-xs font-bold rounded bg-gray-100 text-gray-800">Bekliyor</span>
                        @endif
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs">Taksit No</p>
                        <p class="font-semibold text-gray-700">{{ $installment->installment_no }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs">Vade Tarihi</p>
                        <p class="font-semibold text-gray-700">{{ $installment->term_date }}</p>
                    </div>
                </div>

                <!-- Financials -->
                <div class="bg-gray-50 rounded-lg p-3 mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-500 text-xs">Toplam Tutar</span>
                        <span class="font-semibold text-gray-800">₺{{ number_format($amount, 2, ',', '.') }}</span>
                    </div>
                     <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-500 text-xs">Ödenen</span>
                        <span class="font-semibold text-green-600">₺{{ number_format($paid, 2, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                        <span class="text-gray-700 text-xs font-bold">Kalan Borç</span>
                        <span class="font-bold text-red-600">₺{{ number_format($remaining, 2, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                @if($remaining > 0)
                    <button onclick="openPaymentForm({{ $installment->id }}, {{ $remaining }})" class="w-full py-2.5 bg-green-500 hover:bg-green-600 text-white font-bold rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                        <span>Ödeme Al</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    </button>
                @else
                    <button disabled class="w-full py-2.5 bg-gray-100 text-gray-400 font-bold rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        <span>Ödeme Tamamlandı</span>
                    </button>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-xl shadow-sm p-8 text-center">
                <p class="text-gray-500">Henüz taksit kaydı yok.</p>
            </div>
        @endforelse
    </div>
</div>

    <!-- Teacher Expenses Section -->
    <div class="mt-8">
        <h2 class="text-lg font-bold text-gray-800 mb-4 px-2">Personel Giderleri (Öğretmen Ödemeleri)</h2>
        
        <!-- Desktop Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hidden md:block">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-bold text-gray-800">Gider Listesi</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Personel</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tarih</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tür</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tutar</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Açıklama</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $expense)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-600 font-bold text-xs">
                                        {{ substr($expense->user->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-800">{{ $expense->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($expense->payment_date)->format('d.m.Y') }}</td>
                            <td class="px-6 py-4">
                                @if($expense->type == 'salary')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Maaş</span>
                                @elseif($expense->type == 'advance')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Avans</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Prim</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-red-600">-₺{{ number_format($expense->amount, 2, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $expense->description ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">Henüz personel gideri bulunmuyor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden space-y-4">
            @forelse($expenses as $expense)
            <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 font-bold text-sm">
                            {{ substr($expense->user->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">{{ $expense->user->name }}</h4>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($expense->payment_date)->format('d.m.Y') }}</p>
                        </div>
                    </div>
                    <div>
                        @if($expense->type == 'salary')
                            <span class="px-2 py-1 text-xs font-bold rounded bg-blue-100 text-blue-800">Maaş</span>
                        @elseif($expense->type == 'advance')
                            <span class="px-2 py-1 text-xs font-bold rounded bg-yellow-100 text-yellow-800">Avans</span>
                        @else
                            <span class="px-2 py-1 text-xs font-bold rounded bg-purple-100 text-purple-800">Prim</span>
                        @endif
                    </div>
                </div>
                
                <div class="flex justify-between items-center bg-gray-50 rounded-lg p-3">
                    <span class="text-gray-500 text-sm">Tutar</span>
                    <span class="font-bold text-red-600 text-lg">-₺{{ number_format($expense->amount, 2, ',', '.') }}</span>
                </div>
                
                @if($expense->description)
                <div class="mt-3 text-sm text-gray-600">
                    <p class="text-xs text-gray-400">Açıklama</p>
                    <p>{{ $expense->description }}</p>
                </div>
                @endif
            </div>
            @empty
            <div class="bg-white rounded-xl shadow-sm p-6 text-center text-gray-500">
                Henüz personel gideri bulunmuyor.
            </div>
            @endforelse
        </div>
    </div>

<!-- Payment Form Modal -->
<div id="paymentFormModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-800">💵 Ödeme Al</h2>
                <button onclick="closePaymentForm()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
        <form onsubmit="makePayment(event)" class="p-6">
            <input type="hidden" id="paymentInstallmentId">
            
            <div class="mb-4">
                <p class="text-gray-600 mb-2">Kalan Tutar:</p>
                <p id="paymentRemainingAmount" class="text-2xl font-bold text-[#5e72e4]">₺0.00</p>
            </div>
            
            <div class="mb-6">
                <label for="paymentAmount" class="block text-sm font-medium text-gray-700 mb-2">Ödeme Tutarı</label>
                <input type="number" id="paymentAmount" name="paymentAmount" step="0.01" min="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#5e72e4]" required>
            </div>
            
            <div class="flex gap-3">
                <button type="button" onclick="closePaymentForm()" class="flex-1 px-6 py-3 border border-gray-200 rounded-xl text-gray-700 hover:bg-gray-50 transition-colors">
                    İptal
                </button>
                <button type="submit" class="flex-1 px-6 py-3 bg-green-500 hover:bg-green-600 text-white rounded-xl transition-colors">
                    Ödemeyi Al
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

// Filter installments by status
function filterInstallments(filter) {
    const rows = document.querySelectorAll('.installment-row');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Update button styles
    buttons.forEach(function(btn) {
        if (btn.dataset.filter === filter) {
            btn.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
            btn.classList.add('bg-[#5e72e4]', 'text-white');
        } else {
            btn.classList.remove('bg-[#5e72e4]', 'text-white');
            btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
        }
    });
    
    // Filter rows
    rows.forEach(function(row) {
        const status = row.dataset.status;
        const isOverdue = row.dataset.overdue === '1';
        
        let show = false;
        
        if (filter === 'all') {
            show = true;
        } else if (filter === 'overdue') {
            show = isOverdue;
        } else {
            show = status === filter;
        }
        
        row.style.display = show ? '' : 'none';
    });
}

// Refresh installments
function refreshInstallments() {
    window.location.reload();
}

// Open payment form modal
function openPaymentForm(installmentId, remainingAmount) {
    document.getElementById('paymentInstallmentId').value = installmentId;
    document.getElementById('paymentRemainingAmount').textContent = '₺' + remainingAmount.toFixed(2);
    document.getElementById('paymentAmount').value = remainingAmount.toFixed(2);
    document.getElementById('paymentFormModal').classList.remove('hidden');
}

// Close payment form modal
function closePaymentForm() {
    document.getElementById('paymentFormModal').classList.add('hidden');
}

// Make payment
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
            closePaymentForm();
            alert('Ödeme başarıyla alındı.');
            refreshInstallments();
        } else {
            alert(result.message || 'Ödeme işlemi başarısız oldu.');
        }
    } catch (error) {
        console.error('Make payment error:', error);
        alert('Ödeme işlemi sırasında bir hata oluştu.');
    }
}
</script>
@endsection
