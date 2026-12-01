@if (session('success'))
    <div class="mb-4 flex items-center justify-between gap-3 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 shadow-sm" role="alert">
        <span class="font-medium">{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="mb-4 flex items-center justify-between gap-3 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 shadow-sm" role="alert">
        <span class="font-medium">{{ session('error') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900 font-bold">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 shadow-sm" role="alert">
        <div class="flex items-center justify-between">
            <span class="font-semibold">Terdapat kesalahan pada input:</span>
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-red-600 hover:text-red-900 font-bold">&times;</button>
        </div>
        <ul class="mt-1.5 list-disc list-inside space-y-0.5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
