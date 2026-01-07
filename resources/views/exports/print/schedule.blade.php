@extends('layouts.print')

@section('title', 'Haftalık Ders Programı')

@section('content')
@php
    $days = ['pazartesi' => 'Pazartesi', 'sali' => 'Salı', 'carsamba' => 'Çarşamba', 'persembe' => 'Perşembe', 'cuma' => 'Cuma'];
@endphp

<div class="grid grid-cols-5 gap-4">
    @foreach($days as $key => $label)
    <div class="border border-gray-200 rounded-lg overflow-hidden">
        <div class="bg-gray-100 p-2 text-center font-bold border-b border-gray-200">{{ $label }}</div>
        <div class="p-2 space-y-2">
            @forelse($weekly[$key] ?? [] as $lesson)
            <div class="bg-gray-50 p-2 rounded border border-gray-200 text-xs">
                <div class="font-bold text-indigo-700">{{ \Carbon\Carbon::parse($lesson['start_time'])->format('H:i') }} - {{ \Carbon\Carbon::parse($lesson['end_time'])->format('H:i') }}</div>
                <div class="font-semibold text-gray-900 mt-1">{{ $lesson->course->title }}</div>
                <div class="text-gray-500">{{ $lesson->instructor->name ?? 'Belirsiz' }}</div>
                <div class="text-gray-400 mt-0.5">{{ $lesson->classroom->name ?? 'Sınıf Yok' }}</div>
            </div>
            @empty
            <div class="text-center text-gray-300 py-4 italic text-xs">Boş</div>
            @endforelse
        </div>
    </div>
    @endforeach
</div>
@endsection
