@if (session('success') || session('error') || $errors->any())
    <div x-data="{ show: true }" x-show="show" x-cloak class="mb-4">
        @if (session('success'))
            <div class="flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                <span>{{ session('success') }}</span>
                <button type="button" @click="show = false" class="ml-4 text-emerald-600 hover:text-emerald-900">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="flex items-center justify-between rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm">
                <span>{{ session('error') }}</span>
                <button type="button" @click="show = false" class="ml-4 text-rose-600 hover:text-rose-900">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm">
                <div class="flex items-center justify-between font-medium">
                    <span>Periksa kembali input Anda:</span>
                    <button type="button" @click="show = false" class="ml-4 text-rose-600 hover:text-rose-900">&times;</button>
                </div>
                <ul class="mt-1 list-disc pl-5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
