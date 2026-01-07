@extends('layouts.app')

@section('title', 'Öğretmen Paneli')

@section('content')
<div class="h-full flex flex-col">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Haftalık Ders Programı</h1>
            <p class="text-sm text-gray-500">Bu hafta yapacağınız derslerin listesi.</p>
        </div>
        <div class="text-right">
            <span class="text-sm font-medium text-primary bg-purple-50 px-3 py-1 rounded-full">
                {{ now()->isoFormat('D MMMM YYYY, dddd') }}
            </span>
        </div>
    </div>

    <!-- Full Screen Schedule Container -->
    <div id="schedule-container" class="flex-1 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden relative">
        <div class="absolute inset-0 flex items-center justify-center">
            <span class="text-gray-400 animate-pulse">Program yükleniyor...</span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        fetchTeacherSchedule();
    });

    async function fetchTeacherSchedule() {
        const container = document.getElementById('schedule-container');
        const userId = {{ auth()->id() }};

        try {
            const response = await fetch(`/api/courses/schedule/teacher/${userId}`);
            const data = await response.json();
            
            // Generate Grid
            const days = ['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma', 'cumartesi', 'pazar'];
            const dayLabels = {
                'pazartesi': 'Pazartesi', 'sali': 'Salı', 'carsamba': 'Çarşamba', 
                'persembe': 'Perşembe', 'cuma': 'Cuma', 'cumartesi': 'Cumartesi', 'pazar': 'Pazar'
            };

            let html = '<div class="grid grid-cols-1 lg:grid-cols-5 h-full divide-y lg:divide-y-0 lg:divide-x divide-gray-100">';
            
            // Only show Mon-Fri or all if data exists? 
            // Let's show Mon-Fri standard, + Sat/Sun if they have data? 
            // For simplicity, let's show Mon-Fri standard column layout.
            // If mobile, it stacks.
            
            const displayDays = ['pazartesi', 'sali', 'carsamba', 'persembe', 'cuma'];
            // Check if Sat/Sun has data
            if((data['cumartesi'] && data['cumartesi'].length) || (data['pazar'] && data['pazar'].length)) {
                displayDays.push('cumartesi');
                displayDays.push('pazar');
                // Adjust grid cols to fit? lg:grid-cols-7 might be too small info.
                // Let's stick to flex or scroll validation. For now standard 5 cols.
            }

            displayDays.forEach(day => {
                const sessions = data[day] || [];
                
                html += `
                    <div class="flex flex-col h-full bg-white min-h-[500px]">
                        <div class="p-4 bg-gray-50 border-b border-gray-100 text-center sticky top-0 z-10">
                            <h3 class="font-bold text-gray-800">${dayLabels[day]}</h3>
                            <span class="text-xs text-gray-400">${sessions.length} Ders</span>
                        </div>
                        <div class="flex-1 p-3 space-y-3 overflow-y-auto">
                `;

                if (sessions.length === 0) {
                    html += `
                        <div class="h-full flex flex-col items-center justify-center text-gray-300 opacity-50">
                            <span class="text-2xl opacity-20">☕</span>
                            <span class="text-xs mt-2">Boş Gün</span>
                        </div>
                    `;
                } else {
                    sessions.forEach(s => {
                        const startTime = s.start_time.substring(0, 5);
                        const endTime = s.end_time.substring(0, 5);
                        const courseTitle = s.course?.title || 'Ders';
                        const branchName = s.course?.branch?.name || '-';
                        const classroomName = s.classroom?.name || 'Sınıf Yok';
                         // Randomize color based on course? Or fixed.
                        const colors = ['bg-orange-50 border-orange-100 text-orange-800', 'bg-blue-50 border-blue-100 text-blue-800', 'bg-green-50 border-green-100 text-green-800', 'bg-purple-50 border-purple-100 text-purple-800'];
                        const colorClass = colors[s.id % colors.length];

                        html += `
                            <div class="relative group p-3 rounded-xl border ${colorClass} hover:shadow-md transition-shadow">
                                <div class="flex justify-between items-start mb-1">
                                    <span class="font-bold text-sm">${startTime} - ${endTime}</span>
                                </div>
                                <h4 class="font-bold text-sm leading-tight mb-1">${courseTitle}</h4>
                                <div class="flex items-center gap-1 text-xs opacity-80 mb-1">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                    <span>${classroomName}</span>
                                </div>
                                <div class="text-[10px] uppercase tracking-wider opacity-60 font-semibold">${branchName}</div>
                            </div>
                        `;
                    });
                }

                html += `</div></div>`;
            });
            
            html += '</div>';
            container.innerHTML = html;

        } catch(e) {
            console.error(e);
            container.innerHTML = '<div class="flex items-center justify-center h-full text-red-500">Program yüklenemedi.</div>';
        }
    }
</script>
@endpush
