{{-- Daftar pengumuman untuk dasbor guru/siswa. Variabel: $pengumuman (koleksi). --}}
<section class="a-kartu">
    <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm flex items-center gap-2">
        <span aria-hidden="true" class="material-symbols-outlined text-primary">campaign</span> Pengumuman
    </h2>
    <ul class="divide-y divide-surface-container">
        @forelse ($pengumuman as $u)
            <li class="py-space-sm">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($u->penting)<span class="a-lencana bg-error-container text-on-error-container">Penting</span>@endif
                    <h3 class="font-label-lg text-label-lg text-on-surface">{{ $u->judul }}</h3>
                </div>
                <p class="mt-1 font-body-sm text-body-sm text-on-surface-variant whitespace-pre-line">{{ $u->isi }}</p>
                <p class="mt-1 font-label-sm text-label-sm text-on-surface-variant">{{ $u->unit?->nama ?? 'Semua unit' }} • {{ $u->terbit_at->locale('id')->translatedFormat('d F Y, H.i') }}</p>
            </li>
        @empty
            <li class="py-space-sm font-body-sm text-body-sm text-on-surface-variant">Belum ada pengumuman.</li>
        @endforelse
    </ul>
</section>
