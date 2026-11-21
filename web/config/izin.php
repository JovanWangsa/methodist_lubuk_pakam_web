<?php

/*
| Peran dan izin dasbor. Data ini diisi ke tabel roles, permissions, dan permission_role oleh
| HakAksesSeeder. Pengecekan saat aplikasi berjalan membaca database (User::bisa()).
*/

return [
    'izin' => [
        'dasbor.lihat' => ['Melihat dasbor', 'Umum'],
        'profil.ubah' => ['Mengubah profil & password sendiri', 'Umum'],
        'konten.kelola' => ['Mengubah blok konten halaman', 'Konten Website'],
        'slide.kelola' => ['Mengelola slide pembuka & homepage', 'Konten Website'],
        'pengaturan.kelola' => ['Mengubah pengaturan situs', 'Konten Website'],
        'unit.kelola' => ['Mengelola data semua unit', 'Unit Pendidikan'],
        'unit.kelola_sendiri' => ['Mengelola data unit sendiri', 'Unit Pendidikan'],
        'informasi.kelola' => ['Mengelola berita/informasi unit', 'Unit Pendidikan'],
        'alumni.kelola' => ['Memverifikasi data sensus alumni', 'Unit Pendidikan'],
        'pengumuman.kelola' => ['Membuat pengumuman dasbor', 'Unit Pendidikan'],
        'ppdb.lihat' => ['Melihat data pendaftar PPDB', 'PPDB'],
        'ppdb.verifikasi' => ['Memverifikasi, menerima, menolak pendaftar', 'PPDB'],
        'ppdb.kelola' => ['Mengelola jalur, gelombang, biaya & syarat PPDB', 'PPDB'],
        'ppdb.status_sendiri' => ['Melihat status pendaftaran sendiri', 'Siswa'],
        'pengguna.kelola' => ['Mengelola akun pengguna', 'Sistem'],
        'aktivitas.lihat' => ['Melihat log aktivitas', 'Sistem'],
    ],

    'peran' => [
        'super_admin' => [
            'nama' => 'Super Admin', 'deskripsi' => 'Akses penuh ke seluruh dasbor.', 'terbatas_unit' => false,
            'izin' => ['*'],
        ],
        'admin_konten' => [
            'nama' => 'Admin Konten', 'deskripsi' => 'Konten website dan data semua unit.', 'terbatas_unit' => false,
            'izin' => ['dasbor.lihat', 'profil.ubah', 'konten.kelola', 'slide.kelola', 'pengaturan.kelola', 'unit.kelola', 'informasi.kelola', 'alumni.kelola', 'pengumuman.kelola'],
        ],
        'admin_ppdb' => [
            'nama' => 'Admin PPDB', 'deskripsi' => 'Pendaftaran peserta didik baru.', 'terbatas_unit' => false,
            'izin' => ['dasbor.lihat', 'profil.ubah', 'ppdb.lihat', 'ppdb.verifikasi', 'ppdb.kelola', 'pengumuman.kelola'],
        ],
        'guru' => [
            'nama' => 'Guru', 'deskripsi' => 'Mengelola profil dan informasi unitnya sendiri.', 'terbatas_unit' => true,
            'izin' => ['dasbor.lihat', 'profil.ubah', 'unit.kelola_sendiri', 'informasi.kelola', 'pengumuman.kelola'],
        ],
        'siswa' => [
            'nama' => 'Siswa', 'deskripsi' => 'Status PPDB, pengumuman unit, dan profil.', 'terbatas_unit' => true,
            'izin' => ['dasbor.lihat', 'profil.ubah', 'ppdb.status_sendiri'],
        ],
    ],
];
