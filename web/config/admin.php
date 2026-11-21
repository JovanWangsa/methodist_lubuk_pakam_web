<?php

// Blok teks halaman unit: unit.{kode}.{halaman}. Guru hanya bisa membuka blok unitnya sendiri.
$blokUnit = [];
foreach (['tk' => 'TK', 'sd' => 'SD', 'smp' => 'SMP', 'sma' => 'SMA'] as $kode => $nama) {
    $halaman = ['ringkasan' => 'Kartu & Sorotan di Halaman Unit Pendidikan', 'home' => 'Home', 'profil' => 'Profil', 'informasi' => 'Informasi', 'ppdb' => 'PPDB Khusus'];
    if ($kode === 'sma') {
        $halaman['alumni'] = 'Alumni';
    }
    foreach ($halaman as $kunci => $judul) {
        $blokUnit["unit.{$kode}.{$kunci}"] = [
            'judul' => "{$nama}: {$judul}", 'grup' => 'unit', 'unit' => $kode,
            'halaman' => $kunci === 'ringkasan' ? 'unit.index' : 'unit.'.$kunci, 'parameter' => $kunci === 'ringkasan' ? [] : [$kode],
        ];
    }
}

return [
    /*
    | Menu samping dasbor. 'izin' = cukup salah satu izin (config/izin.php) untuk melihatnya;
    | 'hanya' = khusus peran tertentu (misalnya menu siswa).
    */
    'menu' => [
        ['label' => 'Dasbor', 'ikon' => 'dashboard', 'route' => 'admin.dasbor', 'aktif' => 'admin.dasbor', 'izin' => ['dasbor.lihat']],
        ['label' => 'Status Pendaftaran', 'ikon' => 'how_to_reg', 'route' => 'admin.siswa.status', 'aktif' => 'admin.siswa.*', 'izin' => ['ppdb.status_sendiri'], 'hanya' => ['siswa']],

        ['judul' => 'PPDB', 'izin' => ['ppdb.lihat', 'ppdb.kelola']],
        ['label' => 'Pendaftar', 'ikon' => 'person_search', 'route' => 'admin.ppdb.index', 'aktif' => 'admin.ppdb.*', 'izin' => ['ppdb.lihat']],
        ['label' => 'Jalur Pendaftaran', 'ikon' => 'alt_route', 'route' => 'admin.data.index', 'param' => ['sumber' => 'ppdb_jalur'], 'sumber' => 'ppdb_jalur', 'izin' => ['ppdb.kelola']],
        ['label' => 'Gelombang', 'ikon' => 'event_upcoming', 'route' => 'admin.data.index', 'param' => ['sumber' => 'ppdb_gelombang'], 'sumber' => 'ppdb_gelombang', 'izin' => ['ppdb.kelola']],
        ['label' => 'Biaya', 'ikon' => 'payments', 'route' => 'admin.data.index', 'param' => ['sumber' => 'ppdb_biaya'], 'sumber' => 'ppdb_biaya', 'izin' => ['ppdb.kelola']],
        ['label' => 'Syarat Dokumen', 'ikon' => 'folder_shared', 'route' => 'admin.data.index', 'param' => ['sumber' => 'ppdb_syarat'], 'sumber' => 'ppdb_syarat', 'izin' => ['ppdb.kelola']],
        ['label' => 'Tahun Ajaran', 'ikon' => 'calendar_month', 'route' => 'admin.data.index', 'param' => ['sumber' => 'tahun_ajaran'], 'sumber' => 'tahun_ajaran', 'izin' => ['ppdb.kelola']],

        ['judul' => 'Unit Pendidikan', 'izin' => ['unit.kelola', 'unit.kelola_sendiri', 'informasi.kelola', 'alumni.kelola', 'pengumuman.kelola']],
        ['label' => 'Pengumuman', 'ikon' => 'campaign', 'route' => 'admin.data.index', 'param' => ['sumber' => 'pengumuman'], 'sumber' => 'pengumuman', 'izin' => ['pengumuman.kelola']],
        ['label' => 'Berita Unit', 'ikon' => 'newspaper', 'route' => 'admin.data.index', 'param' => ['sumber' => 'informasi'], 'sumber' => 'informasi', 'izin' => ['informasi.kelola']],
        ['label' => 'Data Unit', 'ikon' => 'domain', 'route' => 'admin.unit.index', 'aktif' => 'admin.unit.*', 'izin' => ['unit.kelola', 'unit.kelola_sendiri'], 'sumber_grup' => 'unit'],
        ['label' => 'Teks Halaman Unit', 'ikon' => 'edit_note', 'route' => 'admin.konten.index', 'param' => ['grup' => 'unit'], 'aktif' => 'admin.konten.*', 'grup' => 'unit', 'izin' => ['unit.kelola', 'unit.kelola_sendiri']],
        ['label' => 'Sensus Alumni', 'ikon' => 'diversity_3', 'route' => 'admin.data.index', 'param' => ['sumber' => 'alumni'], 'sumber' => 'alumni', 'izin' => ['alumni.kelola']],

        ['judul' => 'Konten Website', 'izin' => ['konten.kelola', 'slide.kelola', 'pengaturan.kelola']],
        ['label' => 'Slide', 'ikon' => 'slideshow', 'route' => 'admin.slide.index', 'aktif' => 'admin.slide.*', 'izin' => ['slide.kelola']],
        ['label' => 'Angka', 'ikon' => 'analytics', 'route' => 'admin.konten.index', 'param' => ['grup' => 'angka'], 'aktif' => 'admin.konten.*', 'grup' => 'angka', 'izin' => ['konten.kelola']],
        ['label' => 'Konten Sekolah', 'ikon' => 'article', 'route' => 'admin.konten.index', 'param' => ['grup' => 'konten'], 'aktif' => 'admin.konten.*', 'grup' => 'konten', 'izin' => ['konten.kelola']],
        ['label' => 'Teks Halaman PPDB', 'ikon' => 'how_to_reg', 'route' => 'admin.konten.index', 'param' => ['grup' => 'ppdb'], 'aktif' => 'admin.konten.*', 'grup' => 'ppdb', 'izin' => ['konten.kelola']],
        ['label' => 'Partnership', 'ikon' => 'handshake', 'route' => 'admin.konten.edit', 'param' => ['kunci' => 'beranda.kemitraan'], 'aktif' => 'admin.konten.*', 'grup' => 'kemitraan', 'izin' => ['konten.kelola']],
        ['label' => 'Instagram', 'ikon' => 'photo_camera', 'route' => 'admin.instagram.edit', 'aktif' => 'admin.instagram.*', 'izin' => ['pengaturan.kelola']],
        ['label' => 'Pengaturan', 'ikon' => 'settings', 'route' => 'admin.pengaturan.edit', 'aktif' => 'admin.pengaturan.*', 'izin' => ['pengaturan.kelola']],

        ['judul' => 'Sistem', 'izin' => ['pengguna.kelola', 'aktivitas.lihat']],
        ['label' => 'Pengguna', 'ikon' => 'groups', 'route' => 'admin.pengguna.index', 'aktif' => 'admin.pengguna.*', 'izin' => ['pengguna.kelola']],
        ['label' => 'Peran & Izin', 'ikon' => 'admin_panel_settings', 'route' => 'admin.peran', 'aktif' => 'admin.peran', 'izin' => ['pengguna.kelola']],
        ['label' => 'Log Aktivitas', 'ikon' => 'history', 'route' => 'admin.aktivitas', 'aktif' => 'admin.aktivitas', 'izin' => ['aktivitas.lihat']],
    ],

    /*
    | Grup blok konten di menu admin.
    */
    'grup' => [
        'angka' => ['judul' => 'Angka', 'keterangan' => 'Angka dan statistik yang tampil di Homepage dan halaman Sejarah.'],
        'konten' => ['judul' => 'Konten Sekolah', 'keterangan' => 'Teks, visi misi, sejarah, galeri, dan bagian yang tampil di beberapa halaman.'],
        'kemitraan' => ['judul' => 'Partnership', 'keterangan' => 'Daftar kemitraan strategis di Homepage.'],
        'ppdb' => ['judul' => 'Teks Halaman PPDB', 'keterangan' => 'Judul, teks bantuan, biaya, jadwal gelombang, dan instruksi di formulir PPDB Langkah 1 sampai 3.'],
        'unit' => ['judul' => 'Teks Halaman Unit', 'keterangan' => 'Judul, deskripsi, dan tombol di halaman Home, Profil, Informasi, PPDB, dan Alumni tiap unit. Daftar (guru, misi, fasilitas, dst.) diubah di menu Data Unit.'],
    ],

    /*
    | Blok konten (tabel konten_blok) yang bisa diubah dari admin.
    | 'sembunyi' = bagian blok yang tidak ditampilkan di formulir (diatur sistem atau sprint lain).
    | 'foto' = nama kolom berisi foto, selain kolom bernama "foto".
    */
    'blok' => [
        'beranda.angka' => ['judul' => 'Angka Utama Homepage', 'grup' => 'angka', 'halaman' => 'beranda', 'keterangan' => 'Lima kotak angka tepat di bawah slideshow Homepage.'],
        'beranda.angka_sekolah' => ['judul' => 'School in Numbers', 'grup' => 'angka', 'halaman' => 'beranda', 'keterangan' => 'Bagian 4 Homepage: lulusan, medali, rasio guru, literasi. Tinggi batang grafik medali tetap mengikuti desain; ubah angkanya saja.'],
        'sejarah.hero' => ['judul' => 'Hero Halaman Sejarah', 'grup' => 'angka', 'halaman' => 'sejarah', 'keterangan' => 'Judul pembuka halaman Sejarah beserta 3 angka statistiknya.'],

        'beranda.kemitraan' => ['judul' => 'Kemitraan Strategis Pendidikan', 'grup' => 'kemitraan', 'halaman' => 'beranda', 'keterangan' => 'Bagian 6 Homepage. Tambah atau hapus mitra di daftar Item.'],

        'pembuka.hero' => ['judul' => 'Halaman 1 (Pembuka)', 'grup' => 'konten', 'halaman' => 'pembuka', 'keterangan' => 'Teks di atas slideshow pembuka dan menu bawahnya.'],
        'beranda.visi_misi' => ['judul' => 'Visi, Misi & 4 Pilar (Homepage)', 'grup' => 'konten', 'halaman' => 'beranda', 'keterangan' => 'Bagian 5 Homepage.'],
        'beranda.instagram' => ['judul' => 'Judul Bagian Instagram (Homepage)', 'grup' => 'konten', 'halaman' => 'beranda', 'keterangan' => 'Postingan diambil otomatis dari Instagram mulai Sprint 4; di sini hanya judul bagiannya.', 'sembunyi' => ['contoh']],
        'beranda.tombol_slide' => ['judul' => 'Tombol Slideshow Homepage', 'grup' => 'konten', 'halaman' => 'beranda', 'keterangan' => 'Tiga tombol yang sama di kelima slide Homepage.'],
        'sejarah.biografi' => ['judul' => 'Biografi Lembaga (Sejarah)', 'grup' => 'konten', 'halaman' => 'sejarah'],
        'sejarah.linimasa' => ['judul' => 'Linimasa (Sejarah)', 'grup' => 'konten', 'halaman' => 'sejarah'],
        'sejarah.visi_misi' => ['judul' => 'Visi, Misi & Tujuan (Sejarah)', 'grup' => 'konten', 'halaman' => 'sejarah'],
        'sejarah.galeri' => ['judul' => 'Galeri Pimpinan, Fasilitas & Kegiatan (Sejarah)', 'grup' => 'konten', 'halaman' => 'sejarah'],
        'sejarah.foto' => ['judul' => 'Foto Hero & Arsip (Sejarah)', 'grup' => 'konten', 'halaman' => 'sejarah', 'foto' => ['hero', 'arsip_1', 'arsip_2']],
        'global.banner_ppdb' => ['judul' => 'Banner PPDB (semua halaman)', 'grup' => 'konten', 'halaman' => 'beranda', 'keterangan' => 'Banner di akhir setiap halaman kecuali Halaman 1.'],
        'global.tombol_ppdb' => ['judul' => 'Tombol Banner PPDB', 'grup' => 'konten', 'halaman' => 'beranda'],
        'global.ppdb_mengambang' => ['judul' => 'Kotak PPDB Mengambang', 'grup' => 'konten', 'halaman' => 'beranda', 'keterangan' => 'Kotak kecil di kanan bawah setiap halaman.'],
        'elearning.login' => ['judul' => 'Kotak Login E-Learning', 'grup' => 'konten', 'halaman' => 'elearning', 'keterangan' => 'Teks kotak login. Alamat LMS dan nama isiannya diatur di menu Pengaturan, bagian E-Learning (LMS).'],
        'global.footer' => ['judul' => 'Tautan Footer', 'grup' => 'konten', 'halaman' => 'beranda'],
        'unit.utama' => ['judul' => 'Halaman Unit Pendidikan (pengelompokan)', 'grup' => 'unit', 'halaman' => 'unit.index'],
        'ppdb.langkah1' => ['judul' => 'PPDB Langkah 1: Informasi Siswa', 'grup' => 'ppdb', 'halaman' => 'ppdb.daftar', 'keterangan' => 'Judul formulir, teks bantuan, dan nama jenjang di pilihan "Naik ke Jenjang / Kelas". Isian ini juga dipakai di halaman PPDB tiap unit.'],
        'ppdb.layanan' => ['judul' => 'PPDB: Biaya, Gelombang, Bantuan & Unduhan', 'grup' => 'ppdb', 'halaman' => 'ppdb.daftar', 'keterangan' => 'Kartu di samping formulir Langkah 1. Status gelombang: aktif (sedang dibuka), mendatang, atau akhir.'],
        'ppdb.langkah2' => ['judul' => 'PPDB Langkah 2: Data Orang Tua / Wali', 'grup' => 'ppdb', 'halaman' => 'ppdb.daftar'],
        'ppdb.langkah3' => ['judul' => 'PPDB Langkah 3: Unggah Berkas', 'grup' => 'ppdb', 'halaman' => 'ppdb.daftar', 'keterangan' => 'Teks kotak unggah, pernyataan, kartu admisi, dan lokasi verifikasi. Kolom "peta" = alamat yang dibuka di Google Maps.'],
        'ppdb.selesai' => ['judul' => 'PPDB: Halaman Pendaftaran Terkirim', 'grup' => 'ppdb', 'halaman' => 'ppdb.daftar', 'keterangan' => 'Jadwal observasi dan instruksi pembayaran yang dilihat pendaftar setelah mengirim. Tulis **teks** untuk huruf tebal.'],
    ] + $blokUnit,

    /*
    | Kolom teknis (class Tailwind, posisi grafik, nama rute) yang disembunyikan dari formulir
    | supaya tampilan tetap sama persis dengan desain Stitch. Nilainya dipertahankan saat menyimpan.
    */
    'kolom_teknis' => ['kelas', 'rute', 'parameter', 'warna', 'ikon', 'lencana_ikon', 'kartu_ikon', 'program_ikon', 'catatan_ikon', 'sisi', 'tag', 'jenis', 'x', 'y', 'label_y', 'label_warna', 'label_ukuran', 'label_tebal', 'latar'],

    /*
    | Label ramah untuk nama kolom. Kolom lain ditampilkan dari namanya (garis bawah jadi spasi).
    */
    'label' => [
        'judul' => 'Judul', 'judul_1' => 'Judul baris 1', 'judul_2' => 'Judul baris 2', 'judul_aksen' => 'Judul (warna aksen)',
        'sub' => 'Subjudul', 'deskripsi' => 'Deskripsi', 'isi' => 'Isi', 'nilai' => 'Angka', 'label' => 'Label',
        'ikon' => 'Ikon', 'item' => 'Daftar item', 'poin' => 'Daftar poin', 'paragraf' => 'Paragraf', 'kutipan' => 'Kutipan',
        'kutipan_sumber' => 'Sumber kutipan', 'foto' => 'Foto', 'persen' => 'Persen', 'teks' => 'Teks', 'url' => 'Alamat tautan',
        'nama' => 'Nama', 'jabatan' => 'Jabatan', 'singkatan' => 'Singkatan (di lingkaran)', 'keterangan' => 'Keterangan',
        'tahun' => 'Tahun', 'meta' => 'Keterangan kecil', 'catatan' => 'Catatan', 'catatan_ikon' => 'Ikon catatan',
        'tahun_besar' => 'Tahun (angka besar)', 'penanda' => 'Penanda', 'kategori' => 'Kategori', 'lokasi' => 'Lokasi',
        'frekuensi' => 'Frekuensi', 'bar' => 'Batang persentase', 'batang' => 'Batang grafik', 'sumbu' => 'Angka sumbu grafik',
        'kartu_bawah' => 'Kartu bawah', 'tombol' => 'Tombol', 'menu' => 'Menu bawah', 'statistik' => 'Angka statistik',
        'status' => 'Status (aktif, mendatang, atau akhir)', 'rincian' => 'Rincian', 'daftar' => 'Daftar', 'tanggal' => 'Tanggal',
        'tag' => 'Tag', 'tag_ikon' => 'Ikon tag', 'unit' => 'Tautan unit', 'layanan' => 'Tautan layanan', 'tautan_bawah' => 'Tautan paling bawah',
    ],

    /*
    | Isian formulir Pengaturan, per kelompok. Jenis: text, textarea, tel, email, url.
    */
    'pengaturan' => [
        'Identitas Sekolah' => [
            'nama_sekolah' => ['label' => 'Nama sekolah', 'jenis' => 'text'],
            'nama_singkat' => ['label' => 'Nama singkat', 'jenis' => 'text'],
            'header_judul' => ['label' => 'Judul di header', 'jenis' => 'text'],
            'header_sub' => ['label' => 'Subjudul di header', 'jenis' => 'text'],
            'lembaga_naungan' => ['label' => 'Lembaga naungan', 'jenis' => 'text'],
            'moto' => ['label' => 'Moto', 'jenis' => 'text'],
            'npsn' => ['label' => 'NPSN', 'jenis' => 'text'],
            'akreditasi' => ['label' => 'Akreditasi (header)', 'jenis' => 'text'],
            'akreditasi_footer' => ['label' => 'Akreditasi (footer)', 'jenis' => 'text'],
        ],
        'Kontak' => [
            'alamat_singkat' => ['label' => 'Alamat singkat (header)', 'jenis' => 'text'],
            'alamat_lengkap' => ['label' => 'Alamat lengkap (footer)', 'jenis' => 'textarea'],
            'telepon' => ['label' => 'Telepon', 'jenis' => 'text'],
            'email' => ['label' => 'Email', 'jenis' => 'email'],
            'no_admin_wa' => ['label' => 'Nomor WhatsApp admin (angka saja, diawali 62)', 'jenis' => 'tel', 'pola' => '^62[0-9]{8,13}$'],
            'no_admin_tampil' => ['label' => 'Nomor admin yang ditampilkan', 'jenis' => 'text'],
        ],
        'Tautan & Dokumen' => [
            'katalog_url' => ['label' => 'Katalog sekolah (alamat tautan, atau unggah PDF di bawah)', 'jenis' => 'text'],
            'panduan_daftar_url' => ['label' => 'Panduan daftar online (kosong = ke halaman Daftar)', 'jenis' => 'text'],
            'instagram_username' => ['label' => 'Username Instagram (tanpa @)', 'jenis' => 'text'],
            'instagram_url' => ['label' => 'Alamat profil Instagram', 'jenis' => 'url'],
        ],
        'E-Learning (LMS)' => [
            'lms_url' => ['label' => 'Alamat portal E-Learning (dibuka bila alamat login di bawah belum diisi)', 'jenis' => 'url'],
            'lms_login_url' => ['label' => 'Alamat penerima login LMS (formulir dikirim ke sini dengan metode POST)', 'jenis' => 'url'],
            'lms_isian_identitas' => ['label' => 'Nama isian username yang diminta LMS', 'jenis' => 'text'],
            'lms_isian_sandi' => ['label' => 'Nama isian kata sandi yang diminta LMS', 'jenis' => 'text'],
            'lms_isian_peran' => ['label' => 'Nama isian peran (siswa atau guru) yang diminta LMS', 'jenis' => 'text'],
            'lms_lupa_url' => ['label' => 'Alamat "Lupa Sandi" LMS (kosong = chat WhatsApp admin)', 'jenis' => 'url'],
        ],
        'Footer' => [
            'footer_deskripsi' => ['label' => 'Deskripsi sekolah di footer', 'jenis' => 'textarea'],
        ],
    ],
];
