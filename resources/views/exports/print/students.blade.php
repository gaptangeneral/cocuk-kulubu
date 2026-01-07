@extends('layouts.print')

@section('title', 'Öğrenci Listesi')

@section('content')
<table class="w-full text-sm text-left">
    <thead>
        <tr class="border-b-2 border-gray-800 text-gray-900">
            <th class="py-2">No</th>
            <th class="py-2">TC Kimlik</th>
            <th class="py-2">Ad Soyad</th>
            <th class="py-2">Okul / Sınıf</th>
            <th class="py-2">Veli Adı</th>
            <th class="py-2">İletişim</th>
            <th class="py-2">Durum</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        @foreach($students as $index => $student)
        <tr>
            <td class="py-3">{{ $index + 1 }}</td>
            <td class="py-3 font-mono text-gray-500">{{ $student->tc_no }}</td>
            <td class="py-3 font-bold">{{ $student->full_name }}</td>
            <td class="py-3">{{ $student->school_name }} - {{ $student->grade_level }}. Sınıf</td>
            <td class="py-3">{{ $student->parent_name }}</td>
            <td class="py-3">{{ $student->parent_phone }}</td>
            <td class="py-3">
                @if($student->status)
                    <span class="text-green-600 font-bold">Aktif</span>
                @else
                    <span class="text-red-600">Pasif</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
