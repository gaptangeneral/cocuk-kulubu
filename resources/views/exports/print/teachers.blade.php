@extends('layouts.print')

@section('title', 'Öğretmen Listesi')

@section('content')
<table class="w-full text-sm text-left">
    <thead>
        <tr class="border-b-2 border-gray-800 text-gray-900">
            <th class="py-2">No</th>
            <th class="py-2">Ad Soyad</th>
            <th class="py-2">E-Posta</th>
            <th class="py-2">Telefon</th>
            <th class="py-2">Branş</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        @forelse($teachers as $index => $teacher)
        <tr>
            <td class="py-3">{{ $index + 1 }}</td>
            <td class="py-3 font-bold">{{ $teacher->name }}</td>
            <td class="py-3 text-gray-600">{{ $teacher->email }}</td>
            <td class="py-3">{{ $teacher->phone ?? '-' }}</td>
            <td class="py-3">{{ $teacher->branch ?? 'Genel' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="py-4 text-center text-gray-500">Kayıtlı öğretmen bulunamadı.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
