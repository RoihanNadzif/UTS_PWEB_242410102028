{{-- Alert Component - resources/views/components/alert.blade.php --}}
@if (session('success'))
    <div class="mb-4 px-4 py-3 bg-green-500 text-white rounded-lg text-center shadow-md">
        ✅ {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 px-4 py-3 bg-red-500 text-white rounded-lg text-center shadow-md">
        ⚠️ {{ session('error') }}
    </div>
@endif

@if (session('info'))
    <div class="mb-4 px-4 py-3 bg-blue-500 text-white rounded-lg text-center shadow-md">
        ℹ️ {{ session('info') }}
    </div>
@endif
