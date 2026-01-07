@extends('layouts.app')

@section('title', 'Veli Paneli')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 mt-10">
    
    <!-- Welcome Section -->
    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center">
        <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4 text-indigo-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">Hoş Geldiniz, Sayın {{ auth()->user()->name }}</h1>
        @if(isset($student))
            <p class="text-xl text-indigo-600 mt-2 font-semibold">{{ $student->full_name }}'in Velisi</p>
        @endif
        <p class="text-gray-500 mt-2">Öğrencinizin haftalık yemek menüsünü aşağıda inceleyebilirsiniz.</p>
    </div>

    <!-- Weekly Meal Menu -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6 border-b border-gray-100 pb-4">
            <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                Haftalık Yemek Menüsü
            </h2>
            @if(isset($weeklyPlan))
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium capitalize">
                    {{ \Carbon\Carbon::parse($weeklyPlan->week_start_date)->locale('tr')->isoFormat('D MMM') }} - {{ \Carbon\Carbon::parse($weeklyPlan->week_end_date)->locale('tr')->isoFormat('D MMM Y') }}
                </span>
            @endif
        </div>

        @if(isset($formattedMenu) && count($formattedMenu) > 0)
            <div class="flex overflow-x-auto pb-4 gap-4 snap-x lg:grid lg:grid-cols-5 lg:overflow-visible lg:pb-0 scrollbar-hide">
                @foreach(['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma'] as $day)
                    @php
                        // Check if it's today (simple turkish check or carbon check)
                        $isToday = \Carbon\Carbon::now()->locale('tr')->dayName === Str::ucfirst($day) || \Carbon\Carbon::now()->locale('tr')->dayName === $day;
                        // Manual mapping fallback if locale varies
                        $trDays = [
                            'Monday' => 'pazartesi', 'Tuesday' => 'sali', 'Wednesday' => 'carsamba', 
                            'Thursday' => 'persembe', 'Friday' => 'cuma', 'Saturday' => 'cumartesi', 'Sunday' => 'pazar'
                        ];
                        $todayEnglish = \Carbon\Carbon::now()->format('l');
                        $isToday = ($trDays[$todayEnglish] ?? '') === $day;
                    @endphp
                    <div class="min-w-[85%] sm:min-w-[45%] lg:min-w-0 snap-center bg-gray-50 rounded-xl p-4 border {{ $isToday ? 'border-orange-400 ring-1 ring-orange-200 shadow-md bg-white' : 'border-gray-200' }}">
                        <h3 class="text-center font-bold {{ $isToday ? 'text-orange-600' : 'text-gray-700' }} mb-3 capitalize border-b {{ $isToday ? 'border-orange-100' : 'border-gray-200' }} pb-2 flex items-center justify-center gap-2">
                            {{ $day }}
                            @if($isToday)
                                <span class="bg-orange-100 text-orange-600 text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider">Bugün</span>
                            @endif
                        </h3>
                        <div class="space-y-4">
                            @php
                                $dayData = $formattedMenu[$day] ?? [];
                                $hasMeals = false;
                            @endphp
                            
                            @foreach(['kahvalti', 'ogle', 'ikindi', 'aksam'] as $timeKey)
                                @if(!empty($dayData[$timeKey]))
                                    @php $hasMeals = true; @endphp
                                    @foreach($dayData[$timeKey] as $meal)
                                        <div class="text-sm border-b {{ $isToday ? 'border-orange-50' : 'border-gray-200' }} last:border-0 pb-2 last:pb-0">
                                            <span class="block text-xs text-gray-500 font-semibold uppercase mb-1">
                                                {{ $timeKey == 'kahvalti' ? 'Kahvaltı' : ($timeKey == 'ogle' ? 'Öğle' : ($timeKey == 'ikindi' ? 'İkindi' : 'Akşam')) }}
                                            </span>
                                            <div class="text-gray-800 font-medium">{{ $meal['name'] ?? '' }}</div>
                                            @if(!empty($meal['description']))
                                                <div class="text-xs text-gray-500">{{ $meal['description'] }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif
                            @endforeach

                            @if(!$hasMeals)
                                <div class="text-center text-gray-400 text-sm py-4">Menü girilmemiş</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-10 text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p>Bu hafta için henüz bir yemek menüsü yayınlanmamıştır.</p>
            </div>
        @endif
    </div>

</div>
@endsection
