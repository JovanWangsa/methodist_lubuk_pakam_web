// Formulir PPDB 3 langkah (desain Stitch Hal. 26-28). Semua perilaku juga dicek ulang di server;
// skrip ini hanya membuat pengisian lebih nyaman.

// Langkah 1: tombol "Simpan Draf" menyimpan isian ke peramban (localStorage) dan mengisinya kembali
// saat halaman dibuka lagi. Data tidak dikirim ke server sampai tombol Lanjut ditekan.
document.querySelectorAll('[data-ppdb-langkah1]').forEach((form) => {
    const kunci = 'ppdb-draf-langkah1';
    const isian = () => [...form.elements].filter((el) => el.name && !['_token', 'unit_terkunci'].includes(el.name) && el.type !== 'hidden');
    const baca = () => {
        try {
            return JSON.parse(localStorage.getItem(kunci) || '{}');
        } catch {
            return {};
        }
    };

    const draf = baca();
    isian().forEach((el) => {
        if (!el.value && draf[el.name] && !el.disabled) {
            el.value = draf[el.name];
        }
    });

    const pesan = form.querySelector('[data-pesan-draf]');
    form.querySelector('[data-simpan-draf]')?.addEventListener('click', () => {
        const data = {};
        isian().forEach((el) => {
            if (el.value) data[el.name] = el.value;
        });
        try {
            localStorage.setItem(kunci, JSON.stringify(data));
            pesan?.classList.remove('hidden');
        } catch {
            // Peramban menolak penyimpanan (mode privat); formulir tetap bisa dikirim.
        }
    });
});

// Langkah 2: tombol "Samakan dengan Siswa / Domisili Ayah" dan sakelar "Tinggal bersama wali".
document.querySelectorAll('[data-ppdb-langkah2]').forEach((form) => {
    form.querySelectorAll('[data-salin-alamat]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            const tujuan = form.querySelector('#' + tombol.dataset.tujuan);
            const sumber = tombol.dataset.salinAlamat === 'siswa'
                ? form.dataset.alamatSiswa
                : form.querySelector('#ayah_alamat')?.value;
            if (tujuan && sumber) {
                tujuan.value = sumber;
                tujuan.focus();
            }
        });
    });

    const sakelar = form.querySelector('[data-sakelar-wali]');
    const wadah = form.querySelector('[data-isian-wali]');
    const atur = () => {
        const aktif = sakelar.checked;
        wadah.classList.toggle('hidden', !aktif);
        wadah.classList.toggle('grid', aktif);
        wadah.querySelectorAll('[data-wajib-wali]').forEach((el) => {
            el.required = aktif;
        });
    };
    if (sakelar && wadah) {
        sakelar.addEventListener('change', atur);
        atur();
    }
});

// Langkah 3: kotak unggah (klik atau tarik & lepas), pratinjau nama dan ukuran berkas,
// status per dokumen, dan batang "Lampiran Berkas Digital".
document.querySelectorAll('[data-ppdb-langkah3]').forEach((form) => {
    const label = form.closest('main').querySelector('[data-label-kelengkapan]');
    const batang = form.closest('main').querySelector('[data-batang-kelengkapan]');
    const wajib = [...form.querySelectorAll('[data-berkas][data-wajib]')];
    const ukuranMb = (byte) => (byte / 1048576).toFixed(2) + ' MB';

    const perbaruiKelengkapan = () => {
        const terisi = wajib.filter((input) => input.closest('[data-dropzone]').querySelector('[data-terisi]').classList.contains('flex')).length;
        const teks = ['Menunggu', '1 dari 2 Wajib', 'Lengkap (100%)'][terisi];
        if (label) {
            label.textContent = teks;
            label.classList.toggle('text-tertiary', terisi === 2);
            label.classList.toggle('text-secondary', terisi < 2);
        }
        if (batang) {
            batang.style.width = [35, 65, 100][terisi] + '%';
            batang.classList.toggle('bg-tertiary', terisi === 2);
            batang.classList.toggle('bg-secondary-container', terisi < 2);
        }
    };

    const terlaluBesar = (input) => {
        const berkas = input.files[0];
        if (berkas && berkas.size > Number(input.dataset.maks)) {
            alert('Ukuran berkas maksimal 5 MB. Silakan perkecil hasil scan atau foto dokumen.');
            input.value = '';
            return true;
        }
        return false;
    };

    wajib.forEach((input) => {
        const zona = input.closest('[data-dropzone]');
        const kosong = zona.querySelector('[data-kosong]');
        const terisi = zona.querySelector('[data-terisi]');
        const status = form.querySelector('#status-' + input.dataset.berkas);
        const tampil = (ada) => {
            kosong.classList.toggle('hidden', ada);
            kosong.classList.toggle('flex', !ada);
            terisi.classList.toggle('hidden', !ada);
            terisi.classList.toggle('flex', ada);
            if (status) {
                status.textContent = ada ? 'Sudah Diunggah' : 'Belum Diunggah';
                status.classList.toggle('text-tertiary', ada);
                status.classList.toggle('text-secondary', !ada);
            }
            perbaruiKelengkapan();
        };

        input.addEventListener('change', () => {
            if (terlaluBesar(input) || !input.files[0]) return;
            terisi.querySelector('[data-nama-berkas]').textContent = input.files[0].name;
            terisi.querySelector('[data-ukuran-berkas]').textContent = 'File terverifikasi siap kirim • ' + ukuranMb(input.files[0].size);
            tampil(true);
        });

        zona.querySelector('[data-hapus-berkas]')?.addEventListener('click', (e) => {
            e.preventDefault();
            input.value = '';
            tampil(false);
        });

        ['dragenter', 'dragover'].forEach((jenis) => zona.addEventListener(jenis, () => zona.classList.add('bg-surface-container')));
        ['dragleave', 'drop'].forEach((jenis) => zona.addEventListener(jenis, () => zona.classList.remove('bg-surface-container')));
    });

    form.querySelectorAll('[data-berkas]:not([data-wajib])').forEach((input) => {
        const tombol = input.closest('label');
        input.addEventListener('change', () => {
            if (terlaluBesar(input)) return;
            const ada = Boolean(input.files[0]);
            const teks = tombol.querySelector('[data-label-opsional]');
            teks.textContent = ada ? input.files[0].name : teks.dataset.asli;
            tombol.querySelector('[data-ikon-opsional]').textContent = ada ? 'check' : 'add';
        });
    });

    // Sebelum mengirim, periksa berkas wajib dan dua pernyataan (pesan sama dengan desain Stitch).
    // Server memeriksa ulang; berkas yang sudah terkirim tetap tersimpan bila ada yang kurang.
    form.addEventListener('submit', (e) => {
        const belum = wajib.find((input) => !input.files[0] && !input.closest('[data-dropzone]').querySelector('[data-terisi]').classList.contains('flex'));
        let pesan = null;
        if (belum) {
            pesan = belum.dataset.berkas === 'kk'
                ? 'Mohon unggah dokumen Kartu Keluarga (KK) terlebih dahulu.'
                : 'Mohon unggah dokumen Akta Kelahiran Siswa terlebih dahulu.';
        } else if (!form.querySelector('[name=setuju_data]').checked || !form.querySelector('[name=setuju_tata_tertib]').checked) {
            pesan = 'Silakan setujui pernyataan integritas dan tata tertib Kristiani dengan mencentang kedua kotak persetujuan.';
        }
        if (pesan) {
            e.preventDefault();
            alert(pesan);
            return;
        }
        try {
            localStorage.removeItem('ppdb-draf-langkah1');
        } catch {
            // abaikan
        }
    });
});

// Halaman selesai: cetak bukti pendaftaran.
document.querySelector('[data-cetak]')?.addEventListener('click', () => window.print());
