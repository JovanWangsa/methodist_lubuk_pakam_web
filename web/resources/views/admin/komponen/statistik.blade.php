{{-- Kartu angka ringkas dasbor. Variabel: $label, $nilai, $ikon, $keterangan (opsional), $tautan (opsional). --}}
<div class="a-kartu flex flex-col gap-space-xs">
    <div class="flex items-center justify-between">
        <p class="font-label-md text-label-md text-on-surface-variant">{{ $label }}</p>
        <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-on-surface-variant">{{ $ikon }}</span>
    </div>
    <p class="font-headline-lg text-headline-lg font-bold text-on-surface tabular-nums">{{ $nilai }}</p>
    @if (! empty($keterangan) || ! empty($tautan))
        <p class="font-body-sm text-body-sm text-on-surface-variant">
            {{ $keterangan ?? '' }}
            @if (! empty($tautan))<a class="text-primary font-semibold hover:underline" href="{{ $tautan[0] }}">{{ $tautan[1] }}</a>@endif
        </p>
    @endif
</div>
