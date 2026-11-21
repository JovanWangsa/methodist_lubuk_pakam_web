<?php

use App\Models;

/*
| Sumber data yang dikelola dengan satu modul CRUD umum (DataController) di /admin/data/{sumber}.
|
| 'izin'   : cukup salah satu izin (config/izin.php).
| 'unit'   : 'wajib' = baris milik satu unit, 'opsional' = boleh kosong (berlaku semua unit), false = tanpa unit.
|            Pengguna terbatas unit (guru) hanya melihat dan menyimpan baris unitnya sendiri.
| 'kolom'  : kolom tabel => [label, jenis tampilan (teks, lencana, centang, tanggal, rupiah)].
| 'isian'  : isian formulir => [label, jenis, wajib?, opsi?, bantuan?]. Jenis: teks, teksarea, angka, pilihan,
|            centang, tanggal, waktu, foto, baris (satu butir per baris), json.
| 'cari'   : kolom yang dicari kotak pencarian. 'urut': urutan bawaan [kolom, arah].
*/

$warna = ['primary' => 'Biru', 'secondary' => 'Oranye', 'tertiary' => 'Hijau tosca'];
$warnaLengkap = $warna + ['primary-fixed' => 'Biru muda', 'aksen' => 'Oranye terang', 'netral' => 'Abu-abu'];
$warnaGuru = ['primary' => 'Biru tua', 'secondary' => 'Oranye', 'tertiary' => 'Hijau tua', 'primary-container' => 'Biru', 'secondary-container' => 'Oranye muda', 'tertiary-container' => 'Hijau'];
$ikon = ['label' => 'Ikon', 'jenis' => 'teks', 'bantuan' => 'Nama ikon Material Symbols, misalnya school. Ikon baru perlu ditambahkan ke font (lihat public/fonts/README.md).'];
$urutan = ['label' => 'Urutan', 'jenis' => 'angka', 'bantuan' => 'Angka kecil tampil lebih dulu.'];
$tampil = ['label' => 'Tampilkan di website', 'jenis' => 'centang'];

$unitData = ['izin' => ['unit.kelola', 'unit.kelola_sendiri'], 'unit' => 'wajib', 'grup' => 'unit'];
$ppdbData = ['izin' => ['ppdb.kelola'], 'unit' => 'wajib', 'grup' => 'ppdb'];

return [
    'guru' => $unitData + [
        'model' => Models\Guru::class, 'judul' => 'Guru & Pendidik', 'ikon' => 'school',
        'keterangan' => 'Jajaran guru di halaman Profil unit. Kepala sekolah dipilih di Identitas Unit.',
        'kolom' => ['nama' => ['Nama', 'teks'], 'jabatan' => ['Jabatan', 'teks'], 'label' => ['Lencana', 'lencana'], 'tampil' => ['Tampil', 'centang']],
        'cari' => ['nama', 'jabatan', 'bidang'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'nama' => ['label' => 'Nama lengkap & gelar', 'jenis' => 'teks', 'wajib' => true],
            'jabatan' => ['label' => 'Jabatan', 'jenis' => 'teks', 'wajib' => true],
            'label' => ['label' => 'Lencana di foto', 'jenis' => 'teks', 'bantuan' => 'Misalnya Kelas 1 - 3 atau Sains & OSN.'],
            'warna' => ['label' => 'Warna lencana', 'jenis' => 'pilihan', 'opsi' => $warnaGuru],
            'bidang' => ['label' => 'Bidang / mata pelajaran', 'jenis' => 'teks'],
            'pendidikan' => ['label' => 'Pendidikan terakhir', 'jenis' => 'teks'],
            'pengalaman_tahun' => ['label' => 'Pengalaman (tahun)', 'jenis' => 'angka'],
            'bio' => ['label' => 'Deskripsi singkat', 'jenis' => 'teksarea'],
            'nuptk' => ['label' => 'NUPTK', 'jenis' => 'teks'],
            'email' => ['label' => 'Email', 'jenis' => 'email'],
            'foto' => ['label' => 'Foto', 'jenis' => 'foto'],
            'urutan' => $urutan, 'tampil' => $tampil,
        ],
    ],
    'misi' => $unitData + [
        'model' => Models\UnitMisi::class, 'judul' => 'Misi', 'ikon' => 'flag',
        'keterangan' => 'Kartu misi di halaman Profil. Visi diubah di Identitas Unit.',
        'kolom' => ['judul' => ['Judul', 'teks'], 'warna' => ['Warna', 'lencana']], 'cari' => ['judul'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'judul' => ['label' => 'Judul misi', 'jenis' => 'teks', 'wajib' => true],
            'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teksarea', 'wajib' => true],
            'ikon' => $ikon, 'warna' => ['label' => 'Warna', 'jenis' => 'pilihan', 'opsi' => $warna],
            'catatan' => ['label' => 'Catatan di bawah kartu', 'jenis' => 'json', 'bantuan' => 'Format: [{"ikon": "favorite", "teks": "Integrasi Iman & Moral"}]'],
            'urutan' => $urutan,
        ],
    ],
    'statistik' => $unitData + [
        'model' => Models\UnitStatistik::class, 'judul' => 'Angka Statistik', 'ikon' => 'analytics',
        'keterangan' => 'Kotak angka di bagian atas halaman Home, Profil, Informasi, dan PPDB.',
        'kolom' => ['halaman' => ['Halaman', 'lencana'], 'nilai' => ['Angka', 'teks'], 'label' => ['Label', 'teks']],
        'cari' => ['label', 'nilai'], 'urut' => ['halaman', 'asc'], 'filter' => ['halaman' => ['home' => 'Home', 'profil' => 'Profil', 'informasi' => 'Informasi', 'ppdb' => 'PPDB']],
        'isian' => [
            'halaman' => ['label' => 'Halaman', 'jenis' => 'pilihan', 'wajib' => true, 'opsi' => ['home' => 'Home', 'profil' => 'Profil', 'informasi' => 'Informasi', 'ppdb' => 'PPDB']],
            'nilai' => ['label' => 'Angka / nilai', 'jenis' => 'teks', 'wajib' => true],
            'label' => ['label' => 'Label', 'jenis' => 'teks', 'wajib' => true],
            'keterangan' => ['label' => 'Keterangan', 'jenis' => 'teks'],
            'ikon' => $ikon, 'warna' => ['label' => 'Warna', 'jenis' => 'pilihan', 'opsi' => $warnaLengkap], 'urutan' => $urutan,
        ],
    ],
    'program' => $unitData + [
        'model' => Models\ProgramPembelajaran::class, 'judul' => 'Program & Kurikulum', 'ikon' => 'menu_book',
        'keterangan' => 'Sorotan pembelajaran (Home) dan pilar kurikulum (Profil).',
        'kolom' => ['jenis' => ['Jenis', 'lencana'], 'judul' => ['Judul', 'teks'], 'kategori' => ['Kategori', 'teks']],
        'cari' => ['judul', 'kategori'], 'urut' => ['urutan', 'asc'], 'filter' => ['jenis' => ['sorotan' => 'Sorotan (Home)', 'kurikulum' => 'Kurikulum (Profil)']],
        'isian' => [
            'jenis' => ['label' => 'Tampil di', 'jenis' => 'pilihan', 'wajib' => true, 'opsi' => ['sorotan' => 'Sorotan (Home)', 'kurikulum' => 'Kurikulum (Profil)']],
            'kategori' => ['label' => 'Label kecil', 'jenis' => 'teks', 'wajib' => true],
            'judul' => ['label' => 'Judul', 'jenis' => 'teks', 'wajib' => true],
            'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teksarea', 'wajib' => true, 'bantuan' => 'Tulis **teks** untuk huruf tebal dan *teks* untuk miring.'],
            'catatan_label' => ['label' => 'Label catatan', 'jenis' => 'teks'], 'catatan' => ['label' => 'Catatan', 'jenis' => 'teks'],
            'ikon' => $ikon, 'warna' => ['label' => 'Warna', 'jenis' => 'pilihan', 'opsi' => $warnaLengkap], 'urutan' => $urutan,
        ],
    ],
    'fase' => $unitData + [
        'model' => Models\FasePembelajaran::class, 'judul' => 'Fase Pembelajaran', 'ikon' => 'stairs',
        'kolom' => ['kode' => ['Kode', 'lencana'], 'nama' => ['Nama', 'teks']], 'cari' => ['nama'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'kode' => ['label' => 'Kode (di lingkaran)', 'jenis' => 'teks', 'wajib' => true],
            'nama' => ['label' => 'Nama fase', 'jenis' => 'teks', 'wajib' => true],
            'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teksarea', 'wajib' => true],
            'warna' => ['label' => 'Warna', 'jenis' => 'pilihan', 'opsi' => $warna], 'urutan' => $urutan,
        ],
    ],
    'jadwal_operasional' => $unitData + [
        'model' => Models\JadwalOperasional::class, 'judul' => 'Jadwal Operasional', 'ikon' => 'schedule',
        'kolom' => ['kode' => ['Kode', 'lencana'], 'judul' => ['Kelompok', 'teks'], 'hari' => ['Hari', 'teks']], 'cari' => ['judul'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'kode' => ['label' => 'Kode', 'jenis' => 'teks', 'wajib' => true], 'judul' => ['label' => 'Judul', 'jenis' => 'teks', 'wajib' => true],
            'subjudul' => ['label' => 'Subjudul', 'jenis' => 'teks'], 'hari' => ['label' => 'Hari', 'jenis' => 'teks', 'wajib' => true],
            'waktu' => ['label' => 'Rentang jam', 'jenis' => 'json', 'wajib' => true, 'bantuan' => 'Format: [{"label": "Senin s/d Jumat", "jam": "07.15 – 13.45"}] (satu atau dua rentang).'],
            'poin' => ['label' => 'Keterangan (satu per baris)', 'jenis' => 'baris'], 'catatan' => ['label' => 'Catatan', 'jenis' => 'teks'],
            'warna' => ['label' => 'Warna', 'jenis' => 'pilihan', 'opsi' => $warna], 'urutan' => $urutan,
        ],
    ],
    'jadwal_harian' => $unitData + [
        'model' => Models\JadwalHarian::class, 'judul' => 'Alur Harian', 'ikon' => 'timeline',
        'kolom' => ['jam' => ['Jam', 'teks'], 'judul' => ['Kegiatan', 'teks'], 'lokasi' => ['Lokasi', 'teks']], 'cari' => ['judul'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'jam' => ['label' => 'Jam', 'jenis' => 'teks', 'wajib' => true], 'judul' => ['label' => 'Kegiatan', 'jenis' => 'teks', 'wajib' => true],
            'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teksarea', 'wajib' => true], 'lokasi' => ['label' => 'Lokasi', 'jenis' => 'teks'],
            'ikon' => $ikon, 'sorot' => ['label' => 'Kartu berwarna (istirahat)', 'jenis' => 'centang'], 'urutan' => $urutan,
        ],
    ],
    'fasilitas' => $unitData + [
        'model' => Models\Fasilitas::class, 'judul' => 'Fasilitas', 'ikon' => 'apartment', 'unit' => 'opsional',
        'keterangan' => 'Fasilitas tanpa unit tampil di halaman Unit Pendidikan (kampus bersama).',
        'kolom' => ['nama' => ['Nama', 'teks'], 'keterangan_1' => ['Keterangan', 'teks'], 'tampil' => ['Tampil', 'centang']], 'cari' => ['nama'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'nama' => ['label' => 'Nama fasilitas', 'jenis' => 'teks', 'wajib' => true], 'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teksarea', 'wajib' => true],
            'ikon' => $ikon, 'foto' => ['label' => 'Foto', 'jenis' => 'foto'],
            'keterangan_1' => ['label' => 'Keterangan kiri bawah', 'jenis' => 'teks'], 'keterangan_2' => ['label' => 'Keterangan kanan bawah', 'jenis' => 'teks'],
            'ikon_keterangan' => ['label' => 'Ikon keterangan kanan', 'jenis' => 'teks'], 'warna' => ['label' => 'Warna keterangan', 'jenis' => 'pilihan', 'opsi' => $warna],
            'urutan' => $urutan, 'tampil' => $tampil,
        ],
    ],
    'ekstrakurikuler' => $unitData + [
        'model' => Models\Ekstrakurikuler::class, 'judul' => 'Ekstrakurikuler', 'ikon' => 'sports_basketball',
        'kolom' => ['nama' => ['Nama', 'teks'], 'hari' => ['Hari', 'teks'], 'jam' => ['Jam', 'teks'], 'wajib' => ['Wajib', 'centang']], 'cari' => ['nama', 'kategori'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'nama' => ['label' => 'Nama', 'jenis' => 'teks', 'wajib' => true], 'kategori' => ['label' => 'Kategori', 'jenis' => 'teks', 'wajib' => true],
            'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teksarea', 'wajib' => true], 'peserta' => ['label' => 'Peserta', 'jenis' => 'teks'],
            'hari' => ['label' => 'Hari', 'jenis' => 'pilihan', 'opsi' => array_combine($h = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'], $h)],
            'jam' => ['label' => 'Jam', 'jenis' => 'teks', 'bantuan' => 'Misalnya 14.45 WIB.'], 'pembina_guru_id' => ['label' => 'Guru pembina', 'jenis' => 'pilihan', 'opsi' => 'guru'],
            'wajib' => ['label' => 'Ekstrakurikuler wajib', 'jenis' => 'centang'], 'ikon' => $ikon, 'warna' => ['label' => 'Warna', 'jenis' => 'pilihan', 'opsi' => $warna],
            'urutan' => $urutan, 'tampil' => $tampil,
        ],
    ],
    'agenda' => $unitData + [
        'model' => Models\Agenda::class, 'judul' => 'Agenda', 'ikon' => 'event', 'unit' => 'opsional',
        'kolom' => ['tanggal' => ['Tanggal', 'tanggal'], 'judul' => ['Judul', 'teks'], 'lokasi' => ['Lokasi', 'teks']], 'cari' => ['judul', 'lokasi'], 'urut' => ['tanggal', 'desc'],
        'isian' => [
            'tanggal' => ['label' => 'Tanggal', 'jenis' => 'tanggal', 'wajib' => true], 'judul' => ['label' => 'Judul', 'jenis' => 'teks', 'wajib' => true],
            'kategori' => ['label' => 'Kategori', 'jenis' => 'teks'], 'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teksarea'], 'lokasi' => ['label' => 'Lokasi', 'jenis' => 'teks'],
            'ikon' => $ikon, 'warna' => ['label' => 'Warna kotak tanggal', 'jenis' => 'pilihan', 'opsi' => $warna + ['netral' => 'Abu-abu']], 'tampil' => $tampil,
        ],
    ],
    'prestasi' => $unitData + [
        'model' => Models\Prestasi::class, 'judul' => 'Prestasi Siswa', 'ikon' => 'emoji_events',
        'kolom' => ['judul' => ['Prestasi', 'teks'], 'tingkat' => ['Tingkat', 'lencana'], 'tahun_ajaran' => ['Tahun', 'teks'], 'sorot' => ['Teranyar', 'centang']],
        'cari' => ['judul', 'peraih'], 'urut' => ['id', 'desc'],
        'isian' => [
            'judul' => ['label' => 'Prestasi', 'jenis' => 'teks', 'wajib' => true], 'peraih' => ['label' => 'Diraih oleh', 'jenis' => 'teks'],
            'tingkat' => ['label' => 'Tingkat', 'jenis' => 'pilihan', 'opsi' => ['sekolah' => 'Sekolah', 'kabupaten' => 'Kabupaten/Kota', 'provinsi' => 'Provinsi', 'nasional' => 'Nasional', 'internasional' => 'Internasional']],
            'kategori' => ['label' => 'Kategori', 'jenis' => 'teks'], 'tahun_ajaran' => ['label' => 'Tahun ajaran', 'jenis' => 'teks', 'bantuan' => 'Misalnya 2024/2025.'],
            'tanggal' => ['label' => 'Tanggal', 'jenis' => 'tanggal'], 'sorot' => ['label' => 'Tampil sebagai Prestasi Teranyar', 'jenis' => 'centang'],
        ],
    ],
    'rekap_prestasi' => $unitData + [
        'model' => Models\RekapPrestasi::class, 'judul' => 'Rekap Trofi (Diagram)', 'ikon' => 'donut_large',
        'keterangan' => 'Jumlah trofi per kategori. Persentase diagram di halaman Informasi dihitung otomatis.',
        'kolom' => ['kategori' => ['Kategori', 'teks'], 'jumlah' => ['Jumlah', 'teks'], 'periode' => ['Periode', 'teks']], 'cari' => ['kategori'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'kategori' => ['label' => 'Kategori', 'jenis' => 'teks', 'wajib' => true], 'jumlah' => ['label' => 'Jumlah trofi/medali', 'jenis' => 'angka', 'wajib' => true],
            'periode' => ['label' => 'Periode', 'jenis' => 'teks'], 'warna' => ['label' => 'Warna diagram', 'jenis' => 'pilihan', 'opsi' => $warna], 'urutan' => $urutan,
        ],
    ],
    'testimoni' => $unitData + [
        'model' => Models\Testimoni::class, 'judul' => 'Testimoni', 'ikon' => 'format_quote',
        'kolom' => ['nama' => ['Nama', 'teks'], 'peran' => ['Peran', 'teks'], 'tampil' => ['Tampil', 'centang']], 'cari' => ['nama', 'isi'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'nama' => ['label' => 'Nama', 'jenis' => 'teks', 'wajib' => true], 'peran' => ['label' => 'Keterangan', 'jenis' => 'teks', 'wajib' => true],
            'inisial' => ['label' => 'Inisial (maks. 3 huruf)', 'jenis' => 'teks'], 'isi' => ['label' => 'Testimoni', 'jenis' => 'teksarea', 'wajib' => true],
            'rating' => ['label' => 'Bintang (1-5)', 'jenis' => 'angka'], 'warna' => ['label' => 'Warna inisial', 'jenis' => 'pilihan', 'opsi' => $warna],
            'urutan' => $urutan, 'tampil' => $tampil,
        ],
    ],
    'galeri' => $unitData + [
        'model' => Models\Galeri::class, 'judul' => 'Galeri', 'ikon' => 'photo_library',
        'kolom' => ['judul' => ['Judul', 'teks'], 'kategori' => ['Kategori', 'lencana'], 'tampil' => ['Tampil', 'centang']], 'cari' => ['judul'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'judul' => ['label' => 'Judul', 'jenis' => 'teks', 'wajib' => true], 'kategori' => ['label' => 'Kategori', 'jenis' => 'teks', 'wajib' => true],
            'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teks'], 'foto' => ['label' => 'Foto', 'jenis' => 'foto'],
            'warna' => ['label' => 'Warna kategori', 'jenis' => 'pilihan', 'opsi' => $warna], 'urutan' => $urutan, 'tampil' => $tampil,
        ],
    ],

    'informasi' => [
        'model' => Models\InformasiUnit::class, 'judul' => 'Berita Unit', 'ikon' => 'newspaper', 'izin' => ['informasi.kelola'], 'unit' => 'wajib', 'grup' => 'konten',
        'kolom' => ['judul' => ['Judul', 'teks'], 'published_at' => ['Terbit', 'tanggal']], 'cari' => ['judul', 'konten'], 'urut' => ['id', 'desc'],
        'isian' => [
            'judul' => ['label' => 'Judul', 'jenis' => 'teks', 'wajib' => true], 'konten' => ['label' => 'Isi berita', 'jenis' => 'teksarea', 'wajib' => true],
            'gambar' => ['label' => 'Gambar', 'jenis' => 'foto'], 'published_at' => ['label' => 'Waktu terbit (kosong = draf)', 'jenis' => 'waktu'],
        ],
    ],
    'pengumuman' => [
        'model' => Models\Pengumuman::class, 'judul' => 'Pengumuman', 'ikon' => 'campaign', 'izin' => ['pengumuman.kelola'], 'unit' => 'opsional', 'grup' => 'konten',
        'keterangan' => 'Tampil di dasbor siswa dan/atau guru. Tanpa unit = semua unit.',
        'kolom' => ['judul' => ['Judul', 'teks'], 'sasaran' => ['Untuk', 'lencana'], 'terbit_at' => ['Terbit', 'tanggal'], 'penting' => ['Penting', 'centang']],
        'cari' => ['judul', 'isi'], 'urut' => ['id', 'desc'], 'pembuat' => 'user_id',
        'isian' => [
            'judul' => ['label' => 'Judul', 'jenis' => 'teks', 'wajib' => true], 'isi' => ['label' => 'Isi', 'jenis' => 'teksarea', 'wajib' => true],
            'sasaran' => ['label' => 'Ditujukan untuk', 'jenis' => 'pilihan', 'wajib' => true, 'opsi' => Models\Pengumuman::SASARAN],
            'penting' => ['label' => 'Tandai penting', 'jenis' => 'centang'], 'terbit_at' => ['label' => 'Waktu terbit (kosong = draf)', 'jenis' => 'waktu'],
            'berakhir_at' => ['label' => 'Berakhir', 'jenis' => 'waktu'],
        ],
    ],
    'alumni' => [
        'model' => Models\Alumni::class, 'judul' => 'Sensus Alumni', 'ikon' => 'diversity_3', 'izin' => ['alumni.kelola'], 'unit' => 'wajib', 'grup' => 'konten',
        'keterangan' => 'Data dari formulir sensus masuk dengan status Menunggu. Tandai Terverifikasi + Sorot agar tampil di halaman Alumni.',
        'kolom' => ['nama' => ['Nama', 'teks'], 'angkatan' => ['Angkatan', 'teks'], 'status' => ['Status', 'lencana'], 'sorot' => ['Sorot', 'centang']],
        'cari' => ['nama', 'kampus_pekerjaan', 'kota', 'email'], 'urut' => ['id', 'desc'], 'filter' => ['status' => ['menunggu' => 'Menunggu', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak']],
        'isian' => [
            'nama' => ['label' => 'Nama & gelar', 'jenis' => 'teks', 'wajib' => true], 'angkatan' => ['label' => 'Tahun lulus', 'jenis' => 'angka', 'wajib' => true],
            'status' => ['label' => 'Status', 'jenis' => 'pilihan', 'wajib' => true, 'opsi' => ['menunggu' => 'Menunggu', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak']],
            'kampus_pekerjaan' => ['label' => 'Profesi / instansi', 'jenis' => 'teks'], 'kota' => ['label' => 'Kota / negara', 'jenis' => 'teks'],
            'email' => ['label' => 'Email', 'jenis' => 'email'], 'no_hp' => ['label' => 'No. WhatsApp', 'jenis' => 'teks'],
            'bersedia_mentor' => ['label' => 'Bersedia jadi mentor', 'jenis' => 'centang'], 'langganan_buletin' => ['label' => 'Langganan buletin', 'jenis' => 'centang'],
            'sorot' => ['label' => 'Tampil di Sorotan Alumni', 'jenis' => 'centang'], 'bidang' => ['label' => 'Bidang', 'jenis' => 'teks'],
            'profesi' => ['label' => 'Jabatan (kartu sorotan)', 'jenis' => 'teks'], 'pendidikan' => ['label' => 'Pendidikan (kartu sorotan)', 'jenis' => 'teks'],
            'testimoni' => ['label' => 'Deskripsi (kartu sorotan)', 'jenis' => 'teksarea'], 'ikon' => $ikon, 'foto' => ['label' => 'Foto', 'jenis' => 'foto'],
            'warna' => ['label' => 'Warna bidang', 'jenis' => 'pilihan', 'opsi' => $warna], 'urutan' => $urutan,
        ],
    ],

    'ppdb_jalur' => $ppdbData + [
        'model' => Models\PpdbJalur::class, 'judul' => 'Jalur Pendaftaran', 'ikon' => 'alt_route',
        'kolom' => ['nama' => ['Jalur', 'teks'], 'label' => ['Label', 'lencana'], 'kuota' => ['Kuota', 'teks'], 'aktif' => ['Aktif', 'centang']], 'cari' => ['nama'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'kode' => ['label' => 'Kode (unik per unit)', 'jenis' => 'teks', 'wajib' => true], 'label' => ['label' => 'Label', 'jenis' => 'teks', 'wajib' => true],
            'nama' => ['label' => 'Nama jalur', 'jenis' => 'teks', 'wajib' => true], 'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teksarea', 'wajib' => true],
            'poin' => ['label' => 'Poin (satu per baris)', 'jenis' => 'baris'], 'catatan_label' => ['label' => 'Label catatan', 'jenis' => 'teks'],
            'catatan' => ['label' => 'Catatan', 'jenis' => 'teks'], 'kuota' => ['label' => 'Kuota kursi', 'jenis' => 'angka'], 'ikon' => $ikon,
            'warna' => ['label' => 'Warna', 'jenis' => 'pilihan', 'opsi' => ['primary' => 'Biru', 'secondary' => 'Oranye', 'aksen' => 'Oranye terang']],
            'urutan' => $urutan, 'aktif' => ['label' => 'Aktif (bisa dipilih di formulir)', 'jenis' => 'centang'],
        ],
    ],
    'ppdb_gelombang' => $ppdbData + [
        'model' => Models\PpdbGelombang::class, 'judul' => 'Gelombang PPDB', 'ikon' => 'event_upcoming',
        'kolom' => ['nama' => ['Gelombang', 'teks'], 'mulai' => ['Mulai', 'tanggal'], 'selesai' => ['Selesai', 'tanggal']], 'cari' => ['nama'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'nama' => ['label' => 'Nama gelombang', 'jenis' => 'teks', 'wajib' => true], 'tahun_ajaran_id' => ['label' => 'Tahun ajaran', 'jenis' => 'pilihan', 'opsi' => 'tahun_ajaran'],
            'mulai' => ['label' => 'Mulai', 'jenis' => 'tanggal', 'wajib' => true], 'selesai' => ['label' => 'Selesai', 'jenis' => 'tanggal', 'wajib' => true],
            'keterangan' => ['label' => 'Keterangan', 'jenis' => 'teks'], 'warna' => ['label' => 'Warna nomor', 'jenis' => 'pilihan', 'opsi' => $warna + ['netral' => 'Abu-abu']], 'urutan' => $urutan,
        ],
    ],
    'ppdb_biaya' => $ppdbData + [
        'model' => Models\PpdbBiaya::class, 'judul' => 'Biaya PPDB', 'ikon' => 'payments',
        'kolom' => ['komponen' => ['Komponen', 'teks'], 'nominal' => ['Nominal', 'rupiah'], 'satuan' => ['Satuan', 'teks']], 'cari' => ['komponen'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'komponen' => ['label' => 'Komponen', 'jenis' => 'teks', 'wajib' => true], 'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teks'],
            'nominal' => ['label' => 'Nominal (rupiah, angka saja)', 'jenis' => 'angka'], 'satuan' => ['label' => 'Satuan', 'jenis' => 'teks'],
            'tahun_ajaran_id' => ['label' => 'Tahun ajaran', 'jenis' => 'pilihan', 'opsi' => 'tahun_ajaran'], 'ikon' => $ikon,
            'label_rincian' => ['label' => 'Label cicilan (isi bila rincian berupa cicilan)', 'jenis' => 'teks'],
            'rincian' => ['label' => 'Rincian', 'jenis' => 'json', 'bantuan' => 'Cakupan: [{"ikon": "check", "teks": "..."}]; cicilan: [{"label": "Cicilan I", "nilai": "40%"}].'],
            'urutan' => $urutan,
        ],
    ],
    'ppdb_syarat' => $ppdbData + [
        'model' => Models\PpdbSyaratDokumen::class, 'judul' => 'Syarat Dokumen', 'ikon' => 'folder_shared',
        'kolom' => ['nama' => ['Dokumen', 'teks'], 'wajib' => ['Wajib', 'centang'], 'khusus' => ['Disorot', 'centang']], 'cari' => ['nama'], 'urut' => ['urutan', 'asc'],
        'isian' => [
            'nama' => ['label' => 'Nama dokumen', 'jenis' => 'teks', 'wajib' => true], 'keterangan' => ['label' => 'Keterangan', 'jenis' => 'teks'],
            'ikon' => $ikon, 'wajib' => ['label' => 'Wajib', 'jenis' => 'centang'], 'khusus' => ['label' => 'Disorot (kotak oranye)', 'jenis' => 'centang'], 'urutan' => $urutan,
        ],
    ],
    'tahun_ajaran' => [
        'model' => Models\TahunAjaran::class, 'judul' => 'Tahun Ajaran', 'ikon' => 'calendar_month', 'izin' => ['ppdb.kelola'], 'unit' => false, 'grup' => 'ppdb',
        'keterangan' => 'Tahun ajaran yang aktif dipakai untuk pendaftar baru dan nomor pendaftaran.',
        'kolom' => ['nama' => ['Tahun ajaran', 'teks'], 'mulai' => ['Mulai', 'tanggal'], 'aktif' => ['Aktif', 'centang']], 'cari' => ['nama'], 'urut' => ['mulai', 'desc'],
        'isian' => [
            'nama' => ['label' => 'Nama (misalnya 2026/2027)', 'jenis' => 'teks', 'wajib' => true, 'aturan' => ['regex:/^\d{4}\/\d{4}$/']],
            'mulai' => ['label' => 'Mulai', 'jenis' => 'tanggal', 'wajib' => true], 'selesai' => ['label' => 'Selesai', 'jenis' => 'tanggal', 'wajib' => true],
            'aktif' => ['label' => 'Aktif (hanya satu)', 'jenis' => 'centang'],
        ],
    ],
];
