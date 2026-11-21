// Skrip panel admin (/admin). Tanpa library, tanpa build.

// Menu samping di layar kecil.
const tombolMenuAdmin = document.querySelectorAll('[data-admin-menu-toggle]');
const menuAdmin = document.querySelector('[data-admin-menu]');

if (menuAdmin) {
    const kelasTerbuka = ['flex', 'flex-col', 'fixed', 'inset-y-0', 'left-0', 'z-40', 'w-72', 'shadow-xl'];

    tombolMenuAdmin.forEach((tombol) => tombol.addEventListener('click', () => {
        const buka = menuAdmin.classList.contains('hidden');
        menuAdmin.classList.toggle('hidden', !buka);
        kelasTerbuka.forEach((k) => menuAdmin.classList.toggle(k, buka));
        tombolMenuAdmin.forEach((t) => t.setAttribute('aria-expanded', String(buka)));
    }));
}

// Konfirmasi sebelum menghapus.
document.querySelectorAll('form[data-konfirmasi]').forEach((form) => {
    form.addEventListener('submit', (e) => {
        if (!window.confirm(form.dataset.konfirmasi)) {
            e.preventDefault();
        }
    });
});

// Pratinjau foto sebelum diunggah.
document.addEventListener('change', (e) => {
    const input = e.target.closest('[data-pratinjau-input]');
    if (!input || !input.files || !input.files[0]) {
        return;
    }

    const wadah = input.closest('.a-kartu, .space-y-1, [data-butir]') || document;
    const img = wadah.querySelector('[data-pratinjau]');
    if (img) {
        img.src = URL.createObjectURL(input.files[0]);
        img.classList.remove('hidden');
    }
});

// Daftar di formulir konten: tambah dan hapus item.
let nomorBaru = Date.now();

const nomori = (daftar) => {
    daftar.querySelectorAll(':scope > [data-daftar-isi] > [data-butir]').forEach((butir, i) => {
        const nomor = butir.querySelector(':scope > div > [data-butir-nomor]');
        if (nomor) {
            nomor.textContent = 'Item ' + (i + 1);
        }
    });
};

document.querySelectorAll('[data-daftar]').forEach(nomori);

document.addEventListener('click', (e) => {
    const tambah = e.target.closest('[data-tambah]');
    if (tambah) {
        const daftar = tambah.closest('[data-daftar]');
        const templat = daftar.querySelector(':scope > [data-templat]');
        const html = templat.innerHTML.split(daftar.dataset.penanda).join(String(nomorBaru++));
        daftar.querySelector(':scope > [data-daftar-isi]').insertAdjacentHTML('beforeend', html);
        nomori(daftar);
        return;
    }

    const hapus = e.target.closest('[data-hapus]');
    if (hapus) {
        const butir = hapus.closest('[data-butir]');
        const daftar = butir.closest('[data-daftar]');
        butir.remove();
        nomori(daftar);
    }
});

// Sidebar ciut (ikon saja) di layar lebar, diingat di peramban.
document.querySelectorAll('[data-ciutkan]').forEach((tombol) => tombol.addEventListener('click', () => {
    const ciut = document.documentElement.dataset.ciut !== '1';
    document.documentElement.dataset.ciut = ciut ? '1' : '0';
    try { localStorage.setItem('dasbor-ciut', ciut ? '1' : '0'); } catch (e) { /* mode privat */ }
}));

// Tema terang / gelap.
document.querySelectorAll('[data-ganti-tema]').forEach((tombol) => tombol.addEventListener('click', () => {
    const gelap = document.documentElement.classList.toggle('dark');
    try { localStorage.setItem('dasbor-tema', gelap ? 'gelap' : 'terang'); } catch (e) { /* mode privat */ }
}));

// Toast status: hilang sendiri setelah 6 detik.
document.querySelectorAll('[data-toast]').forEach((toast) => {
    const tutup = () => toast.remove();
    toast.querySelector('[data-tutup-toast]')?.addEventListener('click', tutup);
    setTimeout(tutup, 6000);
});

// Saringan yang langsung dikirim saat diganti (select di toolbar tabel).
document.querySelectorAll('[data-kirim-otomatis]').forEach((el) => el.addEventListener('change', () => el.form.submit()));

// Palet perintah Ctrl+K / Cmd+K: cari menu, panah atas/bawah, Enter untuk membuka.
const palet = document.querySelector('[data-palet]');
if (palet) {
    const cari = palet.querySelector('[data-palet-cari]');
    const item = [...palet.querySelectorAll('.a-palet-item')];
    const kosong = palet.querySelector('[data-palet-kosong]');
    let pilihan = 0;

    const terlihat = () => item.filter((a) => !a.parentElement.hidden);
    const tandai = () => terlihat().forEach((a, i) => a.setAttribute('aria-selected', String(i === pilihan)));
    const saring = () => {
        const kata = cari.value.trim().toLowerCase();
        item.forEach((a) => { a.parentElement.hidden = kata !== '' && !a.dataset.kata.includes(kata); });
        kosong.classList.toggle('hidden', terlihat().length > 0);
        pilihan = 0;
        tandai();
    };
    const buka = () => { cari.value = ''; saring(); palet.showModal(); cari.focus(); };

    document.querySelectorAll('[data-buka-palet]').forEach((t) => t.addEventListener('click', buka));
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            palet.open ? palet.close() : buka();
        }
    });
    cari.addEventListener('input', saring);
    cari.addEventListener('keydown', (e) => {
        const daftar = terlihat();
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            pilihan = (pilihan + (e.key === 'ArrowDown' ? 1 : -1) + daftar.length) % Math.max(daftar.length, 1);
            tandai();
            daftar[pilihan]?.scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'Enter' && daftar[pilihan]) {
            e.preventDefault();
            window.location.href = daftar[pilihan].href;
        }
    });
    palet.addEventListener('click', (e) => { if (e.target === palet) palet.close(); });
}
