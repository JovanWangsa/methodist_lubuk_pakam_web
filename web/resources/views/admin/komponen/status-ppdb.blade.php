{{-- Lencana status pendaftar. Variabel: $status. --}}
@php
    $gaya = [
        'draf' => 'bg-surface-container-highest text-on-surface-variant',
        'terkirim' => 'bg-primary-fixed text-on-primary-fixed-variant',
        'diverifikasi' => 'bg-secondary-fixed text-on-secondary-fixed',
        'diterima' => 'bg-tertiary-fixed text-on-tertiary-fixed',
        'ditolak' => 'bg-error-container text-on-error-container',
    ];
    $ikonStatus = ['draf' => 'edit_note', 'terkirim' => 'send', 'diverifikasi' => 'fact_check', 'diterima' => 'verified', 'ditolak' => 'block'];
@endphp
<span class="a-lencana {{ $gaya[$status] ?? $gaya['draf'] }}"><span aria-hidden="true" class="material-symbols-outlined text-[14px]">{{ $ikonStatus[$status] ?? 'help' }}</span>{{ \App\Models\PpdbPendaftar::NAMA_STATUS[$status] ?? $status }}</span>
