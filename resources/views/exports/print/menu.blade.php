@extends('layouts.print')

@section('title', 'Haftalık Yemek Menüsü')

@section('content')
<div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
    <h3 class="font-bold text-lg">{{ $data['plan']['title'] }}</h3>
    @if($data['plan']['notes'])
    <p class="text-sm text-gray-600 mt-1">Notlar: {{ $data['plan']['notes'] }}</p>
    @endif
</div>

<div class="grid grid-cols-5 gap-4">
    @php
        $days = ['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma'];
        $labels = ['Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma'];
        $meals = ['kahvalti' => 'Kahvaltı', 'ogle' => 'Öğle', 'ikindi' => 'İkindi'];
    @endphp

    @foreach($days as $index => $dayKey)
    <div class="border border-gray-300 rounded-lg overflow-hidden">
        <div class="bg-gray-800 text-white p-2 text-center font-bold text-sm">{{ $labels[$index] }}</div>
        <div class="divide-y divide-gray-200">
            @foreach($meals as $mealKey => $mealLabel)
            <div class="p-3">
                <div class="text-xs font-bold text-gray-400 uppercase mb-1">{{ $mealLabel }}</div>
                @php $items = $data['menu'][$dayKey][$mealKey] ?? []; @endphp
                
                @forelse($items as $item)
                <div class="mb-1 text-sm font-semibold text-gray-800">{{ $item['name'] }}</div>
                @if($item['description']) <div class="text-xs text-gray-500">{{ $item['description'] }}</div> @endif
                @empty
                <div class="text-xs text-gray-300 italic">-</div>
                @endforelse
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>
@endsection
