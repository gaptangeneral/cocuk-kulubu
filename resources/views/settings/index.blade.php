@extends('layouts.app')

@section('title', 'Site Ayarları')

@section('page-title', 'Site Ayarları')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Genel Ayarlar</h2>
            <p class="text-gray-600 mt-1">Kurum bilgilerini ve site ayarlarını buradan yönetebilirsiniz.</p>
        </div>

        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="p-6 space-y-8">
            @csrf
            @method('PUT')

            <!-- Logo Upload -->
            <div>
                <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Kurum Logosu</label>
                <div class="flex items-start space-x-6">
                    <!-- Current Logo Preview -->
                    <div class="flex-shrink-0">
                        @if($globalSettings['logo_path'] ?? null)
                            <img src="{{ asset('storage/' . $globalSettings['logo_path']) }}" alt="Mevcut Logo" class="w-32 h-32 rounded-xl object-cover border-4 border-gray-200 shadow-md">
                        @else
                            <div class="w-32 h-32 rounded-xl bg-gray-200 flex items-center justify-center border-4 border-gray-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </div>

                    <!-- Upload Input -->
                    <div class="flex-1">
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-primary transition-colors">
                            <div class="space-y-1 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="logo" class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-indigo-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
                                        <span>Logo yüklemek için tıklayın</span>
                                        <input id="logo" name="logo" type="file" class="sr-only" accept="image/jpeg,image/png,image/jpg">
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG veya JPEG (Maks. 2MB)</p>
                            </div>
                        </div>
                        @error('logo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Institution Name -->
            <div>
                <label for="institution_name" class="block text-sm font-medium text-gray-700 mb-2">Kurum Adı</label>
                <input
                    type="text"
                    id="institution_name"
                    name="institution_name"
                    value="{{ old('institution_name', $globalSettings['institution_name'] ?? '') }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                    placeholder="Örn: Çocuk Kulübü"
                    required
                >
                @error('institution_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Telefon</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="{{ old('phone', $globalSettings['phone'] ?? '') }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                    placeholder="Örn: 05XX XXX XX XX"
                >
                @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Address -->
            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Adres</label>
                <textarea
                    id="address"
                    name="address"
                    rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent transition-all resize-none"
                    placeholder="Kurum adresi"
                >{{ old('address', $globalSettings['address'] ?? '') }}</textarea>
                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('dashboard.index') }}" class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 font-medium hover:bg-gray-50 transition-all">
                    İptal
                </a>
                <button
                    type="submit"
                    class="px-6 py-3 bg-primary text-white rounded-xl font-medium hover:bg-indigo-600 transition-all shadow-lg hover:shadow-xl flex items-center"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Kaydet
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Logo preview functionality
    const logoInput = document.getElementById('logo');
    const logoPreview = document.querySelector('img[alt="Mevcut Logo"]');

    if (logoInput && logoPreview) {
        logoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    logoPreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
</script>
@endsection
