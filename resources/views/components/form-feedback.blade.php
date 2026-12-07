@props([
    'title' => 'Data belum dapat diproses',
])

@php
    $validationMessages = $errors->all();
    $sessionError = session('error');
    $sessionSuccess = session('success');
    $hasError = count($validationMessages) > 0 || filled($sessionError);
@endphp

@if($hasError || filled($sessionSuccess))
    <div
        id="form-feedback"
        class="{{ $hasError ? 'border-red-200 bg-red-50 text-red-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }} rounded-2xl border px-5 py-4 shadow-sm"
        role="{{ $hasError ? 'alert' : 'status' }}"
        aria-live="{{ $hasError ? 'assertive' : 'polite' }}"
        tabindex="-1"
    >
        @if($hasError)
            <div class="flex items-start gap-3">
                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-500 text-sm font-black text-white">!</span>
                <div class="min-w-0">
                    <p class="text-sm font-black">{{ $title }}</p>
                    <p class="mt-1 text-xs leading-relaxed text-red-700">
                        Periksa kembali data berikut sebelum mencoba lagi.
                    </p>

                    @if(filled($sessionError))
                        <p class="mt-3 rounded-xl bg-white/70 px-3 py-2 text-xs font-semibold leading-relaxed text-red-700">
                            {{ $sessionError }}
                        </p>
                    @endif

                    @if(count($validationMessages) > 0)
                        <ul class="mt-3 list-disc space-y-1 pl-5 text-xs font-medium leading-relaxed">
                            @foreach($validationMessages as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        @else
            <div class="flex items-start gap-3">
                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-black">Berhasil</p>
                    <p class="mt-1 text-xs font-medium leading-relaxed">{{ $sessionSuccess }}</p>
                </div>
            </div>
        @endif
    </div>
@endif
